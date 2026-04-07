<?php
require 'api/config/database.php';
echo "--- Tokens in user_category_preferences ---\n";
$stmt = $pdo->query('SELECT browser_token, COUNT(*) as count FROM user_category_preferences GROUP BY browser_token');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Token: {$row['browser_token']} | Count: {$row['count']}\n";
}
echo "--- Tokens in browser_users ---\n";
$stmt = $pdo->query('SELECT browser_token FROM browser_users');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Token: {$row['browser_token']}\n";
}
