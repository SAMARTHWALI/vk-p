<?php
/**
 * Verification script for Category Pre-selection
 */
require_once 'api/config/database.php';

$testToken = 'VKN_VERIFY_FIX_' . time();
$catId = 1; // Assuming Entertainment or similar exists

echo "<h1>Verifying Category Pre-selection Fix</h1>";

try {
    // 1. Insert test preference
    $stmt = $pdo->prepare("
        INSERT INTO user_category_preferences (user_type, browser_token, category_id, is_initial_selection)
        VALUES ('guest', ?, ?, 1)
    ");
    $stmt->execute([$testToken, $catId]);
    echo "<p>✓ Inserted test preference for token: $testToken (Category ID: $catId)</p>";

    // 2. Fetch via new API
    $apiUrl = "http://localhost/vishwakannadanaadi-public/api/guest/get-categories.php?browser_token=$testToken";
    $responseJson = file_get_contents($apiUrl);
    $response = json_decode($responseJson, true);

    if ($response && $response['success'] && in_array($catId, $response['data']['category_ids'])) {
        echo "<p style='color:green'>✓ API correctly returned the pre-selected category!</p>";
        echo "<pre>" . json_encode($response, JSON_PRETTY_PRINT) . "</pre>";
    } else {
        echo "<p style='color:red'>✗ API failed to return the pre-selected category.</p>";
        echo "<pre>" . json_encode($response, JSON_PRETTY_PRINT) . "</pre>";
    }

    // 3. Cleanup
    $pdo->prepare("DELETE FROM user_category_preferences WHERE browser_token = ?")->execute([$testToken]);
    echo "<p>✓ Cleaned up test data.</p>";

} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
