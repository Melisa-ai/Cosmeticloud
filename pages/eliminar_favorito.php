<?php
session_start();
header('Content-Type: application/json');
include '../config/conexion.php';

// Verificar sesión
if (!isset($_SESSION['usuario']['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Debes iniciar sesión'
    ]);
    exit;
}

$id_usuario = $_SESSION['usuario']['id'];

// Obtener datos del fetch
$data = json_decode(file_get_contents('php://input'), true);
$id_producto = $data['id_producto'] ?? 0;

// Validar ID
if ($id_producto <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID inválido'
    ]);
    exit;
}

try {
    // Verificar que este favorito exista
    $stmt = $pdo->prepare("
        SELECT id_favorito 
        FROM Favoritos 
        WHERE fk_usuario = ? AND fk_producto = ?
    ");
    $stmt->execute([$id_usuario, $id_producto]);

    $favorito = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$favorito) {
        echo json_encode([
            'success' => false,
            'message' => 'Este producto no está en tus favoritos'
        ]);
        exit;
    }

    // Eliminar favorito
    $stmt = $pdo->prepare("DELETE FROM Favoritos WHERE id_favorito = ?");
    $stmt->execute([$favorito['id_favorito']]);

    echo json_encode([
        'success' => true,
        'message' => 'Producto eliminado de favoritos'
    ]);
    exit;

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al eliminar: ' . $e->getMessage()
    ]);
    exit;
}
