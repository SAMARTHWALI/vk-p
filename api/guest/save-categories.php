<?php
/**
 * Save Category Preferences API
 * POST /api/guest/save-categories.php
 * 
 * Saves user category selections for personalization
 * Works for both guest and registered users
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
validateRequired($data, ['category_ids']);

// Get user identifier
$userIdentifier = getUserIdentifier($data);
if (!$userIdentifier) {
    sendError('Either browser_token or user_id is required', 400);
}

// Validate category_ids is array
if (!is_array($data['category_ids']) || empty($data['category_ids'])) {
    sendError('category_ids must be a non-empty array', 400);
}

$categoryIds = array_values(array_unique(array_map('intval', $data['category_ids'])));
$isInitial = isset($data['is_initial']) && $data['is_initial'] === true;

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Verify categories exist
    $placeholders = str_repeat('?,', count($categoryIds) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id FROM categories WHERE id IN ($placeholders)");
    $stmt->execute($categoryIds);
    $validCategories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($validCategories) !== count($categoryIds)) {
        $pdo->rollBack();
        sendError('One or more invalid category IDs', 400);
    }
    
    // Delete existing preferences if updating
    if ($userIdentifier['type'] === 'guest') {
        $deleteStmt = $pdo->prepare("
            DELETE FROM user_category_preferences 
            WHERE user_type = 'guest' AND browser_token = ?
        ");
        $deleteStmt->execute([$userIdentifier['browser_token']]);
    } else {
        $deleteStmt = $pdo->prepare("
            DELETE FROM user_category_preferences 
            WHERE user_type = 'registered' AND user_id = ?
        ");
        $deleteStmt->execute([$userIdentifier['user_id']]);
    }
    
    // Insert new preferences
    $insertStmt = $pdo->prepare("
        INSERT INTO user_category_preferences 
        (user_type, user_id, browser_token, category_id, is_initial_selection)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    // DEBUG: Log the prepared statement
    error_log("Prepared statement created for user_category_preferences");
    
    foreach ($categoryIds as $categoryId) {
        // DEBUG: Log what we're about to insert
        error_log("Inserting: type={$userIdentifier['type']}, user_id={$userIdentifier['user_id']}, browser_token={$userIdentifier['browser_token']}, category_id={$categoryId}");
        
        $insertStmt->execute([
            $userIdentifier['type'],
            $userIdentifier['user_id'],
            $userIdentifier['browser_token'],
            $categoryId,
            $isInitial ? 1 : 0
        ]);

        
        // Log category selection to user_log
        $logStmt = $pdo->prepare("
            INSERT INTO user_log 
            (user_type, user_id, browser_token, action_type, platform, session_id)
            VALUES (?, ?, ?, 'category_select', ?, ?)
        ");
        
        $logStmt->execute([
            $userIdentifier['type'],
            $userIdentifier['user_id'],
            $userIdentifier['browser_token'],
            $data['platform'] ?? 'app',
            $data['session_id'] ?? 'SESSION_' . bin2hex(random_bytes(16))
        ]);
    }
    
    // Commit transaction
    $pdo->commit();
    
    sendSuccess([
        'categories_saved' => count($categoryIds),
        'is_initial_selection' => $isInitial
    ], 'Category preferences saved successfully');
    
} catch (PDOException $e) {
    $pdo->rollBack();
    sendError('Database error: ' . $e->getMessage(), 500);
}
