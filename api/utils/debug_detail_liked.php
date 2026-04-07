<?php
// debug_detail_liked.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';

$articleId = 2; // Article ID we liked in debug_like.php
$browserToken = 'VKN_USER_TEST_DEBUG'; // Token we used in debug_like.php

echo "Testing detail fetch for ID: $articleId with Token: $browserToken\n";

try {
    $sql = "
        SELECT 
            a.id,
            a.like_count,
            CASE 
                WHEN al.id IS NOT NULL THEN 1 
                ELSE 0 
            END as is_liked
        FROM articles a
        LEFT JOIN article_likes al ON (
            a.id = al.article_id AND 
            al.user_type = 'guest' AND 
            al.browser_token = :token
        )
        WHERE a.id = :id
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $articleId, ':token' => $browserToken]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    print_r($result);
    
    // Also check raw likes table
    echo "Raw likes table check:\n";
    $raw = $pdo->query("SELECT * FROM article_likes WHERE browser_token = '$browserToken'")->fetchAll(PDO::FETCH_ASSOC);
    print_r($raw);

} catch (PDOException $e) {
    echo "SQL Error: " . $e->getMessage() . "\n";
}
