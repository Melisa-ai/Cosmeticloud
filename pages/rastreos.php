<?php
require_once '../config/conexion.php';
include 'includes/header.php';

// 1. Validar login
if (!isset($_SESSION['usuario']['id'])) {
    header('Location: login.php?error=Debes+iniciar+sesión');
    exit();
}

// 2. Validar ID del pedido recibido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Pedido no válido.");
}

$id_pedido = intval($_GET['id']);
$id_usuario = $_SESSION['usuario']['id'];

// 3. Consultar el pedido
$stmt = $pdo->prepare("
    SELECT 
        id_pedido,
        fecha,
        numero_rastreo,
        estado
    FROM Pedidos
    WHERE id_pedido = ? AND fk_usuario = ?
");
$stmt->execute([$id_pedido, $id_usuario]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

// 4. Evitar accesos no autorizados
if (!$pedido) {
    die("No tienes permiso para ver este pedido.");
}

// Estados simulados del tracking
$estados = [
    "Procesando",
    "Empaquetado",
    "En camino",
    "En reparto",
    "Entregado"
];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Rastreo del Pedido</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

    <style>
        .timeline {
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 0;
            width: 100%;
            height: 4px;
            background: #ddd;
            z-index: 0;
        }

        .step {
            text-align: center;
            width: 20%;
            position: relative;
            z-index: 1;
        }

        .step::before {
            content: '';
            width: 26px;
            height: 26px;
            background: #ccc;
            border-radius: 50%;
            display: block;
            margin: 0 auto 10px;
        }

        .completed::before {
            background: #28a745;
        }

        .step span {
            font-size: 14px;
            font-weight: 500;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow p-4">

            <h3 class="mb-3">
                <i class="bi bi-truck"></i> Rastreo de tu Pedido
            </h3>

            <p><strong>ID del Pedido:</strong> <?= $pedido['id_pedido'] ?></p>
            <p><strong>Fecha:</strong> <?= date("d/m/Y", strtotime($pedido['fecha'])) ?></p>
            <p><strong>Código de rastreo:</strong> <?= $pedido['numero_rastreo'] ?></p>

            <p><strong>Estado actual:</strong>
                <span class="badge bg-primary"><?= $pedido['estado'] ?></span>
            </p>

            <hr>

            <!-- TIMELINE -->
            <div class="timeline">
                <?php
                $indexActual = array_search($pedido['estado'], $estados);
                foreach ($estados as $index => $estado):
                    ?>
                    <div class="step <?= $index <= $indexActual ? 'completed' : '' ?>">
                        <span><?= $estado ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <a href="mis_pedidos.php" class="btn btn-secondary">Volver a mis pedidos</a>
            </div>

        </div>
    </div>

</body>

</html>