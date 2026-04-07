<?php
// Recommendation Engine Verification Script
require_once 'api/config/database.php';

function getFeed($token) {
    echo "Fetching feed for token: $token...\n";
    $url = "http://localhost/vishwakannadanaadi-public/api/articles/feed.php?browser_token=$token&limit=5";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if (!$data || !$data['success']) {
        echo "Error fetching feed: " . ($data['message'] ?? 'Unknown error') . "\n";
        return [];
    }
    
    echo "Recommendation Type: " . ($data['data']['recommendation_type'] ?? 'personalized') . "\n";
    foreach ($data['data']['articles'] as $index => $article) {
        echo ($index + 1) . ". [ID: {$article['id']}] Category: {$article['category_name']} - Title: " . substr($article['title'], 0, 40) . "...\n";
    }
    echo "-----------------------------------\n";
    return $data['data']['articles'];
}

function simulateAction($endpoint, $data) {
    echo "Simulating action: $endpoint\n";
    $url = "http://localhost/vishwakannadanaadi-public/api/articles/$endpoint";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_exec($ch);
    curl_close($ch);
}

$token = "RECO_TEST_" . bin2hex(random_bytes(4));

echo "--- STEP 1: INITIAL FEED (NO PREFERENCES) ---\n";
getFeed($token);

echo "--- STEP 2: SETTING PREFERENCES (Science & Literature) ---\n";
// Normally this would happen via save-categories.php, but let's just insert into DB for speed or use track.php for category_select
simulateAction("../logging/track.php", [
    'browser_token' => $token,
    'action_type' => 'category_select',
    'category_id' => 1, // Science based on previous seed
    'platform' => 'web'
]);
simulateAction("../logging/track.php", [
    'browser_token' => $token,
    'action_type' => 'category_select',
    'category_id' => 5, // Literature based on previous seed
    'platform' => 'web'
]);
getFeed($token);

echo "--- STEP 3: LIKING A SPECIFIC CATEGORY (Literature) ---\n";
// Find a literature article ID from DB
$stmt = $pdo->prepare("SELECT id FROM articles WHERE category_id = 5 LIMIT 2");
$stmt->execute();
$litIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

foreach ($litIds as $id) {
    echo "Liking article $id (Literature)\n";
    simulateAction("like.php", [
        'browser_token' => $token,
        'article_id' => $id,
        'action' => 'like',
        'platform' => 'web'
    ]);
}
getFeed($token);
