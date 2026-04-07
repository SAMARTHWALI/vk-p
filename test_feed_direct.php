<?php
// Simple direct test of feed.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Direct Feed.php Test</h2>\n";

$_GET['browser_token'] = 'VKN_USER_4321F8D7D72A299B7587';
$_GET['page'] = 1;
$_GET['limit'] = 10;

ob_start();
try {
    include __DIR__ . '/api/articles/feed.php';
} catch (Throwable $e) {
    ob_end_clean();
    echo "<p style='color:red'><strong>PHP Error:</strong> " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
