<?php
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode(['article_id' => 1, 'browser_token' => 'VKN_USER_TEST_DOUBLE_VIEW']),
        'ignore_errors' => true
    ]
]);
$res1 = file_get_contents('http://localhost:8081/api/articles/view.php', false, $context);
$res2 = file_get_contents('http://localhost:8081/api/articles/view.php', false, $context);
echo "Req 1: " . json_decode($res1)->data->view_count . "\n";
echo "Req 2: " . json_decode($res2)->data->view_count . "\n";
