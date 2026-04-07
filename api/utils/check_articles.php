<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Checking articles table count...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM articles");
    $count = $stmt->fetchColumn();
    echo "Total articles: $count\n";

    if ($count > 0) {
        echo "Sample article:\n";
        $stmt = $pdo->query("SELECT id, title, category_id, status FROM articles LIMIT 1");
        print_r($stmt->fetch(PDO::FETCH_ASSOC));
    } else {
        echo "No articles found! We need to seed some dummy data.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
