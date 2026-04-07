<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Adding 'slug' column to categories table...\n";
    
    // 1. Add column
    $pdo->exec("ALTER TABLE categories ADD COLUMN IF NOT EXISTS slug VARCHAR(100) NULL AFTER category_name");
    echo "Column added.\n";
    
    // 2. Populate slugs
    echo "Populating slugs from category_name...\n";
    $stmt = $pdo->query("SELECT id, category_name FROM categories WHERE slug IS NULL OR slug = ''");
    $categories = $stmt->fetchAll();
    
    $updateStmt = $pdo->prepare("UPDATE categories SET slug = ? WHERE id = ?");
    
    foreach ($categories as $cat) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $cat['category_name'])));
        $updateStmt->execute([$slug, $cat['id']]);
        echo "Updated category ID {$cat['id']}: {$cat['category_name']} -> $slug\n";
    }
    
    echo "Migration complete!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
