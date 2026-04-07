<?php
// add_liked_history_column.php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Adding liked_articles JSON column to user tables...\n";

    // 1. browser_users
    $cols = $pdo->query("DESCRIBE browser_users")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('liked_articles', $cols)) {
        $pdo->exec("ALTER TABLE browser_users ADD COLUMN liked_articles JSON NULL COMMENT 'Array of liked article IDs'");
        echo "Added liked_articles to browser_users.\n";
    }

    // 2. unique_users
    $cols = $pdo->query("DESCRIBE unique_users")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('liked_articles', $cols)) {
        $pdo->exec("ALTER TABLE unique_users ADD COLUMN liked_articles JSON NULL COMMENT 'Array of liked article IDs'");
        echo "Added liked_articles to unique_users.\n";
    }

    echo "Columns added successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
