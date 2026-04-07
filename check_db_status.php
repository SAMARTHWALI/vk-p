<?php
try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
    echo "Connected to MySQL successfully\n";
    $query = $pdo->query('SHOW DATABASES');
    $databases = $query->fetchAll(PDO::FETCH_COLUMN);
    echo "Databases found: " . implode(', ', $databases) . "\n";
    if (in_array('vkn_new', $databases)) {
        echo "vkn_new database exists\n";
    } else {
        echo "vkn_new database DOES NOT exist\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
