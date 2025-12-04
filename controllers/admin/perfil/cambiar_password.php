<?php
session_start();
require_once '../../../config/conexion.php';

global $pdo;

// 1. Verifica que se reciban los datos del formulario
$camposRequeridos = ['id_usuario', 'NuevaPassword', 'ConfirmarPassword'];
foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../admin/perfil.php?error=Faltan+datos+obligatorios');
        exit();
    }
}

$id_usuario = trim($_POST['id_usuario']);
$nuevaPassword = $_POST['NuevaPassword'];


// Hasheamos la contraseña
$hashedPassword = password_hash($nuevaPassword, PASSWORD_DEFAULT);


try {

    $stmt = $pdo->prepare("UPDATE usuarios SET 
        password = ?   
        WHERE id_usuario = ?
        ");
    $stmt->execute([$hashedPassword, $id_usuario]);
    header('Location: ../../../admin/mi-cuenta.php?ok=contraseña+actualizada+correctamente');
    exit();

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../admin/productos.php?error=Ocurrio+algo+al+cambiar+la+contraseña');
    exit();
}
