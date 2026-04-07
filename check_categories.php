<?php
// Use 127.0.0.1 to avoid localhost socket issues in CLI
$host = '127.0.0.1';
$dbname = 'vishwa_kannada_naadi';
$username = 'root';
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Categories:\n";
    foreach ($categories as $cat) {
        echo "ID: " . $cat['id'] . " - Name: " . $cat['name'] . " - Slug: " . $cat['slug'] . "\n";
    }

    echo "\nArticles Table Structure:\n";
    $stmt = $pdo->query("DESCRIBE articles");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo $col['Field'] . " (" . $col['Type'] . ")\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
