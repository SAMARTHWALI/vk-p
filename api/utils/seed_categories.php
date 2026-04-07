<?php
// seed_categories.php
require_once __DIR__ . '/../config/database.php';

try {
    // 1. Check if categories exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    $count = $stmt->fetchColumn();
    
    echo "Current category count: " . $count . "\n";
    
    if ($count == 0) {
        echo "Seeding categories...\n";
        
        $categories = [
            ['Politics', 'politics'],
            ['Sports', 'sports'],
            ['Entertainment', 'entertainment'],
            ['Technology', 'technology'],
            ['Health', 'health'],
            ['Business', 'business'],
            ['Karnataka', 'karnataka'],
            ['India', 'india'],
            ['World', 'world']
        ];
        
        $insertStmt = $pdo->prepare("INSERT INTO categories (category_name, slug) VALUES (?, ?)");
        
        foreach ($categories as $cat) {
            $insertStmt->execute($cat);
            echo "Inserted: " . $cat[0] . "\n";
        }
        
        echo "Seeding complete!\n";
    } else {
        echo "Categories already exist. No action taken.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
