<?php
session_start();

require_once __DIR__ . '/../config/conexion.php';


//require_once '../../config/conexion.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require('../PHPMailer/Exception.php');
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

// Validación sesión

// Recibir POST
$titulo = trim($_POST['titulo'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if (!$titulo || !$mensaje) {
    http_response_code(400);
    echo json_encode(['error' => 'Todos los campos son obligatorios']);
    exit;
}

try {
    // Obtener suscritos
    $stmt = $pdo->prepare("SELECT correo, nombres, apPaterno FROM usuarios WHERE avisos = 1");
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$usuarios) {
        echo json_encode(['error' => 'No hay usuarios suscritos']);
        exit;
    }

    // Configurar PHPMailer
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'jesusmeli71@gmail.com';
    $mail->Password = 'nqqtiwzcqklrsxrb';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->SMTPDebug = 0;
    $mail->setFrom('jesusmeli71@gmail.com', 'Glam Beauty');

    $enviados = 0;

    foreach ($usuarios as $u) {
        $mail->clearAddresses();
        $mail->addAddress($u['correo']);
        $mail->Subject = $titulo;
        $mail->Body = nl2br(htmlspecialchars($mensaje));
        $mail->isHTML(true);

        if ($mail->send()) {
            $enviados++;
        }
    }

    echo json_encode([
        'success' => true,
        'total' => count($usuarios),
        'enviados' => $enviados,
        'errores' => count($usuarios) - $enviados
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

exit;
