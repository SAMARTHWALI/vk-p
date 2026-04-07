<?php
// debug_liked_array.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';

$browserToken = 'VKN_USER_STATE_TRACK';
$articleId = 15; 

echo "Testing Liked Articles Array for Token: $browserToken\n";

try {
    // 1. Ensure user exists
    $pdo->prepare("INSERT IGNORE INTO browser_users (browser_token, platform) VALUES (?, 'app')")
        ->execute([$browserToken]);
        
    // 2. Clear previous likes/logs for cleanliness
    $pdo->prepare("UPDATE browser_users SET liked_articles = NULL WHERE browser_token = ?")->execute([$browserToken]);
    $pdo->prepare("DELETE FROM article_likes WHERE browser_token = ?")->execute([$browserToken]);
    
    // 3. Like Article (Call API Logic simulation or CURL? Let's use CURL for full flow if possible, but script logic is faster to test db)
    // Actually, let's call the API via CURL to test the PHP file logic we just edited
} catch (PDOException $e) {
    echo "Setup Error: " . $e->getMessage() . "\n";
    exit;
}

echo "Setup Complete. Now calling API...\n";
// Call Like API
$url = "http://localhost/vishwakannadanaadi-public/api/articles/like.php";
$data = json_encode([
    'browser_token' => $browserToken,
    'article_id' => $articleId,
    'action' => 'like'
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
echo "Like Response: $response\n";

// Check DB
$row = $pdo->query("SELECT liked_articles FROM browser_users WHERE browser_token = '$browserToken'")->fetch(PDO::FETCH_ASSOC);
echo "DB State: " . ($row['liked_articles'] ?? 'NULL') . "\n";

// Call Unlike API
echo "Unliking...\n";
$data = json_encode([
    'browser_token' => $browserToken,
    'article_id' => $articleId,
    'action' => 'unlike'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
$response = curl_exec($ch);
echo "Unlike Response: $response\n";

// Check DB
$row = $pdo->query("SELECT liked_articles FROM browser_users WHERE browser_token = '$browserToken'")->fetch(PDO::FETCH_ASSOC);
echo "DB State (should be empty array or null): " . ($row['liked_articles'] ?? 'NULL') . "\n";
