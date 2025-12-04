<?php
$servername = "localhost"; // Servidor (puede ser 127.0.0.1)
$username = "root";         // Usuario de MySQL
$password = "";             // Contraseña de MySQL
$dbname = "cosmeticloud";   // Nombre de la base de datos




try {
    // Crear conexión con PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);

    // Configurar el modo de errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("❌ Error en la conexión: " . $e->getMessage());
}
?>