
<?php
session_start();
require_once '../../../config/conexion.php';
global $pdo;

// Validar campos principales
if (empty($_POST['nuevaImagenIdProducto']) || empty($_POST['imagenes'])) {
    header('Location: ../../../admin/productos.php?error=Faltan+datos&tab=imagenes');
    exit();
}

$idProducto = $_POST['nuevaImagenIdProducto'];
$imagenes = $_POST['imagenes']; // Array de imágenes

try {
    $stmt = $pdo->prepare("INSERT INTO imagenesproducto (fk_producto, url_imagen, es_principal, orden) VALUES (?, ?, ?, ?)");

    foreach ($imagenes as $img) {
        $url = $img['url'] ?? '';
        $orden = $img['orden'] ?? 1;
        $principal = isset($img['principal']) ? 1 : 0;

        if (!empty($url)) {
            $stmt->execute([$idProducto, $url, $principal, $orden]);
        }
    }
    header('Location: ../../../admin/productos.php?ok=Imágenes+agregadas+correctamente&tab=imagenes');
    exit();
} catch (PDOException $e) {
    error_log('Error al insertar imágenes: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Error+al+guardar+las+imágenes&tab=imagenes');
    exit();
}
