<?php
// Test actual feed.php API
$browserToken = 'VKN_USER_4321F8D7D72A299B7587';
$url = "http://localhost/vishwakannadanaadi-public/api/articles/feed.php?browser_token=$browserToken&page=1&limit=10";

echo "<h2>Testing Feed API</h2>\n";
echo "<p><strong>URL:</strong> $url</p>\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);
curl_close($ch);

echo "<p><strong>HTTP Status:</strong> $httpCode</p>\n";
echo "<h3>Response Body:</h3>\n";
echo "<pre>" . htmlspecialchars($body) . "</pre>\n";

echo "<h3>Parsed JSON:</h3>\n";
$data = json_decode($body, true);
if ($data) {
    echo "<pre>" . print_r($data, true) . "</pre>\n";
    
    if (isset($data['articles'])) {
        echo "<p><strong>Article Count:</strong> " . count($data['articles']) . "</p>\n";
    }
} else {
    echo "<p style='color:red'>Failed to parse JSON!</p>\n";
}
?>
