<?php
session_start();
require_once '../../../config/conexion.php'; 
global $pdo;


// 1. VALIDAR DATOS DEL FORMULARIO
// ============================================
$camposRequeridos = [
    'EditIdImagen', 'EditImagenIdProducto', 'EditImagenUrl', 'EditImagenOrden'
];

foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../admin/productos.php?error=Faltan+datos+obligatorios&tab=imagenes');
        exit();
    }
}


$id_imagen = (int) $_POST['EditIdImagen'];
$id_producto = (int) $_POST['EditImagenIdProducto'];
$url = trim($_POST['EditImagenUrl']);
$orden = (int) $_POST['EditImagenOrden'];
$principal = isset($_POST['EditImagenPrincipal']) ? 1 : 0; // Checkbox


// 3. ACTUALIZAR IMAGEN
// ============================================
try {
    
    if ($principal === 1) {
        $stmt = $pdo->prepare("UPDATE imagenesproducto SET es_principal = 0 WHERE fk_producto = ?");
        $stmt->execute([$id_producto]);
    }


    $stmt = $pdo->prepare("
        UPDATE imagenesproducto 
        SET 
            fk_producto = ?, 
            url_imagen = ?, 
            es_principal = ?, 
            orden = ?
        WHERE id_imagen = ?
    ");


    $stmt->execute([
        $id_producto,
        $url,
        $principal,
        $orden,
        $id_imagen
    ]);

    // ============================================
    // 4. REDIRECCIONAR CON MENSAJE DE ÉXITO
    // ============================================
    header('Location: ../../../admin/productos.php?ok=Imágenes+editadas+correctamente&tab=imagenes');
    exit();

} catch (PDOException $e) {
    error_log('Error al editar imágenes: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Error+al+editar+las+imágenes&tab=imagenes');
    exit();
}
?>
