<?php
require_once 'api/config/database.php';
$tables = ['user_category_preferences', 'article_likes', 'user_log', 'article_views'];
echo "<h1>Table Structures</h1>";
foreach ($tables as $table) {
    echo "<h2>$table</h2>";
    try {
        $stmt = $pdo->query("DESCRIBE $table");
        echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
        }
        echo "</table>";
    } catch (Exception $e) {
        echo "<p style='color:red'>Table $table not found or error.</p>";
    }
}
