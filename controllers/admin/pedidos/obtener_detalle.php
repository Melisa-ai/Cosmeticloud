<?php
// controllers/admin/pedidos/obtener_detalle.php

// Deshabilitar la visualización de errores para evitar HTML en respuesta JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

session_start();

// Incluir base de datos
try {
    require_once '../../../config/conexion.php';
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos']);
    exit;
}

// Verificar que sea administrador (puede ser 'admin' o 'administrador')
if (
    !isset($_SESSION['usuario']) ||
    ($_SESSION['usuario']['rol'] !== 'administrador' && $_SESSION['usuario']['rol'] !== 'admin')
) {
    header('Content-Type: application/json');
    http_response_code(403);
    echo json_encode(['error' => 'Acceso denegado. Rol actual: ' . ($_SESSION['usuario']['rol'] ?? 'no definido')]);
    exit;
}

// Validar que se recibió el ID del pedido
if (!isset($_POST['idPedido']) || empty($_POST['idPedido'])) {
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['error' => 'ID de pedido no proporcionado']);
    exit;
}

$idPedido = intval($_POST['idPedido']);

try {
    // Obtener datos del pedido con dirección
    $consultaPedido = $pdo->prepare("
        SELECT 
            p.id_pedido,
            p.numero_pedido,
            p.fecha,
            p.numero_rastreo,
            p.total,
            p.metodo_pago,
            p.envio,
            p.estado,
            p.fk_usuario,
            d.nombre_completo,
            d.calle,
            d.numero_exterior,
            d.numero_interior,
            d.colonia,
            d.ciudad,
            d.estado as direccion_estado,
            d.codigo_postal,
            d.pais,
            u.nombres as nombre_usuario,
            u.apPaterno as apellido_paterno,
            u.apMaterno as apellido_materno,
            u.correo,
            u.telefono
        FROM Pedidos p
        INNER JOIN Direcciones d ON p.fk_direccion = d.id_direcciones
        INNER JOIN Usuarios u ON p.fk_usuario = u.id_usuario
        WHERE p.id_pedido = ?
    ");

    $consultaPedido->execute([$idPedido]);
    $pedido = $consultaPedido->fetch(PDO::FETCH_ASSOC);

    if (!$pedido) {
        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode(['error' => 'Pedido no encontrado']);
        exit;
    }

    // Obtener productos del pedido
    $consultaProductos = $pdo->prepare("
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

    $consultaProductos->execute([$idPedido]);
    $productos = $consultaProductos->fetchAll(PDO::FETCH_ASSOC);

    // Preparar respuesta
    $respuesta = [
        'pedido' => [
            'numero_pedido' => $pedido['numero_pedido'],
            'fecha' => $pedido['fecha'],
            'rastreo' => $pedido['numero_rastreo'] ?? 'Sin asignar',
            'total' => number_format($pedido['total'], 2),
            'metodo_pago' => $pedido['metodo_pago'],
            'envio' => $pedido['envio'],
            'estado' => $pedido['estado'],
            'nombre_completo' => $pedido['nombre_completo'],
            'calle' => $pedido['calle'],
            'numero_exterior' => $pedido['numero_exterior'],
            'numero_interior' => $pedido['numero_interior'] ?? '',
            'colonia' => $pedido['colonia'],
            'ciudad' => $pedido['ciudad'],
            'direccion_estado' => $pedido['direccion_estado'],
            'codigo_postal' => $pedido['codigo_postal'],
            'pais' => $pedido['pais'],
            'cliente' => trim($pedido['nombre_usuario'] . ' ' . $pedido['apellido_paterno'] . ' ' . $pedido['apellido_materno']),
            'correo_cliente' => $pedido['correo'],
            'telefono_cliente' => $pedido['telefono'] ?? 'No proporcionado'
        ],
        'productos' => []
    ];

    // Agregar productos con formato
    foreach ($productos as $producto) {
        $respuesta['productos'][] = [
            'nombre' => $producto['nombre'],
            'marca' => $producto['marca'] ?? 'Sin marca',
            'cantidad' => $producto['cantidad'],
            'precio_unitario' => number_format($producto['precio_unitario'], 2),
            'subtotal' => number_format($producto['subtotal'], 2),
            'descuento' => number_format($producto['descuento'], 2),
            'total_producto' => number_format($producto['subtotal'] - $producto['descuento'], 2)
        ];
    }

    // Enviar respuesta JSON
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Error en la base de datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Error inesperado: ' . $e->getMessage()]);
}
?>