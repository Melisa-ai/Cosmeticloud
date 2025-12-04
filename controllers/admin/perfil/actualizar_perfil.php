<?php
session_start();
require_once '../../../config/conexion.php';

global $pdo;

// 1. Verifica que se reciban los datos del formulario
$camposRequeridos = ['id_usuario', 'nombreAdmin', 'AdminPaterno', 'AdminMaterno', 'correoAdmin'];
foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../admin/mi-cuenta.php?error=Faltan+datos+obligatorios');
        exit();
    }
}

$id_usuario = trim($_POST['id_usuario']);
$nombreAdmin = $_POST['nombreAdmin'];
$apPaterno = $_POST['AdminPaterno'];
$apMaterno = $_POST['AdminMaterno'];
$correo = $_POST['correoAdmin'];
$telefono = $_POST['telefonoAdmin'];

try {
    // 2. Buscar el usuario por correo
    $stmt = $pdo->prepare("UPDATE usuarios SET 
    nombres = ?, 
    apPaterno = ?,
    apMaterno = ?,
    correo = ?,
    telefono = ?   
    WHERE id_usuario = ?

    ");
    $stmt->execute([$nombreAdmin, $apPaterno, $apMaterno, $correo, $telefono, $id_usuario]);
    header('Location: ../../../admin/mi-cuenta.php?ok=Datos+editados+correctamente');
    exit();

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Ocurrio+algo+al+editar');
    exit();
}
