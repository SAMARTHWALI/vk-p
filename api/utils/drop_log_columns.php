<?php
// drop_log_columns.php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Dropping redundant columns from user_log...\n";
    
    // Check if columns exist before dropping to prevent errors
    $cols = $pdo->query("DESCRIBE user_log")->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('article_id', $cols)) {
        $pdo->exec("ALTER TABLE user_log DROP COLUMN article_id");
        echo "Dropped article_id.\n";
    }
    
    if (in_array('category_id', $cols)) {
        $pdo->exec("ALTER TABLE user_log DROP COLUMN category_id");
        echo "Dropped category_id.\n";
    }
    
    echo "Schema update complete.\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
