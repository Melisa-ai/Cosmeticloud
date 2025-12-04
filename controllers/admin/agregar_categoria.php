 <?php
session_start();
require_once '../../config/conexion.php'; 

global $pdo;

// 1. Verifica que se reciban los datos del formulario
if (empty($_POST['InputNombreCategoria']) || empty($_POST['InputDescripcionCategoria'])) {
  header('Location: ../../admin/productos.php?ok=Todo+salio+bien&tab=usuarios');
    exit();
}

$nombre = trim($_POST['InputNombreCategoria']);
$descripcion = $_POST['InputDescripcionCategoria'];

try {
    // 2. Buscar el usuario por correo
    $stmt = $pdo->prepare("
        INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)
    ");
    $stmt->execute([$nombre, $descripcion]);
    $_SESSION['okMsg'] = 'Producto agregado correctamente';
    header('Location: ../../admin/productos.php');
    exit();

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    $_SESSION['errorMsg'] = 'Error en el servidor. Intenta más tarde.';
    header('Location: ../../admin/productos.php');
    exit();
}
