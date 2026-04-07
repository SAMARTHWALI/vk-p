<?php
require 'api/config/database.php';

$tables = [
    'browser_users', 
    'user_category_preferences', 
    'user_log',
    'article_views',
    'article_likes'
];

foreach ($tables as $table) {
    echo "=== TABLE: $table ===\n";
    
    // Count Rows
    try {
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "Total Rows: $count\n";
    } catch (Exception $e) {
        echo "Count Error: " . $e->getMessage() . "\n";
    }

    // Show Data (Last 3)
    echo "--- Last 3 Entries ---\n";
    try {
        $stmt = $pdo->query("SELECT * FROM $table ORDER BY id DESC LIMIT 3");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            print_r($row);
        }
    } catch (Exception $e) {
        echo "Select Error: " . $e->getMessage() . "\n";
    }
    
    // Search for Debug Token
    echo "--- Search for VKN_USER_DEBUG_123 ---\n";
    try {
        $stmt = $pdo->prepare("SELECT * FROM $table WHERE browser_token = ?");
        $stmt->execute(['VKN_USER_DEBUG_123']);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($rows)) {
            echo "Not found.\n";
        } else {
            foreach ($rows as $row) {
                print_r($row);
            }
        }
    } catch (Exception $e) {
        // Table might not have browser_token column
    }
    echo "\n";
}
