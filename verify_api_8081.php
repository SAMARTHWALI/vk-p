<?php
$url = 'http://localhost:8081/api/articles/feed.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
if ($response === false) {
    echo "CURL Error: " . curl_error($ch) . "\n";
}
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Status Code: $httpCode\n";
echo "Response Length: " . strlen($response) . " bytes\n";
if ($httpCode == 200) {
    echo "API is working correctly!\n";
    $data = json_decode($response, true);
    if (isset($data['success']) && $data['success']) {
        echo "Success status in JSON response.\n";
    }
} else {
    echo "API failed with code $httpCode\n";
}
?>
