<?php
// fix_likes_schema_final.php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Final check of article_likes schema...\n";

    // Check if browser_token exists
    $cols = $pdo->query("DESCRIBE article_likes")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('browser_token', $cols)) {
        echo "Adding browser_token...\n";
        $pdo->exec("ALTER TABLE article_likes ADD COLUMN browser_token VARCHAR(100) NULL AFTER user_type");
    }

    if (!in_array('user_type', $cols)) {
         echo "Adding user_type...\n";
         $pdo->exec("ALTER TABLE article_likes ADD COLUMN user_type ENUM('guest', 'registered') NOT NULL DEFAULT 'guest' AFTER id");
    }
    
    // Check key constraint - ensure it's not strictly UNIQUE on just user_id if guest
    // Show indexes
    echo "Indexes:\n";
    $indexes = $pdo->query("SHOW INDEX FROM article_likes")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($indexes as $idx) {
        echo $idx['Key_name'] . " -> " . $idx['Column_name'] . "\n";
    }

    echo "Schema check complete.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
