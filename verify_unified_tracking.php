<?php
require 'api/config/database.php';

$url = 'http://localhost/vishwakannadanaadi-public/api/logging/track.php';
$newToken = 'VKN_USER_AUTO_TEST_' . bin2hex(random_bytes(4));

echo "Testing with NEW TOKEN: $newToken\n";

// 1. Test app_open (should auto-register)
$data = [
    'browser_token' => $newToken,
    'action_type' => 'app_open',
    'platform' => 'web',
    'device_type' => 'desktop',
    'os' => 'Windows'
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
echo "App Open Response: $result\n";

// 2. Test article_view (should sync to article_views)
$data['action_type'] = 'article_view';
$data['article_id'] = 1; // Assuming article 1 exists
$options['http']['content'] = json_encode($data);
$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);
echo "Article View Response: $result\n";

// 3. Test article_like (should sync to article_likes)
$data['action_type'] = 'article_like';
$options['http']['content'] = json_encode($data);
$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);
echo "Article Like Response: $result\n";

echo "\nVerification complete. Use inspect_tracking_v2.php to check database counts.\n";
