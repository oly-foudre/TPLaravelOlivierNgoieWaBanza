<?php
require 'config/db.php';

$stmt = $pdo->query("SELECT 1");
$result = $stmt->fetch();

var_dump($result);
?>