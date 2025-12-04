 <?php
session_start();
require_once '../../../config/conexion.php'; 

global $pdo;

// 1. Verifica que se reciban los datos del formulario
if (empty($_POST['id_imagen'])  ) {
    header('Location: ../../../admin/productos.php?error=Faltan+datos+obligatorios&tab=imagenes');
    exit();
}

$id_imagen = $_POST['id_imagen'];


try {
    //eliminar producto por id
    $stmt = $pdo->prepare("DELETE from imagenesproducto WHERE id_imagen = ?");
    $stmt->execute([$id_imagen]);
    header('Location: ../../../admin/productos.php?ok=Producto+eliminado+correctamente&tab=imagenes');
    exit();

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Ocurrio+algo+al+eliminar&tab=imagenes');
    exit();
}