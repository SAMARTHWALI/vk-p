<?php
// Test if API endpoints are working
header('Content-Type: application/json');

// Test 1: Categories List
echo "Testing Categories List API:\n";
$ch = curl_init('http://localhost/vishwakannadanaadi-public/api/categories/list.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
echo "Categories: " . $response . "\n\n";
curl_close($ch);

// Test 2: Guest Register
echo "Testing Guest Register API:\n";
$ch = curl_init('http://localhost/vishwakannadanaadi-public/api/guest/register-token.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'platform' => 'web',
    'device_type' => 'desktop',
    'os' => 'web'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
echo "Guest Register: " . $response . "\n\n";
curl_close($ch);

// Test 3: Save Categories
echo "Testing Save Categories API:\n";
$testToken = 'test_token_123';
$ch = curl_init('http://localhost/vishwakannadanaadi-public/api/guest/save-categories.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'browser_token' => $testToken,
    'category_ids' => [1, 2],
    'is_initial' => true,
    'platform' => 'web'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
echo "Save Categories: " . $response . "\n";
curl_close($ch);
?>
