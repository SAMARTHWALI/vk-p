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
    
    // Describe Schema
    echo "--- Schema ---\n";
    try {
        $stmt = $pdo->query("DESCRIBE $table");
        $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($cols as $col) {
            echo "{$col['Field']} - {$col['Type']} - {$col['Null']} - {$col['Key']}\n";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    // Show Data
    echo "--- Data (Last 5) ---\n";
    try {
        $stmt = $pdo->query("SELECT * FROM $table ORDER BY id DESC LIMIT 5");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($rows)) {
            echo "No data found.\n";
        } else {
            foreach ($rows as $row) {
                print_r($row);
            }
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
