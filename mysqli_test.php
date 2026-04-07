<?php
header('Content-Type: text/plain');
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'vkn_new';

echo "Testing MySQLi connection...\n";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully via MySQLi\n";

$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    echo "Table: " . $row[0] . "\n";
}
$conn->close();
?>
