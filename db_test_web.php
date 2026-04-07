<?php
header('Content-Type: text/plain');
require_once 'api/config/database.php';
echo "Database connection successful!\n";
$query = $pdo->query('SHOW TABLES');
$tables = $query->fetchAll(PDO::FETCH_COLUMN);
echo "Tables: " . implode(', ', $tables) . "\n";
?>
