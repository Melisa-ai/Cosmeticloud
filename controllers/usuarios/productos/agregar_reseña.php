<?php
session_start();
require_once "../../../config/conexion.php";

global $pdo;
$id_producto = $_POST['id_producto'];
// Verifica que se reciban los datos del formulario de direccion
$camposRequeridos = [
    'resena',
    'id_usuario',
    'calificacion',
    'id_producto'

];
foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../pages/producto_detalle.php?error=Faltan+datos+obligatorios&id=' . $id_producto);
        exit();

    }
}

$id_usuario = trim($_POST['id_usuario']);
$reseña = $_POST['resena'];

$calificacion = $_POST['calificacion'];


try {
    // Buscar el usuario por correo
    $stmt = $pdo->prepare("INSERT INTO reseñas
    ( fk_producto,fk_usuario,  reseña, calificacion)
    VALUES(?, ?, ?, ?)");
    // Ejecutamos pasando los valores en orden
    $stmt->execute([$id_producto, $id_usuario, $reseña, $calificacion]);
    header('Location: ../../../pages/producto_detalle.php?ok=reseña+añadida+correctamente&id=' . $id_producto);
    exit();

} catch (Exception $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../pages/producto_detalle.php?error=Ocurrio+algo+al+añadir+la+reseña&id=' . $id_producto);
    exit();
}