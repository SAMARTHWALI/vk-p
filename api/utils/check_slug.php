<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Checking 'slug' column in categories table...\n";
    $stmt = $pdo->query("SELECT slug FROM categories LIMIT 1");
    $result = $stmt->fetch();
    echo "Column 'slug' exists.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    if (strpos($e->getMessage(), "Unknown column 'slug'") !== false) {
        echo "Diagnosis: 'slug' column is MISSING.\n";
    }
}
