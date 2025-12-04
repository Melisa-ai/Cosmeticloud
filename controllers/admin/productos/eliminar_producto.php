 <?php
session_start();
require_once '../../../config/conexion.php'; 

global $pdo;

// 1. Verifica que se reciban los datos del formulario
if (empty($_POST['id_producto'])  ) {
    header('Location: ../../../admin/productos.php?error=Faltan+datos&tab=productos');
    exit();
}

$id_producto = $_POST['id_producto'];


try {
    //eliminar producto por id
    $stmt = $pdo->prepare("DELETE from productos WHERE id_producto = ?");
    $stmt->execute([$id_producto]);
    header('Location: ../../../admin/productos.php?ok=Producto+eliminado+correctamente&tab=productos');
    exit();

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Ocurrio+algo+al+eliminar&tab=productos');
    exit();
}
