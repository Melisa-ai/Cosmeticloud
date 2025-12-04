<?php
session_start();
require_once '../../../config/conexion.php';

global $pdo;

// ============================================
// 1. VALIDAR DATOS DEL FORMULARIO
// ============================================
$camposRequeridos = [
    'InputNombre',
    'InputDescripcion',
    'InputEspecificacion',
    'InputMarca',
    'CategoriaNuevoProducto',
    'InputPrecio',
    'InputPrecioVenta',
    'InputDescuento',
    'InputStockMinimo',
    'InputTono',
    'SelectAcabado',
    'InputTextura',

    'activo',
    'fechaCaducidad'

];

foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../admin/productos.php?error=Faltan+datos+obligatorios&tab=productos');
        exit();
    }
}

// ============================================
// 2. GUARDAR DATOS EN VARIABLES
// ============================================
// Datos del Producto
$nombre = trim($_POST['InputNombre']);
$descripcion = trim($_POST['InputDescripcion']);
$especificaciones = trim($_POST['InputEspecificacion']);
$marca = trim($_POST['InputMarca']);
$fk_categoria = (int) $_POST['CategoriaNuevoProducto'];
$precio = (float) $_POST['InputPrecio'];
$precio_venta = (float) $_POST['InputPrecioVenta'];
$descuento = (float) $_POST['InputDescuento'];
$stock = (int) $_POST['InputStock'];
$stock_minimo = (int) $_POST['InputStockMinimo'];
$tono = trim($_POST['InputTono']);
$acabado = $_POST['SelectAcabado'];
$textura = trim($_POST['InputTextura']);
$fecha_caducidad = $_POST['fechaCaducidad'];


$destacado = isset($_POST['destacado']) ? 1 : 0;
$activo = isset($_POST['activo']) ? 1 : 0;

// Datos del Primer Lote (OBLIGATORIO)
$cantidad_inicial = (int) $_POST['InputStockMinimo'];
$costo_unitario = (float) $_POST['InputPrecioVenta'];


$fecha_caducidad_lote = $_POST['fechaCaducidad'];
$notas = trim($_POST['InputNotasLote'] ?? 'Lote inicial');

try {
    // ============================================
    // 3. INICIAR TRANSACCIÓN
    // ============================================
    $pdo->beginTransaction();

    // ============================================
    // 4. GENERAR CÓDIGO DE PRODUCTO AUTOMÁTICO
    // ============================================
    $stmtCodigo = $pdo->query("
        SELECT CONCAT('PROD-', 
            LPAD(COALESCE(MAX(CAST(SUBSTRING(codigo_producto, 6) AS UNSIGNED)), 0) + 1, 4, '0')
        ) AS nuevo_codigo
        FROM Productos
    ");
    $resultCodigo = $stmtCodigo->fetch(PDO::FETCH_ASSOC);
    $codigo_producto = $resultCodigo['nuevo_codigo'] ?? 'PROD-0001';

    // ============================================
    // 5. INSERTAR PRODUCTO (cantidad_stock = 0 inicialmente)
    // ============================================
    $stmtProducto = $pdo->prepare("
        INSERT INTO Productos (
            codigo_producto, 
            nombre, 
            descripcion, 
            especificaciones,
            precio, 
            fecha_caducidad, 
            cantidad_stock,
            precio_venta, 
            stock_minimo, 
            fk_categoria, 
            destacado, 
            activo,
            marca, 
            descuento, 
            tono, 
            acabado, 
            textura
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmtProducto->execute([
        $codigo_producto,
        $nombre,
        $descripcion,
        $especificaciones,
        $precio,
        $fecha_caducidad,
        $stock,

        $precio_venta,
        $stock_minimo,
        $fk_categoria,
        $destacado,
        $activo,
        $marca,
        $descuento,
        $tono,
        $acabado,
        $textura
    ]);

    $id_producto = $pdo->lastInsertId();

    // Confirmar la transacción
    $pdo->commit();

    // Redireccionar con mensaje de éxito
    $mensaje = "Producto creado: {$codigo_producto}  | Stock: {$cantidad_inicial} unidades";
    header("Location: ../../../admin/productos.php?ok=" . urlencode($mensaje) . "&tab=productos");
    exit();

} catch (PDOException $e) {
    // Revertir cambios si hay error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Error al crear producto: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=' . urlencode('Ocurrió un problema: ' . $e->getMessage()) . '&tab=productos');
    exit();

}
?>