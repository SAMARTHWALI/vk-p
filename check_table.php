<?php
// Check current table structure
require_once __DIR__ . '/api/config/database.php';

echo "<h2>Database Diagnostic</h2>\n";

// Check if table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'user_category_preferences'");
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo "<p style='color: green'>✓ Table 'user_category_preferences' EXISTS</p>\n";
        
        // Show structure
        echo "<h3>Current Table Structure:</h3>\n";
        $stmt = $pdo->query("DESCRIBE user_category_preferences");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse'>\n";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>\n";
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td>" . $col['Field'] . "</td>";
            echo "<td>" . $col['Type'] . "</td>";
            echo "<td>" . $col['Null'] . "</td>";
            echo "<td>" . $col['Key'] . "</td>";
            echo "<td>" . $col['Default'] . "</td>";
            echo "<td>" . $col['Extra'] . "</td>";
            echo "</tr>\n";
        }
        echo "</table>\n";
        
        // Check for category_id specifically
        $hasCategory = false;
        foreach ($columns as $col) {
            if ($col['Field'] === 'category_id') {
                $hasCategory = true;
                break;
            }
        }
        
        if ($hasCategory) {
            echo "<p style='color: green; font-weight: bold'>✓ Column 'category_id' EXISTS!</p>\n";
        } else {
            echo "<p style='color: red; font-weight: bold'>✗ Column 'category_id' DOES NOT EXIST!</p>\n";
            echo "<p>YOU NEED TO RUN THE FIX SQL!</p>\n";
        }
        
    } else {
        echo "<p style='color: red'>✗ Table 'user_category_preferences' DOES NOT EXIST!</p>\n";
        echo "<p>Run phase2_schema.sql or fix_category_table.sql</p>\n";
    }
    
    // Show current database
    $stmt = $pdo->query("SELECT DATABASE()");
    $dbName = $stmt->fetchColumn();
    echo "<hr><p><strong>Current Database:</strong> $dbName</p>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red'>Error: " . $e->getMessage() . "</p>\n";
}
?>
