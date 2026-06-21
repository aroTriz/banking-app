<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();

$stmt = $pdo->query("SELECT * FROM categories ORDER BY type, name");
echo json_encode($stmt->fetchAll());
