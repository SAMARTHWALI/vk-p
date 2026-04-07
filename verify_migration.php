<?php
/**
 * Verification script for Guest-to-User Data Migration
 */
require_once 'api/config/database.php';
require_once 'api/utils/migration.php';

$testToken = 'VKN_MIGRATE_TEST_' . time();
$testEmail = 'migrate_test_' . time() . '@example.com';
$catId = 1;
$articleId = 1;

echo "<h1>Verifying Guest-to-User Data Migration</h1>";

try {
    // 1. Setup Guest Data
    $pdo->prepare("
        INSERT INTO user_category_preferences (user_type, browser_token, category_id)
        VALUES ('guest', ?, ?)
    ")->execute([$testToken, $catId]);
    
    $pdo->prepare("
        INSERT INTO article_likes (user_type, browser_token, article_id)
        VALUES ('guest', ?, ?)
    ")->execute([$testToken, $articleId]);

    echo "<p>✓ Created guest data for token: $testToken</p>";

    // 2. Create a User to migrate to
    $pdo->prepare("
        INSERT INTO unique_users (name, email, password_hash, status)
        VALUES ('Migrate Test', ?, 'hash', 'active')
    ")->execute([$testEmail]);
    $userId = $pdo->lastInsertId();
    echo "<p>✓ Created user ID: $userId ($testEmail)</p>";

    // 3. Run Migration
    $success = migrateGuestData($pdo, $userId, $testToken);
    
    if ($success) {
        echo "<p style='color:green'>✓ Migration utility returned success.</p>";
        
        // 4. Verify Data in DB
        $prefStmt = $pdo->prepare("SELECT id FROM user_category_preferences WHERE user_type = 'registered' AND user_id = ? AND category_id = ?");
        $prefStmt->execute([$userId, $catId]);
        
        $likeStmt = $pdo->prepare("SELECT id FROM article_likes WHERE user_type = 'registered' AND user_id = ? AND article_id = ?");
        $likeStmt->execute([$userId, $articleId]);
        
        if ($prefStmt->fetch() && $likeStmt->fetch()) {
            echo "<p style='color:green'>✓ DATA SUCCESSFULLY MIGRATED in database!</p>";
        } else {
            echo "<p style='color:red'>✗ Data NOT found in database after migration.</p>";
        }
    } else {
        echo "<p style='color:red'>✗ Migration utility failed.</p>";
    }

    // 5. Cleanup
    $pdo->prepare("DELETE FROM user_category_preferences WHERE user_id = ?")->execute([$userId]);
    $pdo->prepare("DELETE FROM article_likes WHERE user_id = ?")->execute([$userId]);
    $pdo->prepare("DELETE FROM unique_users WHERE id = ?")->execute([$userId]);
    echo "<p>✓ Cleaned up test data.</p>";

} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
