<?php
// Quick test of feed.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$browserToken = 'VKN_USER_4321F8D7D72A299B7587';

echo "<h2>Testing feed.php directly</h2>\n";

try {
    $url = "http://localhost/vishwakannadanaadi-public/api/articles/feed.php?browser_token=$browserToken&page=1&limit=10";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "<p><strong>HTTP Code:</strong> $httpCode</p>\n";
    echo "<p><strong>Response:</strong></p>\n";
    echo "<pre>" . htmlspecialchars($response) . "</pre>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red'>Error: " . $e->getMessage() . "</p>\n";
}
?>
