 <?php
session_start();
require_once '../../../config/conexion.php'; 

global $pdo;

// 1. VALIDAR DATOS DEL FORMULARIO
// ============================================
$camposRequeridos = [
    'editProductoID','EditNombreProducto', 'EditDescripcion', 'EditEspecificacion', 
    'EditMarcaProducto', 'EditCategoriaNuevoProducto', 'EditPrecioVentaProducto', 
    'EditPrecioCosto', 'EditDescuento', 'EditStock', 'EditStockMinimo',
    'EditTono', 'EditAcabado', 'EditTextura', 'EditfechaCaducidad', 'EditDestacado',
    'EditActivo'
   
];

foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../admin/productos.php?error=Faltan+datos+obligatorios&tab=productos');
        exit();
    }
}

$id_producto     = (int) $_POST['editProductoID'];
$nombre          = trim($_POST['EditNombreProducto']);
$descripcion     = trim($_POST['EditDescripcion']);
$especificacion  = trim($_POST['EditEspecificacion']);
$marca           = trim($_POST['EditMarcaProducto']);
$fk_categoria    = (int) $_POST['EditCategoriaNuevoProducto'];
$precio          = (float) $_POST['EditPrecioCosto'];
$precio_venta    = (float) $_POST['EditPrecioVentaProducto'];
$descuento       = (float) $_POST['EditDescuento'];
$stock           = (int) $_POST['EditStock'];
$stock_minimo    = (int) $_POST['EditStockMinimo'];
$tono            = trim($_POST['EditTono']);
$acabado         = $_POST['EditAcabado'];
$textura         = trim($_POST['EditTextura']);
$fecha_caducidad = $_POST['EditfechaCaducidad'];

$destacado       = isset($_POST['EditDestacado']) ? 1 : 0;
$activo          = isset($_POST['EditActivo']) ? 1 : 0;

// 3. ACTUALIZAR PRODUCTO
// ============================================
try {
    $stmt = $pdo->prepare("
        UPDATE productos 
        SET 
            nombre = ?, 
            descripcion = ?, 
            especificaciones = ?, 
            precio = ?,
            fecha_caducidad = ?, 
            cantidad_stock = ?,
            precio_venta = ?, 
            stock_minimo = ?, 
            fk_categoria = ?,
            destacado = ?, 
            activo = ?, 
            marca = ?, 
            descuento = ?, 
            tono = ?, 
            acabado = ?, 
            textura = ? 
             
        WHERE id_producto = ?
    ");

    $stmt->execute([
        $nombre,
        $descripcion,
        $especificacion,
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
        $textura,
        $id_producto
    ]);

    // ============================================
    // 4. REDIRECCIONAR CON MENSAJE DE ÉXITO
    // ============================================
    $mensaje = "Producto actualizado correctamente";
    header("Location: ../../../admin/productos.php?ok=" . urlencode($mensaje) . "&tab=productos");
    exit();

} catch (PDOException $e) {
    // En caso de error
    error_log("Error al editar producto: " . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=' . urlencode('Ocurrió un problema: ' . $e->getMessage()) . '&tab=productos');
    exit();
}
?>