<?php
require 'api/config/database.php';
$stmt = $pdo->prepare("INSERT IGNORE INTO article_views (user_type, user_id, browser_token, article_id) VALUES ('guest', 0, 'TOKEN_1', 1)");
$stmt->execute();
echo "Inserted: " . $stmt->rowCount() . "\n";
$stmt->execute();
echo "Inserted 2nd: " . $stmt->rowCount() . "\n";
$stmt2 = $pdo->query("SELECT * FROM article_views WHERE browser_token = 'TOKEN_1'");
print_r($stmt2->fetchAll());
