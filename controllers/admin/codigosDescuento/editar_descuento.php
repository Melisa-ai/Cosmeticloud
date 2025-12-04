<?php
session_start();
require_once '../../../config/conexion.php'; 
global $pdo;

// ============================================
// 1. VALIDAR DATOS DEL FORMULARIO
// ============================================
$camposRequeridos = [
    'EditIDcodigo', 
    'EditDescuentoProducto', 
    'EditProductoDescuento', 
    'EditDescuentofechaInicio', 
    'EditDescuentofechaExpiracion', 
    'EditMontoDescuento', 
    'EditUsoMaximoDescuento'
];

foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../admin/productos.php?error=Faltan+datos+obligatorios&tab=descuentos');
        exit();
    }
}

// ============================================
// 2. CAPTURAR DATOS
// ============================================
$id_codigo = (int) $_POST['EditIDcodigo'];
$codigo = trim($_POST['EditDescuentoProducto']);
$fk_producto = (int) $_POST['EditProductoDescuento'];
$fecha_inicio = $_POST['EditDescuentofechaInicio'];
$fecha_expiracion = $_POST['EditDescuentofechaExpiracion'];
$descuento = (float) $_POST['EditMontoDescuento'];
$uso_maximo = (int) $_POST['EditUsoMaximoDescuento'];
$estado = isset($_POST['DescuentoActivo']) ? 1 : 0; // checkbox activo/inactivo

// ============================================
// 3. ACTUALIZAR REGISTRO EN BD
// ============================================
try {
    $stmt = $pdo->prepare("
        UPDATE codigosdescuento 
        SET 
            codigo = ?, 
            fk_producto = ?, 
            fecha_inicio = ?, 
            fecha_expiracion = ?, 
            descuento = ?, 
            uso_maximo = ?, 
            estado = ?
        WHERE id_codigo = ?
    ");

    $stmt->execute([
        $codigo,
        $fk_producto,
        $fecha_inicio,
        $fecha_expiracion,
        $descuento,
        $uso_maximo,
        $estado,
        $id_codigo
    ]);

    // ============================================
    // 4. REDIRECCIONAR CON ÉXITO
    // ============================================
    header('Location: ../../../admin/productos.php?ok=Código+de+descuento+editado+correctamente&tab=descuentos');
    exit();

} catch (PDOException $e) {
    error_log('Error al editar el código de descuento: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Error+al+editar+el+código+de+descuento&tab=descuentos');
    exit();
}
?>
