<?php
/**
 * Get User Category Preferences API
 * GET /api/guest/get-categories.php?browser_token=...
 * 
 * Fetches previously selected category IDs for a user
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../utils/token.php';

// Allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('Method not allowed', 405);
}

// Get user identifier from query params
$browserToken = $_GET['browser_token'] ?? null;
$userId = $_GET['user_id'] ?? null;

if (!$browserToken && !$userId) {
    sendError('Either browser_token or user_id is required', 400);
}

try {
    if ($userId) {
        $stmt = $pdo->prepare("
            SELECT DISTINCT category_id 
            FROM user_category_preferences 
            WHERE user_type = 'registered' AND user_id = ?
        ");
        $stmt->execute([$userId]);
    } else {
        $stmt = $pdo->prepare("
            SELECT DISTINCT category_id 
            FROM user_category_preferences 
            WHERE user_type = 'guest' AND browser_token = ?
        ");
        $stmt->execute([$browserToken]);
    }
    
    $categoryIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    sendSuccess([
        'category_ids' => array_map('intval', $categoryIds)
    ], 'Category preferences retrieved successfully');
    
} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}
