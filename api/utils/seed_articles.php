<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Seeding articles...\n";
    
    // Get all categories
    $stmt = $pdo->query("SELECT id, category_name FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $insertStmt = $pdo->prepare("
        INSERT INTO articles (title, slug, content, category_id, status, featured_image, created_at)
        VALUES (?, ?, ?, ?, 'published', ?, NOW())
    ");
    
    foreach ($categories as $cat) {
        $catId = $cat['id'];
        $catName = $cat['category_name'];
        echo "Seeding for: $catName (ID: $catId)\n";
        
        for ($i = 1; $i <= 3; $i++) {
            $title = "$catName News Update #$i";
            $slug = strtolower(str_replace(' ', '-', $title));
            $content = "<p>This is a sample article for the <strong>$catName</strong> category. It contains dummy data for testing purposes.</p>";
            // Use a placeholder image or leave null. 
            // Using a reliable placeholder service if needed, or local path.
            // Let's use a generic placeholder URL.
            $image = "https://via.placeholder.com/600x400?text=" . urlencode($catName . " " . $i);

            // Check if exists based on slug to avoid duplicates
            $check = $pdo->prepare("SELECT id FROM articles WHERE slug = ?");
            $check->execute([$slug]);
            if ($check->fetch()) {
                echo " - Skipped (exists): $title\n";
                continue;
            }

            try {
                $insertStmt->execute([$title, $slug, $content, $catId, $image]);
                echo " + Created: $title\n";
            } catch (PDOException $e) {
                echo " ! Failed: $e->getMessage()\n";
            }
        }
    }
    
    echo "Seeding complete.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
