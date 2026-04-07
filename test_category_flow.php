<?php
/**
 * Quick Test for save-categories API
 */

// Include database connection
require_once __DIR__ . '/api/config/database.php';
require_once __DIR__ . '/api/utils/token.php';

echo "<h2>Testing Category Selection Flow</h2>\n\n";

// Test 1: Generate Browser Token
echo "<h3>1. Generate Browser Token</h3>\n";
$token = generateBrowserToken();
echo "Generated Token: $token<br>\n";

// Test 2: Register Token
echo "<h3>2. Register Browser Token</h3>\n";
try {
    $stmt = $pdo->prepare("
        INSERT INTO browser_users (browser_token, platform, device_type, os)
        VALUES (?, 'web', 'desktop', 'Windows')
    ");
    $stmt->execute([$token]);
    echo "✓ Token registered successfully<br>\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>\n";
}

// Test 3: Save Categories
echo "<h3>3. Save Category Preferences</h3>\n";
$categoryIds = [1, 2, 3]; // Test with categories 1, 2, 3

try {
    $pdo->beginTransaction();
    
    // Delete existing preferences
    $deleteStmt = $pdo->prepare("
        DELETE FROM user_category_preferences 
        WHERE user_type = 'guest' AND browser_token = ?
    ");
    $deleteStmt->execute([$token]);
    
    // Insert new preferences
    $insertStmt = $pdo->prepare("
        INSERT INTO user_category_preferences 
        (user_type, user_id, browser_token, category_id, is_initial_selection)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    foreach ($categoryIds as $categoryId) {
        $insertStmt->execute([
            'guest',
            null,
            $token,
            $categoryId,
            1
        ]);
    }
    
    $pdo->commit();
    echo "✓ Saved " . count($categoryIds) . " category preferences<br>\n";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "✗ Error: " . $e->getMessage() . "<br>\n";
}

// Test 4: Verify saved preferences
echo "<h3>4. Verify Saved Preferences</h3>\n";
try {
    $stmt = $pdo->prepare("
        SELECT category_id FROM user_category_preferences 
        WHERE user_type = 'guest' AND browser_token = ?
    ");
    $stmt->execute([$token]);
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "✓ Found " . count($categories) . " preferences: " . implode(', ', $categories) . "<br>\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>\n";
}

echo "\n<hr>\n<h3>Summary</h3>\n";
echo "If all steps show ✓, the Continue button should work!<br>\n";
echo "Check browser console for actual API errors.<br>\n";
?>
