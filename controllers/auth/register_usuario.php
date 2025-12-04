<?php
session_start();
require_once '../../config/conexion.php';

global $pdo;

if (!isset($_POST['InputNombre']) || !isset($_POST['InputApellidoP']) || !isset($_POST['InputApellidoM']) || !isset($_POST['InputTelefono']) || !isset($_POST['InputEmail']) || !isset($_POST['InputPassword'])) {
    $_SESSION['errorMsg'] = 'Faltan datos';
    // Redirigimos al form **sin ?error** → URL limpia
    header('Location: ../../registrate.php');
    exit();



}

$nombre = $_POST['InputNombre'];
$apellidoP = $_POST['InputApellidoP'];
$apellidoM = $_POST['InputApellidoM'];
$telefono = $_POST['InputTelefono'];
$email = $_POST['InputEmail'];
$password = $_POST['InputPassword'];


// Hasheamos la contraseña
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Consulta con marcadores ?

    $stmt = $pdo->prepare("INSERT INTO usuarios 
            (nombres, apPaterno, apMaterno, correo, password, rol,  telefono, activo) 
            VALUES ( ?, ?, ?, ?, ?, ? ,? , ?)");

    // Ejecutamos pasando los valores en orden
    $stmt->execute([$nombre, $apellidoP, $apellidoM, $email, $hashedPassword, 'cliente', $telefono, 1]);
    // Obtener el ID del usuario insertado
    $idUsuarioRegistrado = $pdo->lastInsertId();


    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id' => $idUsuarioRegistrado,
        'nombre' => $nombre,
        'rol' => 'cliente',
        'correo' => $email
    ];

    // Redirigimos con éxito
    header("Location: ../../index.php?success=Usuario registrado");
    exit();

} catch (PDOException $e) {
    echo "Error al registrar usuario: " . $e->getMessage();
    header('Location: ../../registrate.php?error=Error' . $e->getMessage());
    exit();
}




