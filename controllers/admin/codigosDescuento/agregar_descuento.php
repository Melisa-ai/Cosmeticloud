<?php
session_start();
require_once '../../../config/conexion.php';


global $pdo;

// 1. Verifica que se reciban los datos del formulario
$campos = ['InputDescuentoProducto', 'ProductoDescuento', 'DescuentofechaInicio', 
            'DescuentofechaExpiracion', 'MontoDescuento', 'UsoMaximoDescuento'];
foreach ($campos as $campo) {
    if (empty($_POST[$campo])) {
        header('Location: ../../../admin/productos.php?error=Faltan+datos&tab=descuentos');
        exit();
    }
}

$descuento = trim($_POST['InputDescuentoProducto']);
$producto = $_POST['ProductoDescuento'];
$fechaInicio = $_POST['DescuentofechaInicio'];
$fechaExpiracion = $_POST['DescuentofechaExpiracion'];
$montoDescuento = (float)$_POST['MontoDescuento'];
$usoMaximo = (int)$_POST['UsoMaximoDescuento'];
$activo = isset($_POST['DescuentoActivo']) ? 1 : 0;





try {
    $stmt = $pdo->prepare("
        INSERT INTO codigosdescuento (
        codigo, 
        fecha_inicio, 
        fecha_expiracion, 
        uso_maximo,
        fk_producto, 
        estado, 
        descuento
        ) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $descuento,
        $fechaInicio,
        $fechaExpiracion,
        $usoMaximo,
        $producto,
        $activo,
        $montoDescuento,
    ]);
    header('Location: ../../../admin/productos.php?ok=Descuento+agregado+correctamente&tab=descuentos');
    exit();

} catch (PDOException $e) {
    error_log('Error al agregar descuento: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Error+al+guardar+el+descuento&tab=descuentos');
    exit();
}

