<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Inspecting article_likes table...\n";
    $stmt = $pdo->query("DESCRIBE article_likes");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    print_r($columns);
    
    // Check if new columns exist
    $needed = ['browser_token', 'user_type', 'user_id'];
    $missing = array_diff($needed, $columns);
    
    if (!empty($missing)) {
        echo "Missing columns: " . implode(', ', $missing) . "\n";
    } else {
        echo "All columns present.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
