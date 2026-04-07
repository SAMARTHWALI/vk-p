<?php
// Final verification script for like.php and view.php
require_once 'api/config/database.php';

function testEndpoint($url, $data) {
    echo "Testing $url...\n";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "HTTP Code: $httpCode\n";
    echo "Response: $response\n\n";
    return json_decode($response, true);
}

$baseUrl = "http://localhost/vishwakannadanaadi-public/api";
$token = "VKN_USER_VERIFY_" . bin2hex(random_bytes(5));

// 1. Test View
testEndpoint("$baseUrl/articles/view.php", [
    'browser_token' => $token,
    'article_id' => 1,
    'platform' => 'web'
]);

// 2. Test Like
testEndpoint("$baseUrl/articles/like.php", [
    'browser_token' => $token,
    'article_id' => 1,
    'action' => 'like',
    'platform' => 'web'
]);

// 3. Verify Database
echo "Verifying database entries...\n";
$stmt = $pdo->prepare("SELECT * FROM user_log WHERE browser_token = ? ORDER BY id DESC");
$stmt->execute([$token]);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Found " . count($logs) . " logs for token $token\n";
foreach ($logs as $log) {
    echo "ID: {$log['id']}, Action: {$log['action_type']}, Article: {$log['article_id']}\n";
}

$viewStmt = $pdo->prepare("SELECT COUNT(*) FROM article_views WHERE browser_token = ? AND article_id = 1");
$viewStmt->execute([$token]);
echo "Article Views: " . $viewStmt->fetchColumn() . "\n";

$likeStmt = $pdo->prepare("SELECT COUNT(*) FROM article_likes WHERE browser_token = ? AND article_id = 1");
$likeStmt->execute([$token]);
echo "Article Likes: " . $likeStmt->fetchColumn() . "\n";
