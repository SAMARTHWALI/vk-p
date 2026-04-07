<?php
// Manual debug script for like.php 500 error
// Mimics the request from the user's screenshot

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REMOTE_ADDR'] = '::1';

// Mock JSON input
$input = json_encode([
    'browser_token' => 'VKN_USER_4321F8D7D72A299B7587',
    'article_id' => 19,
    'action' => 'like',
    'platform' => 'web',
    'session_id' => 'DEBUG_SESSION_123'
]);

// This is a bit tricky since getJsonInput() reads stdin
// We'll modify like.php slightly or just run it with a pipe
// For now, let's just see if there's a syntax error by including it

try {
    echo "Checking for syntax errors in like.php...\n";
    // We can't easily run it directly due to sendError exit() etc.
    // But we can check syntax
    $output = shell_exec('php -l c:\xampp\htdocs\vishwakannadanaadi-public\api\articles\like.php');
    echo $output . "\n";
    
    $output2 = shell_exec('php -l c:\xampp\htdocs\vishwakannadanaadi-public\api\utils\token.php');
    echo $output2 . "\n";

    echo "\nAttempting to execute with data...\n";
    
    // Create a temp file with the input
    $tempFile = 'C:\xampp\htdocs\vishwakannadanaadi-public\tmp_input.json';
    file_put_contents($tempFile, $input);
    
    // Run the script and pipe the input
    // Note: php://input usually needs a real request, but we can try setting it or just mocking the function
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
