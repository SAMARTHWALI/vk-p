<?php
// migrate_arrays_to_user_log.php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Migrating History Arrays to user_log...\n";
    
    // 1. Add Columns to user_log
    $cols = $pdo->query("DESCRIBE user_log")->fetchAll(PDO::FETCH_COLUMN);
    $newCols = ['viewed_articles', 'viewed_categories', 'liked_articles'];
    
    foreach ($newCols as $col) {
        if (!in_array($col, $cols)) {
            $pdo->exec("ALTER TABLE user_log ADD COLUMN $col JSON NULL COMMENT 'Aggregated User History'");
            echo "Added $col to user_log.\n";
        }
    }
    
    // 2. Add Unique Index for Upsert support (if we treat it as state)
    // We want ONE row per user ideally for the state. 
    // BUT user_log might have duplicates. 
    // We'll create a new index? Or just rely on logic?
    // Let's add an index to speed up lookup by user
    
    // Check if index exists
    $indices = $pdo->query("SHOW INDEX FROM user_log WHERE Key_name = 'idx_user_log_state_lookup'")->fetchAll();
    if (empty($indices)) {
        // Index for finding the user's row quickly
        $pdo->exec("CREATE INDEX idx_user_log_state_lookup ON user_log (user_type, user_id, browser_token)");
        echo "Added index idx_user_log_state_lookup.\n";
    }

    echo "Schema updated.\n";
    
    // 3. Optional: Drop columns from browser_users/unique_users?
    // User said "dont do it in browser_users". 
    // I will NOT drop them yet to avoid data loss during dev, but code will stop using them.
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
