<?php
require 'api/config/database.php';
$stmt = $pdo->query("SHOW CREATE TABLE article_views");
$res = $stmt->fetch();
file_put_contents('debug_view.out', $res['Create Table']);
