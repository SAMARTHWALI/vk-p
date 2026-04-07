<?php
/**
 * Article View Logging API
 * POST /api/articles/view.php
 * 
 * Logs article view and increments view count
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../utils/token.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method not allowed', 405);
}

// Get JSON input
$data = getJsonInput();

// Validate required fields
validateRequired($data, ['article_id']);

// Get user identifier
$userIdentifier = getUserIdentifier($data);
if (!$userIdentifier) {
    sendError('Either browser_token or user_id is required', 400);
}

$articleId = (int)$data['article_id'];
$platform = sanitizeInput($data['platform'] ?? 'app');
$deviceType = sanitizeInput($data['device_type'] ?? 'Unknown');
$os = sanitizeInput($data['os'] ?? 'Unknown');
$sessionId = sanitizeInput($data['session_id'] ?? 'SESSION_' . bin2hex(random_bytes(16)));

try {
    // 1. Ensure browser user exists (Auto-Registration)
    if ($userIdentifier['type'] === 'guest') {
        ensureBrowserUser($pdo, $userIdentifier['browser_token'], $data);
    }

    // Start transaction
    $pdo->beginTransaction();
    
    // Verify article exists and get category_id
    $articleStmt = $pdo->prepare("
        SELECT id, category_id, view_count 
        FROM articles 
        WHERE id = ? AND status = 'published'
    ");
    $articleStmt->execute([$articleId]);
    $article = $articleStmt->fetch();
    
    if (!$article) {
        $pdo->rollBack();
        sendError('Article not found or not published', 404);
    }
    
    // 2. Record view — INSERT IGNORE silently skips duplicate unique keys
    // IMPORTANT: use 0 / '' as defaults (NOT NULL columns) so the unique
    // constraint is always comparable (NULL != NULL in MySQL unique indexes)
    $userId = (int)($userIdentifier['user_id'] ?? 0);
    $browserToken = (string)($userIdentifier['browser_token'] ?? '');

    $insertViewStmt = $pdo->prepare("
        INSERT IGNORE INTO article_views
        (user_type, user_id, browser_token, article_id, platform, device_type, os)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $insertViewStmt->execute([
        $userIdentifier['type'],
        $userId,
        $browserToken,
        $articleId,
        $platform,
        $deviceType,
        $os
    ]);

    // rowCount() = 1 means a new row was inserted (genuine new view)
    // rowCount() = 0 means the unique constraint blocked it (repeat view)
    $isNewView = ($insertViewStmt->rowCount() === 1);

    // 3. Increment view count ONLY for genuine new views (atomic, no double-count)
    if ($isNewView) {
        $updateStmt = $pdo->prepare("
            UPDATE articles
            SET view_count = view_count + 1
            WHERE id = ?
        ");
        $updateStmt->execute([$articleId]);
    }
    
    $newViewCount = $article['view_count'] + ($isNewView ? 1 : 0);
    
    // Log to user_log REMOVED as per request to use state-based tracking only
    /*
    $logStmt = $pdo->prepare("
        INSERT INTO user_log ...
    ");
    $logStmt->execute([...]);
    */
    
    // 4. Update User History in user_log
    // As per request: History arrays are stored in user_log (latest entry)
    
    $userType = $userIdentifier['type'];
    $userId = $userIdentifier['user_id'];
    $browserToken = $userIdentifier['browser_token'];
    
    // Find latest log entry for this user
    $findSql = "SELECT id, viewed_articles, viewed_categories FROM user_log WHERE user_type = ?";
    $params = [$userType];
    
    if ($userType === 'received') { // Typo in original code? userIdentifier has 'registered'
        $findSql .= " AND user_id = ?";
        $params[] = $userId;
    } else {
        $findSql .= " AND browser_token = ?";
        $params[] = $browserToken;
    }
    
    // Correcting typo risk: userIdentifier returns 'registered' or 'guest'
    if ($userType === 'registered') {
         // Logic above handled it in 'else' block technically if I messed up, but let's be explicit
         // Re-writing query build for clarity
    }

    $findSql = "SELECT id, viewed_articles, viewed_categories FROM user_log WHERE user_type = ? AND ";
    if ($userType === 'guest') {
        $findSql .= "browser_token = ?";
        $checkVal = $browserToken;
    } else {
        $findSql .= "user_id = ?";
        $checkVal = $userId;
    }
    $findSql .= " ORDER BY id DESC LIMIT 1";
    
    $findStmt = $pdo->prepare($findSql);
    $findStmt->execute([$userType, $checkVal]);
    $logEntry = $findStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($logEntry) {
        // Update existing entry
        $updateSql = "
            UPDATE user_log 
            SET 
                article_id = ?,
                category_id = ?,
                action_type = 'article_view'
            WHERE id = ?
        ";
        $pdo->prepare($updateSql)->execute([$articleId, $article['category_id'], $logEntry['id']]);
    } else {
        // Create new entry
        $insertSql = "
            INSERT INTO user_log 
            (user_type, user_id, browser_token, action_type, article_id, category_id, platform, session_id, created_at)
            VALUES (?, ?, ?, 'article_view', ?, ?, ?, ?, NOW())
        ";
        $pdo->prepare($insertSql)->execute([
            $userType,
            $userId,
            $browserToken,
            $articleId,
            $article['category_id'],
            $platform,
            $sessionId
        ]);
    }

    // Commit transaction
    $pdo->commit();
    
    sendSuccess(['view_count' => $newViewCount], 'View logged successfully');
    
} catch (PDOException $e) {
    $pdo->rollBack();
    sendError('Database error: ' . $e->getMessage(), 500);
}
