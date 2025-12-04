 <?php
session_start();
require_once '../../../config/conexion.php'; 

global $pdo;

// 1. Verifica que se reciban los datos del formulario
if (empty($_POST['editCategoriaID']) || empty($_POST['EditNombreCategoria']) || empty($_POST['EditDescripcionCategoria']) ) {
  header('Location: ../../../admin/productos.php?error=Faltan+datos&tab=categorias');
    exit();
}

$id_categoria = trim($_POST['editCategoriaID']);
$nombre = $_POST['EditNombreCategoria'];
$descripcion = $_POST['EditDescripcionCategoria'];

try {
    // 2. Buscar el usuario por correo
    $stmt = $pdo->prepare("UPDATE categorias 
    SET nombre = ?, descripcion = ? 
    WHERE id_categoria = ?

    ");
    $stmt->execute([$nombre, $descripcion, $id_categoria]);
    header('Location: ../../../admin/productos.php?ok=Categoria+editada+correctamente&tab=categorias');
    exit();

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Ocurrio+algo+al+editar&tab=categorias');
    exit();
}
