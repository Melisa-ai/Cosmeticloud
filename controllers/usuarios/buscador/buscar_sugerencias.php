<?php
require '../../../config/conexion.php';

$term = $_GET['q'] ?? '';

if (strlen($term) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT nombre 
    FROM Productos 
    WHERE nombre LIKE :term OR marca LIKE :term 
    LIMIT 10
");
$stmt->execute([':term' => "%$term%"]);

echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
