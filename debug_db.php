<?php
// debug_db.php
$host = '127.0.0.1';
$dbname = 'vishwa_kannada_naadi';
$username = 'root';
$password = ''; 

echo "<h1>Database Debugger</h1>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>✓ Database connected.</p>";

    // 1. Check schemas
    echo "<h2>1. Table Schemas</h2>";
    $tables = ['categories', 'articles', 'staff_users'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("DESCRIBE $table");
            echo "<h3>$table</h3><table border='1'><tr><th>Field</th><th>Type</th></tr>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
            }
            echo "</table>";
        } catch (Exception $e) {
            echo "<p style='color:red'>Error describing $table: " . $e->getMessage() . "</p>";
        }
    }

    // 2. Check Valid IDs
    echo "<h2>2. Existing Data</h2>";
    
    // Categories
    $stmt = $pdo->query("SELECT id, category_name, slug FROM categories");
    echo "<h3>Categories:</h3><ul>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<li>ID: {$row['id']} - {$row['category_name']} ({$row['slug']})</li>";
    }
    echo "</ul>";

    // Authors (Staff)
    $stmt = $pdo->query("SELECT id, username, email FROM staff_users");
    echo "<h3>Authors (Staff Users):</h3><ul>";
    $authors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($authors)) {
        echo "<li style='color:red'>NO AUTHORS FOUND! Insert functionality will fail if it relies on author_id.</li>";
        // Create default admin if missing
        $sql = "INSERT INTO staff_users (username, email, password, role) VALUES ('admin', 'admin@example.com', 'password', 'admin')";
        $pdo->query($sql);
        echo "<li style='color:blue'>Created default admin (ID: " . $pdo->lastInsertId() . ")</li>";
        $authors = [['id' => $pdo->lastInsertId()]];
    } else {
        foreach ($authors as $row) {
            echo "<li>ID: {$row['id']} - {$row['username']}</li>";
        }
    }
    echo "</ul>";

    // 3. Test Insertion
    echo "<h2>3. Test Insert</h2>";
    $catId = $pdo->query("SELECT id FROM categories LIMIT 1")->fetchColumn();
    $authId = $authors[0]['id'];
    
    echo "<p>Attempting to insert test article with Category ID: $catId, Author ID: $authId</p>";
    
    $testSlug = 'test-article-' . time();
    $sql = "INSERT INTO articles (category_id, author_id, title, slug, content, excerpt, featured_image, status, created_at, updated_at) 
            VALUES (?, ?, 'Test Article', ?, '<p>Content</p>', 'Excerpt', 'image.jpg', 'published', NOW(), NOW())";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$catId, $authId, $testSlug]);
        echo "<p style='color:green'>✓ Test insert SUCCESSFUL! (ID: " . $pdo->lastInsertId() . ")</p>";
        
        // Clean up
        $pdo->query("DELETE FROM articles WHERE slug = '$testSlug'");
        echo "<p>Test article cleaned up.</p>";
    } catch (Exception $e) {
        echo "<p style='color:red; font-weight:bold'>✗ Test insert FAILED: " . $e->getMessage() . "</p>";
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
