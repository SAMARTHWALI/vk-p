<?php
// debug_history.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';

$browserToken = 'VKN_USER_TEST_HISTORY';
$articleId = 3; 
$categoryId = 1; // Politics

echo "Testing History Array Update for Token: $browserToken\n";

try {
    // 1. Ensure user exists
    $pdo->prepare("INSERT IGNORE INTO browser_users (browser_token, platform) VALUES (?, 'app')")
        ->execute([$browserToken]);

    // 2. Simulate View Update logic (copy-paste from view.php logic)
    echo "Simulating View...\n";
    $updateHistorySql = "
        UPDATE browser_users 
        SET 
            viewed_articles = JSON_ARRAY_APPEND(
                IFNULL(viewed_articles, JSON_ARRAY()), 
                '$', 
                ?
            ),
            viewed_categories = JSON_ARRAY_APPEND(
                IFNULL(viewed_categories, JSON_ARRAY()), 
                '$', 
                ?
            )
        WHERE browser_token = ?
    ";
    
    $histStmt = $pdo->prepare($updateHistorySql);
    $histStmt->execute([$articleId, $categoryId, $browserToken]);
    
    // 3. Check Result
    $stmt = $pdo->prepare("SELECT viewed_articles, viewed_categories FROM browser_users WHERE browser_token = ?");
    $stmt->execute([$browserToken]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Current History:\n";
    print_r($row);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
