<?php
session_start();
require_once "../../../config/conexion.php";

global $pdo;

// Verifica que se reciban los datos del formulario de direccion
$camposRequeridos = [
    'nombre_completo',
    'id_usuario',
    'InputPais',
    'Estado',
    'Ciudad',
    'Colonia',
    'Calle',
    'CodPostal',
    'NumExterior',
    'NumInterior'
];
foreach ($camposRequeridos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        header('Location: ../../../pages/mi-perfil.php?error=Fañtan+datos+obligatorios');
        exit();
    }
}

$id_usuario = trim($_POST['id_usuario']);
$nombreCompleto = trim($_POST['nombre_completo']);
$pais = $_POST['InputPais'];
$estado = $_POST['Estado'];
$ciudad = $_POST['Ciudad'];
$colonia = $_POST['Colonia'];
$calle = $_POST['Calle'];
$codigoPostal = $_POST['CodPostal'];
$NumExterior = $_POST['NumExterior'];
$NumInterior = $_POST['NumInterior'];

try {
    // Buscar el usuario por correo
    $stmt = $pdo->prepare("INSERT INTO direcciones
    (fk_usuario,  nombre_completo, calle, numero_exterior, numero_interior, colonia, ciudad, estado,
    codigo_postal, pais)
    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    // Ejecutamos pasando los valores en orden
    $stmt->execute([$id_usuario, $nombreCompleto, $calle, $NumExterior, $NumInterior, $colonia, $ciudad, $estado, $codigoPostal, $pais]);
    header('Location: ../../../pages/mi-perfil.php?ok=Direccion+añadida+correctamente');
    exit();

} catch (Exception $e) {
    error_log('Error: ' . $e->getMessage());
    header('Location: ../../../pages/mi-perfil.php?error=Ocurrio+algo+al+añadir+direccion');
    exit();
}