<?php
/**
 * Central Activity Logging API
 * POST /api/logging/track.php
 * 
 * Unified endpoint for logging ALL user interactions
 * Supports: app_open, website_visit, category_select, article_view, article_scroll, search, etc.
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
validateRequired($data, ['action_type', 'platform']);

// Get user identifier
$userIdentifier = getUserIdentifier($data);
if (!$userIdentifier) {
    sendError('Either browser_token or user_id is required', 400);
}

// Sanitize inputs
$actionType = sanitizeInput($data['action_type']);
$platform = sanitizeInput($data['platform']);
$articleId = isset($data['article_id']) ? (int)$data['article_id'] : null;
$categoryId = isset($data['category_id']) ? (int)$data['category_id'] : null;
$deviceType = sanitizeInput($data['device_type'] ?? 'Unknown');
$os = sanitizeInput($data['os'] ?? 'Unknown');
$browserInfo = sanitizeInput($data['browser_info'] ?? null);
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
$sessionId = sanitizeInput($data['session_id'] ?? 'SESSION_' . bin2hex(random_bytes(16)));

// Validate platform
if (!in_array($platform, ['app', 'web'])) {
    sendError('Invalid platform. Must be "app" or "web"', 400);
}

// Validate action_type (allowed values)
$allowedActions = [
    'app_open',
    'website_visit',
    'category_select',
    'article_view',
    'article_scroll',
    'article_like',
    'search',
    'session_start'
];

if (!in_array($actionType, $allowedActions)) {
    sendError('Invalid action_type', 400, [
        'allowed_actions' => $allowedActions
    ]);
}

try {
    // 1. Ensure browser user exists (Auto-Registration)
    if ($userIdentifier['type'] === 'guest') {
        ensureBrowserUser($pdo, $userIdentifier['browser_token'], $data);
    }

    // Start transaction for atomicity
    $pdo->beginTransaction();

    // 2. Insert into central unified user_log
    $stmt = $pdo->prepare("
        INSERT INTO user_log 
        (user_type, user_id, browser_token, action_type, article_id, category_id,
         platform, device_type, os, browser_info, ip_address, session_id, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $stmt->execute([
        $userIdentifier['type'],
        $userIdentifier['user_id'],
        $userIdentifier['browser_token'],
        $actionType,
        $articleId,
        $categoryId,
        $platform,
        $deviceType,
        $os,
        $browserInfo,
        $ipAddress,
        $sessionId
    ]);
    
    $logId = $pdo->lastInsertId();

    // 3. Deep Tracking: Sync specific actions to state-based tables & update counts
    if ($actionType === 'article_view' && $articleId) {
        $viewStmt = $pdo->prepare("
            INSERT IGNORE INTO article_views 
            (user_type, user_id, browser_token, article_id, platform, device_type, os)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $viewStmt->execute([
            $userIdentifier['type'],
            (int)($userIdentifier['user_id'] ?? 0),
            (string)($userIdentifier['browser_token'] ?? ''),
            $articleId,
            $platform,
            $deviceType,
            $os
        ]);

        // If newly inserted view, increment global count
        if ($viewStmt->rowCount() > 0) {
            $pdo->prepare("UPDATE articles SET view_count = view_count + 1 WHERE id = ?")->execute([$articleId]);
        }
    } elseif ($actionType === 'article_like' && $articleId) {
        $likeStmt = $pdo->prepare("
            INSERT IGNORE INTO article_likes 
            (user_type, user_id, browser_token, article_id)
            VALUES (?, ?, ?, ?)
        ");
        $likeStmt->execute([
            $userIdentifier['type'],
            (int)($userIdentifier['user_id'] ?? 0),
            (string)($userIdentifier['browser_token'] ?? ''),
            $articleId
        ]);

        // If newly inserted like, increment global count
        if ($likeStmt->rowCount() > 0) {
            $pdo->prepare("UPDATE articles SET like_count = like_count + 1 WHERE id = ?")->execute([$articleId]);
        }
    } elseif ($actionType === 'category_select' && $categoryId) {
        $prefStmt = $pdo->prepare("
            INSERT IGNORE INTO user_category_preferences 
            (user_type, user_id, browser_token, category_id, is_initial_selection)
            VALUES (?, ?, ?, ?, 0)
        ");
        $prefStmt->execute([
            $userIdentifier['type'],
            (int)($userIdentifier['user_id'] ?? 0),
            (string)($userIdentifier['browser_token'] ?? ''),
            $categoryId
        ]);
    }

    $pdo->commit();
    
    sendSuccess([
        'log_id' => $logId,
        'action_type' => $actionType,
        'session_id' => $sessionId
    ], 'Activity logged and synchronized successfully', 201);
    
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    sendError('Database error: ' . $e->getMessage(), 500);
}
