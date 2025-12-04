<?php
session_start();
require_once '../../config/conexion.php';
global $pdo;

// 1. Validar campos
if (empty($_POST['InputEmail']) || empty($_POST['InputPassword'])) {
    $_SESSION['errorMsg'] = 'Faltan datos, llena todos los campos.';
    header('Location: ../../login.php');
    exit();
}

$email = trim($_POST['InputEmail']);
$password = $_POST['InputPassword'];

try {
    // 2. Buscar usuario
    $stmt = $pdo->prepare("
        SELECT id_usuario, nombres, apPaterno, apMaterno, correo, password, rol, telefono, activo 
        FROM usuarios 
        WHERE correo = ?
    ");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $_SESSION['errorMsg'] = 'El correo no está registrado.';
        header('Location: ../../pages/login.php');
        exit();
    }

    if ($usuario['activo'] != 1) {
        $_SESSION['errorMsg'] = 'El usuario no está activo.';
        header('Location: ../../pages/loging.php');
        exit();
    }

    if (!password_verify($password, $usuario['password'])) {
        $_SESSION['errorMsg'] = 'La contraseña no es correcta.';
        header('Location: ../../pages/loging.php');
        exit();
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id' => $usuario['id_usuario'],
        'nombre' => $usuario['nombres'],
        'rol' => $usuario['rol'],
        'correo' => $usuario['correo']
    ];

    if ($usuario['rol'] === 'admin') {
        header('Location: ../../pages/loging.php');
    } else {
        header('Location: ../../pages/login.php');
    }
    exit();

} catch (PDOException $e) {
    error_log('Error en login: ' . $e->getMessage());
    $_SESSION['errorMsg'] = 'Error en el servidor. Intenta más tarde.';
    header('Location: ../../pages/loging.php');
    exit();
}
?>