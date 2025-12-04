<?php
include("includes/header.php");
$id_usuario = $_SESSION["usuario"]["id"] ?? 0;

// Obtener todos los pedidos del usuario con sus detalles
$consultaPedidos = $pdo->prepare("
    SELECT
        p.id_pedido,
        p.numero_pedido,
        p.fecha,
        p.numero_rastreo,
        p.total,
        p.metodo_pago,
        p.envio,
        p.estado,
        d.nombre_completo,
        d.calle,
        d.numero_exterior,
        d.numero_interior,
        d.colonia,
        d.ciudad,
        d.estado as direccion_estado,
        d.codigo_postal,
        d.pais
    FROM Pedidos p
    INNER JOIN Direcciones d ON p.fk_direccion = d.id_direcciones
    WHERE p.fk_usuario = ?
    ORDER BY p.fecha DESC
");
$consultaPedidos->execute([$id_usuario]);
$pedidos = $consultaPedidos->fetchAll(PDO::FETCH_ASSOC);

// Mapeo de estados para mostrar
$estadosMap = [
    'pendiente' => ['texto' => 'Pendiente', 'clase' => 'warning'],
    'en preparación' => ['texto' => 'En preparación', 'clase' => 'info'],
    'enviado' => ['texto' => 'Enviado', 'clase' => 'primary'],
    'en tránsito' => ['texto' => 'En tránsito', 'clase' => 'primary'],
    'entregado' => ['texto' => 'Entregado', 'clase' => 'success']
];

// Mapeo de métodos de pago
$pagoMap = [
    'mastercard' => 'Mastercard',
    'debito' => 'Tarjeta de Débito',
    'oxxo' => 'OXXO Pay'
];

// Mapeo de métodos de envío
$envioMap = [
    'estandar' => 'Estándar',
    'express' => 'Express',
    'nacional' => 'Nacional',
    'internacional' => 'Internacional'
];
?>
<style>
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.4rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .btnRastreo {
        background-color: mediumpurple;
        color: white;
        font-weight: bold;
        width: 20rem;

    }

    .btnRastreo:hover {
        background-color: mediumorchid;
        color: white;
        font-weight: bold;
    }
</style>

<?php if (empty($pedidos)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        No tienes pedidos registrados aún.
    </div>
<?php else: ?>
    <h2 class="fw-bold mb-0 me-4 mb-3 mt-2 text-center">Mis pedidos</h2>
    <?php foreach ($pedidos as $pedido):
        // Obtener productos del pedido
        $stmtDetalles = $pdo->prepare("
            SELECT 
                dp.cantidad,
                dp.precio_unitario,
                dp.subtotal,
                dp.descuento,
                pr.nombre,
                pr.marca
            FROM DetallePedido dp
            INNER JOIN Productos pr ON dp.fk_producto = pr.id_producto
            WHERE dp.fk_pedido = ?
        ");
        $stmtDetalles->execute([$pedido['id_pedido']]);
        $detalles = $stmtDetalles->fetchAll(PDO::FETCH_ASSOC);

        $estado = $estadosMap[$pedido['estado']] ?? ['texto' => 'Desconocido', 'clase' => 'secondary'];
        ?>

        <main class="container mt-5 mb-5">

            <div class="d-flex justify-content-between">

            </div>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body bg-white rounded-3 p-4 shadow-sm">
                            <div class="row">
                                <div class="col">
                                    <span class="text-muted">Pedido #<?= htmlspecialchars($pedido['numero_pedido']) ?></span>
                                    <?php
                                    setlocale(LC_TIME, 'es_ES.UTF-8', 'es_MX.UTF-8', 'spanish');
                                    ?>

                                    <p class="text-muted mt-2">
                                        <?= strftime('%d de %B de %Y', strtotime($pedido['fecha'])) ?>
                                    </p>

                                </div>
                                <div class="col d-flex justify-content-end mt-2">
                                    <button type="button" class="btn btn-outline-<?= $estado['clase'] ?> h-50">
                                        <i class="bi bi-truck me-2"></i><?= $estado['texto'] ?>
                                    </button>
                                    <span
                                        class="fw-bold totalDeCompra ms-3 fs-5">$<?= number_format($pedido['total'], 2) ?></span>
                                </div>
                            </div>
                            <hr>

                            <!-- Productos del pedido -->
                            <?php foreach ($detalles as $detalle): ?>
                                <span class="fw-bold fs-5"><?= htmlspecialchars($detalle['nombre']) ?></span>
                                <p class="text-muted">Cantidad: <?= $detalle['cantidad'] ?> x
                                    $<?= number_format($detalle['precio_unitario'], 2) ?></p>
                                <?php if ($detalle['descuento'] > 0): ?>
                                    <p class="text-success">Descuento: -$<?= number_format($detalle['descuento'], 2) ?></p>
                                <?php endif; ?>
                                <p class="fw-bold mt-0">Subtotal:
                                    $<?= number_format($detalle['subtotal'] - $detalle['descuento'], 2) ?></p>
                            <?php endforeach; ?>

                            <hr>

                            <!-- Dirección de envío -->
                            <div class="card-body bg-light rounded-3">
                                <span>Dirección de envío:</span>
                                <p class="text-muted"><?= htmlspecialchars($pedido['nombre_completo']) ?></p>
                                <p class="text-muted mb-0">
                                    <?= htmlspecialchars($pedido['calle']) ?>
                                    <?= htmlspecialchars($pedido['numero_exterior']) ?>
                                    <?php if (!empty($pedido['numero_interior'])): ?>
                                        Int. <?= htmlspecialchars($pedido['numero_interior']) ?>
                                    <?php endif; ?>
                                    <br>
                                    <?= htmlspecialchars($pedido['colonia']) ?>,
                                    <?= htmlspecialchars($pedido['ciudad']) ?>,
                                    <?= htmlspecialchars($pedido['direccion_estado']) ?><br>
                                    <?= htmlspecialchars($pedido['codigo_postal']) ?>,
                                    <?= htmlspecialchars($pedido['pais']) ?>
                                </p>
                            </div>

                            <!-- Número de rastreo -->
                            <div class="card-body bg-primary bg-opacity-10 rounded-3 mt-3">
                                <span class="fw-medium text-primary">Número de rastreo:</span>
                                <p class="text-primary mb-0"><?= htmlspecialchars($pedido['numero_rastreo']) ?></p>
                            </div>

                            <!-- Método de pago y envío -->
                            <div class="mt-2 d-flex align-items-center gap-3">
                                <div>
                                    <span class="fw-bold text-muted">Método de pago:</span>
                                    <span
                                        class="text-muted"><?= $pagoMap[$pedido['metodo_pago']] ?? $pedido['metodo_pago'] ?></span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-dot text-dark fs-4"></i>
                                    <span class="fw-bold text-muted">Envío:</span>
                                    <span class="text-muted ms-1"><?= $envioMap[$pedido['envio']] ?? $pedido['envio'] ?></span>
                                </div>
                            </div>
                            <a href="rastreos.php?id=<?= $pedido['id_pedido'] ?>" class="btn btnRastreo btn-sm mt-3">
                                Ver rastreo
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </main>
    <?php endforeach; ?>
<?php endif; ?>

<script>
    // Agregar este script al final de mis_pedidos.php
    // Actualiza solo los estados sin recargar toda la página

    document.addEventListener('DOMContentLoaded', function () {
        // Mapeo de estados
        const estadosMap = {
            'pendiente': { texto: 'Pendiente', clase: 'warning', icono: 'clock' },
            'en preparación': { texto: 'En preparación', clase: 'info', icono: 'box-seam' },
            'enviado': { texto: 'Enviado', clase: 'primary', icono: 'truck' },
            'en tránsito': { texto: 'En tránsito', clase: 'primary', icono: 'arrow-right-circle' },
            'entregado': { texto: 'Entregado', clase: 'success', icono: 'check-circle' }
        };

        // Función para actualizar estados
        function actualizarEstados() {
            const pedidosIds = Array.from(document.querySelectorAll('[data-pedido-id]'))
                .map(el => el.dataset.pedidoId);

            if (pedidosIds.length === 0) return;

            fetch('controllers/cliente/actualizar_estados.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ pedidos: pedidosIds })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        data.pedidos.forEach(pedido => {
                            const badge = document.querySelector(`[data-pedido-id="${pedido.id_pedido}"]`);
                            if (badge) {
                                const estadoInfo = estadosMap[pedido.estado] || { texto: 'Desconocido', clase: 'secondary', icono: 'question-circle' };

                                // Actualizar el badge
                                badge.className = `badge bg-${estadoInfo.clase} fs-6 me-3 pulse-badge`;
                                badge.innerHTML = `<i class="bi bi-${estadoInfo.icono} me-2"></i>${estadoInfo.texto}`;

                                // Agregar animación de actualización
                                badge.style.animation = 'none';
                                setTimeout(() => {
                                    badge.style.animation = 'pulse 2s ease-in-out infinite';
                                }, 10);
                            }
                        });

                        console.log('✅ Estados actualizados:', new Date().toLocaleTimeString());
                    }
                })
                .catch(error => console.error('Error al actualizar estados:', error));
        }

        // Actualizar cada 15 segundos si hay pedidos activos
        const hayPedidosActivos = document.querySelector('[data-estado-activo="true"]');
        if (hayPedidosActivos) {
            setInterval(actualizarEstados, 15000);
            console.log('⏱️ Actualizando estados cada 15 segundos');
        }
    });
</script>