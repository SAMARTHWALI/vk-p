<?php
// Direct test of the save-categories operation
require_once __DIR__ . '/api/config/database.php';
require_once __DIR__ . '/api/utils/token.php';

header('Content-Type: text/html; charset=UTF-8');

echo "<h2>Testing save-categories.php directly</h2>\n";

// Test data
$browserToken = 'VKN_USER_TEST_' . time();
$categoryIds = [1, 2, 3];

try {
    // Check database connection
    $stmt = $pdo->query("SELECT DATABASE()");
    $dbName = $stmt->fetchColumn();
    echo "<p><strong>Connected to database:</strong> $dbName</p>\n";
    
    // Check if table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'user_category_preferences'");
    if ($stmt->fetch()) {
        echo "<p style='color: green'>✓ Table exists</p>\n";
    } else {
        echo "<p style='color: red'>✗ Table does NOT exist!</p>\n";
        exit;
    }
    
    // Show table structure
    echo "<h3>Table Structure:</h3>\n";
    $stmt = $pdo->query("DESCRIBE user_category_preferences");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    foreach ($columns as $col) {
        echo $col['Field'] . " - " . $col['Type'] . "\n";
    }
    echo "</pre>";
    
    // Try the actual INSERT
    echo "<h3>Testing INSERT:</h3>\n";
    $pdo->beginTransaction();
    
    $insertStmt = $pdo->prepare("
        INSERT INTO user_category_preferences 
        (user_type, user_id, browser_token, category_id, is_initial_selection)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    foreach ($categoryIds as $categoryId) {
        echo "<p>Inserting category $categoryId...</p>\n";
        $insertStmt->execute([
            'guest',
            null,
            $browserToken,
            $categoryId,
            1
        ]);
        echo "<p style='color: green'>✓ Success!</p>\n";
    }
    
    $pdo->commit();
    echo "<h3 style='color: green'>✅ ALL TESTS PASSED!</h3>\n";
    echo "<p>The database is working correctly. The issue must be elsewhere.</p>\n";
    
} catch (PDOException $e) {
    $pdo->rollBack();
    echo "<h3 style='color: red'>❌ ERROR:</h3>\n";
    echo "<pre style='color: red'>" . $e->getMessage() . "</pre>\n";
}
?>
