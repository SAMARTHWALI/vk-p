<?php
/**
 * Get Categories List API
 * GET /api/categories/list.php
 * 
 * Returns all available categories for selection screen
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('Method not allowed', 405);
}

try {
    // Fetch all categories
    $stmt = $pdo->query("
        SELECT id, category_name as name, slug 
        FROM categories 
        ORDER BY category_name ASC
    ");
    
    $categories = $stmt->fetchAll();
    
    sendSuccess([
        'categories' => $categories,
        'total' => count($categories)
    ], 'Categories retrieved successfully');
    
} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}
