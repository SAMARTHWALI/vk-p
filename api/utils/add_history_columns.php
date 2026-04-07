<?php
// add_history_columns.php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Adding history JSON columns to user tables...\n";

    // 1. browser_users
    $cols = $pdo->query("DESCRIBE browser_users")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('viewed_articles', $cols)) {
        $pdo->exec("ALTER TABLE browser_users ADD COLUMN viewed_articles JSON NULL COMMENT 'Array of article IDs'");
        echo "Added viewed_articles to browser_users.\n";
    }
    if (!in_array('viewed_categories', $cols)) {
        $pdo->exec("ALTER TABLE browser_users ADD COLUMN viewed_categories JSON NULL COMMENT 'Array of category IDs'");
        echo "Added viewed_categories to browser_users.\n";
    }

    // 2. unique_users
    $cols = $pdo->query("DESCRIBE unique_users")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('viewed_articles', $cols)) {
        $pdo->exec("ALTER TABLE unique_users ADD COLUMN viewed_articles JSON NULL COMMENT 'Array of article IDs'");
        echo "Added viewed_articles to unique_users.\n";
    }
    if (!in_array('viewed_categories', $cols)) {
        $pdo->exec("ALTER TABLE unique_users ADD COLUMN viewed_categories JSON NULL COMMENT 'Array of category IDs'");
        echo "Added viewed_categories to unique_users.\n";
    }

    echo "Columns added successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
