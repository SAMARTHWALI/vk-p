<?php
/**
 * Article Detail API
 * GET /api/articles/detail.php?id=123
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../utils/token.php';

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    sendError('Invalid article ID', 400);
}

// Get Browser Token (optional, to check if liked)
$browserToken = $_GET['browser_token'] ?? null;

// DEBUG LOGGING
/*
$log = date('Y-m-d H:i:s') . " - ID: $id - Token: " . ($browserToken ?? 'NULL') . "\n";
file_put_contents('../debug_detail.log', $log, FILE_APPEND);
*/

try {
    // Fetch Article Logic
    // We need:
    // - Article details
    // - Category name
    // - Like status (if token provided)
    
    // 1. Determine user ID if logged in (future) or use browser token
    // For now, guest support via browser_token
    
    $sql = "
        SELECT 
            a.id,
            a.title,
            a.slug,
            a.content,
            a.featured_image,
            a.video_url,
            a.category_id,
            c.category_name as category_name,
            a.view_count,
            a.like_count,
            a.created_at,
            CASE 
                WHEN al.id IS NOT NULL THEN 1 
                ELSE 0 
            END as is_liked
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        LEFT JOIN article_likes al ON (
            a.id = al.article_id AND 
            al.user_type = 'guest' AND 
            al.browser_token = :token
        )
        WHERE a.id = :id AND a.status = 'published'
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':token', $browserToken, PDO::PARAM_STR);
    $stmt->execute();
    
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        sendError('Article not found', 404);
    }
    
    // Formatting
    $article['is_liked'] = (bool)$article['is_liked'];
    
    // Log View (Optional: Client should call view.php separately, but we can do it here too)
    // Separation of concerns: view.php handles logic/counting. 
    // We won't call it here to avoid side effects on refresh.
    
    sendSuccess($article);

} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}
