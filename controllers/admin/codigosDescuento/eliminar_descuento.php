<?php
session_start();
require_once '../../../config/conexion.php';
global $pdo;


// 1. VALIDAR DATOS RECIBIDOS
// ============================================
if (empty($_POST['id_codigo'])) {
    header('Location: ../../../admin/productos.php?error=Faltan+datos+obligatorios&tab=descuentos');
    exit();
}

$id_codigo = (int) $_POST['id_codigo'];


try {
    $stmt = $pdo->prepare("DELETE FROM codigosdescuento WHERE id_codigo = ?");
    $stmt->execute([$id_codigo]);

    header('Location: ../../../admin/productos.php?ok=Código+de+descuento+eliminado+correctamente&tab=descuentos');
    exit();

} catch (PDOException $e) {
    error_log('Error al eliminar código de descuento: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Error+al+eliminar+el+código+de+descuento&tab=descuentos');
    exit();
}
?>
