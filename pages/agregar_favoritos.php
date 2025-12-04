<?php
// agregar_a_favoritos.php
session_start();
header('Content-Type: application/json');
include '../config/conexion.php';

// Verificar sesión
if (!isset($_SESSION['usuario']['id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Debes iniciar sesión']);
    exit;
}

// Obtener datos
$data = json_decode(file_get_contents('php://input'), true);
$id_producto = $data['id_producto'] ?? 0;
$id_usuario = $_SESSION['usuario']['id'];

// Validar producto
if ($id_producto <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID de producto inválido'
    ]);
    exit;
}

try {
    // Verificar que el producto existe y está activo
    $stmt = $pdo->prepare("SELECT id_producto FROM Productos WHERE id_producto = ? AND activo = 1");
    $stmt->execute([$id_producto]);

    if (!$stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'message' => 'Producto no encontrado'
        ]);
        exit;
    }

    // Verificar si ya existe en favoritos
    $stmt = $pdo->prepare("
        SELECT id_favorito 
        FROM Favoritos 
        WHERE fk_usuario = ? AND fk_producto = ?
    ");
    $stmt->execute([$id_usuario, $id_producto]);

    if ($stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'message' => 'Este producto ya está en tus favoritos'
        ]);
        exit;
    }

    // Agregar a favoritos
    $stmt = $pdo->prepare("
        INSERT INTO Favoritos (fk_usuario, fk_producto) 
        VALUES (?, ?)
    ");
    $stmt->execute([$id_usuario, $id_producto]);

    echo json_encode([
        'success' => true,
        'message' => 'Producto agregado a favoritos'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al agregar a favoritos: ' . $e->getMessage()
    ]);
}
?>