 <?php
session_start();
require_once '../../../config/conexion.php'; 

global $pdo;

// 1. Verifica que se reciban los datos del formulario
if (empty($_POST['delete_id_categoria']) ) {
  header('Location: ../../../admin/productos.php?error=Faltan+datos&tab=categorias');
    exit();
}

$delteid_categoria = trim($_POST['delete_id_categoria']);


try {
   

        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?");
        $stmt->execute([$delteid_categoria]);

        header("Location: ../../../admin/productos.php?ok=Categoría+eliminada+correctamente&tab=categorias");
        exit;
    

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Ocurrio+algo+al+editar&tab=categorias');
    exit();
}
