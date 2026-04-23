<?php
require __DIR__ . '/vendor/autoload.php';
$pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
$stmt = $pdo->query('SELECT id, username, email, password FROM users LIMIT 5');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);
