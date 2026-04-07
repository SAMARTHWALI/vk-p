<?php
// Quick database check script
require_once 'api/config/database.php';

try {
    $stmt = $pdo->prepare("SELECT id, title, featured_image FROM articles LIMIT 5");
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Sample articles from database:\n\n";
    foreach ($articles as $article) {
        echo "ID: {$article['id']}\n";
        echo "Title: {$article['title']}\n";
        echo "Image: " . ($article['featured_image'] ?: 'NULL') . "\n";
        echo "---\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
