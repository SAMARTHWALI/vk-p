<?php
// debug_like.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';

$articleId = 2; // Use a known existing article (from previous debug)
$browserToken = 'VKN_USER_TEST_DEBUG';
$userType = 'guest';

echo "Testing LIKE for Article ID: $articleId with Token: $browserToken\n";

try {
    // 1. Check if already liked
    $checkStmt = $pdo->prepare("
        SELECT * FROM article_likes 
        WHERE user_type = ? 
        AND browser_token = ? 
        AND article_id = ?
    ");
    $checkStmt->execute([$userType, $browserToken, $articleId]);
    $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing) {
        echo "Already liked. ID: " . $existing['id'] . "\n";
        echo "Attempting UNLIKE...\n";
        
        $deleteStmt = $pdo->prepare("
            DELETE FROM article_likes 
            WHERE user_type = ? 
            AND browser_token = ? 
            AND article_id = ?
        ");
        $deleteStmt->execute([$userType, $browserToken, $articleId]);
        echo "Unlike successful.\n";
        
    } else {
        echo "Not liked yet. Attempting LIKE...\n";
        
        $insertStmt = $pdo->prepare("
            INSERT INTO article_likes 
            (user_type, browser_token, article_id)
            VALUES (?, ?, ?)
        ");
        $insertStmt->execute([$userType, $browserToken, $articleId]);
        echo "Like successful. Insert ID: " . $pdo->lastInsertId() . "\n";
    }
    
    // Check article count
    $count = $pdo->query("SELECT like_count FROM articles WHERE id = $articleId")->fetchColumn();
    echo "Current Article Like Count: $count\n";

} catch (PDOException $e) {
    echo "SQL Error: " . $e->getMessage() . "\n";
}
