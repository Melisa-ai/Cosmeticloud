<?php
require_once '../../../config/conexion.php';
session_start();

if (!isset($_SESSION['usuario']['id'])) {
    echo json_encode(["error" => "No autorizado"]);
    exit;
}

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "ID inválido"]);
    exit;
}

$id_pedido = intval($_GET['id']);
$id_usuario = $_SESSION['usuario']['id'];

$stmt = $pdo->prepare("
    SELECT estado 
    FROM Pedidos
    WHERE id_pedido = ? AND fk_usuario = ?
");

$stmt->execute([$id_pedido, $id_usuario]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    echo json_encode(["error" => "Sin permisos"]);
    exit;
}

echo json_encode([
    "estado" => $pedido['estado']
]);
