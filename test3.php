<?php
$token = 'VKN_USER_DUAL_TEST_01';
$articleId = 1;

$context1 = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json\r\n", 'content' => json_encode(['article_id' => $articleId, 'browser_token' => $token, 'platform' => 'app']), 'ignore_errors' => true]]);
$res1 = file_get_contents('http://localhost:8081/api/articles/view.php', false, $context1);

$context2 = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json\r\n", 'content' => json_encode(['action_type' => 'article_view', 'article_id' => $articleId, 'browser_token' => $token, 'platform' => 'app']), 'ignore_errors' => true]]);
$res2 = file_get_contents('http://localhost:8081/api/logging/track.php', false, $context2);

echo "View.php Response: " . json_decode($res1)->data->view_count . "\n";
// Track php doesn't return view count, so let's hit view.php again to fetch latest view count
$res3 = file_get_contents('http://localhost:8081/api/articles/view.php', false, $context1);
echo "Final View Count: " . json_decode($res3)->data->view_count . "\n";
