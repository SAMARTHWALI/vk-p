<?php
// Use 127.0.0.1 to avoid localhost socket issues in CLI
$host = '127.0.0.1';
$dbname = 'vishwa_kannada_naadi';
$username = 'root';
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "=== CATEGORY CHECK ===\n";
    $stmt = $pdo->query("SELECT * FROM categories WHERE slug = 'kannada-literature'");
    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($cat) {
        echo "Category Found: " . $cat['name'] . " (ID: " . $cat['id'] . ")\n";
        
        echo "\n=== ARTICLES CHECK ===\n";
        $stmt = $pdo->prepare("SELECT id, title, slug, featured_image FROM articles WHERE category_id = ?");
        $stmt->execute([$cat['id']]);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Found " . count($articles) . " articles in this category.\n";
        foreach ($articles as $a) {
            echo "- " . $a['title'] . " (Image: " . $a['featured_image'] . ")\n";
            // Check if image exists
            $imgPath = __DIR__ . '/' . $a['featured_image'];
            if (file_exists($imgPath)) {
                echo "  [OK] Image exists on disk.\n";
            } else {
                echo "  [FAIL] Image NOT found at: $imgPath\n";
            }
        }
    } else {
        echo "[FAIL] Category 'kannada-literature' NOT found.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
