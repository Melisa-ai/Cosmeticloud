<?php
session_start();
require_once '../../../config/conexion.php';
//file_put_contents('debug_estado.txt', print_r($_POST, true));
//Validar que se reciben los datos
if (!isset($_POST['id']) || !isset($_POST['estado'])) {
    echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
}

$id = intval($_POST['id']);
$estado = $_POST['estado'];

// Validar estado permitido
$estadosValidos = ['pendiente', 'en preparación', 'enviado', 'en tránsito', 'entregado'];

if (!in_array($estado, $estadosValidos)) {
    echo json_encode(['status' => 'error', 'message' => 'Estado inválido']);
    exit;
}

$stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
$success = $stmt->execute([$estado, $id]);

if ($success) {
    echo json_encode(['status' => 'ok', 'message' => 'Estado actualizado']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo actualizar']);
}
