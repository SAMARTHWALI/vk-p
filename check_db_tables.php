<?php
require 'api/config/database.php';
$r = $pdo->query('SHOW TABLES');
foreach($r as $row) echo implode('', $row) . "\n";
