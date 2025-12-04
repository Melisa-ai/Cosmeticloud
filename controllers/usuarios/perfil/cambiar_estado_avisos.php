<?php
session_start();
require_once "../../../config/conexion.php";

global $pdo;

// Verifica que se reciba el id del usuario
if (!isset($_POST['id_usuario'])) {
    header('Location: ../../../pages/mi-perfil.php?error=Falta+usuario');
    exit();
}

$id_usuario = trim($_POST['id_usuario']);

// Determina el valor de avisos: 1 si marcado, 0 si no
$avisos = isset($_POST['avisos']) ? 1 : 0;

try {
    // Actualiza el campo avisos del usuario
    $stmt = $pdo->prepare("UPDATE usuarios SET avisos = ? WHERE id_usuario = ?");
    $stmt->execute([$avisos, $id_usuario]);
    header('Location: ../../../pages/mi-perfil.php?ok=Avisos+actualizados');
    exit();

} catch (Exception $e) {
    error_log('Error al actualizar avisos: ' . $e->getMessage());
    header('Location: ../../../pages/mi-perfil.php?error=Ocurrio+algo+al+actualizar+avisos');
    exit();
}
