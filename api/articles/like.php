<?php
/**
 * Article Like/Unlike API
 * POST /api/articles/like.php
 * 
 * Like or unlike an article
 * Prevents duplicate likes with unique constraint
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
validateRequired($data, ['article_id', 'action']);

// Get user identifier
$userIdentifier = getUserIdentifier($data);
if (!$userIdentifier) {
    sendError('Either browser_token or user_id is required', 400);
}

$articleId = (int)$data['article_id'];
$action = sanitizeInput($data['action']); // 'like' or 'unlike'

// Validate action
if (!in_array($action, ['like', 'unlike'])) {
    sendError('Action must be "like" or "unlike"', 400);
}

try {
    // 1. Ensure browser user exists (Auto-Registration)
    if ($userIdentifier['type'] === 'guest') {
        ensureBrowserUser($pdo, $userIdentifier['browser_token'], $data);
    }

    // Start transaction
    $pdo->beginTransaction();
    
    // Verify article exists
    $articleStmt = $pdo->prepare("
        SELECT id, like_count, category_id 
        FROM articles 
        WHERE id = ? AND status = 'published'
    ");
    $articleStmt->execute([$articleId]);
    $article = $articleStmt->fetch();
    
    if (!$article) {
        $pdo->rollBack();
        sendError('Article not found or not published', 404);
    }
    
    // Check if already liked
    $checkStmt = $pdo->prepare("
        SELECT id FROM article_likes 
        WHERE user_type = ? 
        AND " . ($userIdentifier['type'] === 'guest' ? 'browser_token' : 'user_id') . " = ? 
        AND article_id = ?
    ");
    
    $checkStmt->execute([
        $userIdentifier['type'],
        $userIdentifier['type'] === 'guest' ? $userIdentifier['browser_token'] : $userIdentifier['user_id'],
        $articleId
    ]);
    
    $existingLike = $checkStmt->fetch();
    
    if ($action === 'like') {
        if ($existingLike) {
            // If already liked, treat as success to keep UI in sync
            $pdo->rollBack();
            sendSuccess([
                'article_id' => $articleId,
                'action' => 'like',
                'like_count' => (int)$article['like_count'],
                'is_liked' => true,
                'note' => 'Already liked'
            ], 'Article already liked');
        }
        
        // Insert like
        $insertStmt = $pdo->prepare("
            INSERT INTO article_likes 
            (user_type, user_id, browser_token, article_id)
            VALUES (?, ?, ?, ?)
        ");
        
        $insertStmt->execute([
            $userIdentifier['type'],
            $userIdentifier['user_id'],
            $userIdentifier['browser_token'],
            $articleId
        ]);
        
        // Increment like count
        $pdo->prepare("
            UPDATE articles 
            SET like_count = like_count + 1 
            WHERE id = ?
        ")->execute([$articleId]);
        
        $newLikeCount = $article['like_count'] + 1;
        $message = 'Article liked successfully';
        
    } else { // unlike
        if (!$existingLike) {
            $pdo->rollBack();
            sendError('Article not liked yet', 404);
        }
        
        // Delete like
        $deleteStmt = $pdo->prepare("
            DELETE FROM article_likes 
            WHERE user_type = ? 
            AND " . ($userIdentifier['type'] === 'guest' ? 'browser_token' : 'user_id') . " = ? 
            AND article_id = ?
        ");
        
        $deleteStmt->execute([
            $userIdentifier['type'],
            $userIdentifier['type'] === 'guest' ? $userIdentifier['browser_token'] : $userIdentifier['user_id'],
            $articleId
        ]);
        
        // Decrement like count
        $pdo->prepare("
            UPDATE articles 
            SET like_count = GREATEST(like_count - 1, 0) 
            WHERE id = ?
        ")->execute([$articleId]);
        
        $newLikeCount = max($article['like_count'] - 1, 0);
        $message = 'Article unliked successfully';
    }
    
    // Update User History (liked_articles JSON Array in user_log)
    // As per request: History arrays are stored in user_log (latest entry)
    
    // Find latest log entry for this user
    $findSql = "SELECT id, liked_articles FROM user_log WHERE user_type = ? AND ";
    if ($userIdentifier['type'] === 'guest') {
        $findSql .= "browser_token = ?";
        $checkVal = $userIdentifier['browser_token'];
    } else {
        $findSql .= "user_id = ?";
        $checkVal = $userIdentifier['user_id'];
    }
    $findSql .= " ORDER BY id DESC LIMIT 1";
    
    $findStmt = $pdo->prepare($findSql);
    $findStmt->execute([$userIdentifier['type'], $checkVal]);
    $logEntry = $findStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($action === 'like') {
        if ($logEntry) {
            // Update existing
            $updateSql = "
                UPDATE user_log 
                SET article_id = ?, action_type = 'article_like'
                WHERE id = ?
            ";
            $pdo->prepare($updateSql)->execute([$articleId, $logEntry['id']]);
        } else {
            // Create new
            $insertSql = "
                INSERT INTO user_log 
                (user_type, user_id, browser_token, action_type, article_id, platform, session_id, created_at)
                VALUES (?, ?, ?, 'article_like', ?, ?, ?, NOW())
            ";
            $pdo->prepare($insertSql)->execute([
                $userIdentifier['type'],
                $userIdentifier['user_id'],
                $userIdentifier['browser_token'],
                $articleId,
                $data['platform'] ?? 'app',
                $data['session_id'] ?? 'unknown'
            ]);
        }
    } else {
        // Unlike - just log it as a separate action or update latest?
        // Let's log 'article_unlike'
        $insertSql = "
            INSERT INTO user_log 
            (user_type, user_id, browser_token, action_type, article_id, platform, session_id, created_at)
            VALUES (?, ?, ?, 'article_unlike', ?, ?, ?, NOW())
        ";
        $pdo->prepare($insertSql)->execute([
            $userIdentifier['type'],
            $userIdentifier['user_id'],
            $userIdentifier['browser_token'],
            $articleId,
            $data['platform'] ?? 'app',
            $data['session_id'] ?? 'unknown'
        ]);
    }
    
    // Commit transaction
    $pdo->commit();
    
    sendSuccess([
        'article_id' => $articleId,
        'action' => $action,
        'like_count' => $newLikeCount,
        'is_liked' => $action === 'like'
    ], $message);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    sendError('Database error: ' . $e->getMessage(), 500);
}
