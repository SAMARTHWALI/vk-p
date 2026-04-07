<?php
require 'api/config/database.php';

$url = 'http://localhost/vishwakannadanaadi-public/api/guest/save-categories.php';
$data = [
    'browser_token' => 'VKN_USER_DEBUG_123',
    'category_ids' => [1, 2, 3],
    'is_initial' => true,
    'platform' => 'web'
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
];

$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo "Response Code: " . $http_response_header[0] . "\n";
echo "Response Body: " . $result . "\n";
