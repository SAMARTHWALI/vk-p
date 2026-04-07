<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Updating article_likes schema...\n";
    
    // 1. Add user_type column
    $pdo->exec("
        ALTER TABLE article_likes 
        ADD COLUMN IF NOT EXISTS user_type ENUM('guest', 'registered') NOT NULL DEFAULT 'guest' AFTER id
    ");
    echo "Added user_type.\n";

    // 2. Add browser_token column
    $pdo->exec("
        ALTER TABLE article_likes 
        ADD COLUMN IF NOT EXISTS browser_token VARCHAR(100) NULL AFTER user_type
    ");
    echo "Added browser_token.\n";

    // 3. Add user_id column
    $pdo->exec("
        ALTER TABLE article_likes 
        ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER browser_token
    ");
    echo "Added user_id.\n";

    // 4. Add Indexes
    try {
        $pdo->exec("CREATE INDEX idx_user_likes ON article_likes (user_type, user_id, browser_token)");
        echo "Added index idx_user_likes.\n";
    } catch (PDOException $e) {
        echo "Index might already exist or error: " . $e->getMessage() . "\n";
    }

    try {
        $pdo->exec("CREATE INDEX idx_article_likes ON article_likes (article_id)");
        echo "Added index idx_article_likes.\n";
    } catch (PDOException $e) {
         echo "Index might already exist.\n";
    }
    
    echo "Schema update complete.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
