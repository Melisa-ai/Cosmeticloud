<?php
session_start();
require_once "../../../config/conexion.php";
header('Content-Type: application/json');

global $pdo;

try {
    // Verificar que el usuario esté autenticado
    if (!isset($_SESSION['usuario']['id'])) {
        echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para realizar un pedido']);
        exit();
    }

    $id_usuario = $_SESSION['usuario']['id'];

    // Recibir datos del pedido
    $data = json_decode(file_get_contents('php://input'), true);

    // Validar campos requeridos
    $camposRequeridos = ['carrito', 'metodo_pago', 'metodo_envio', 'total', 'subtotal'];
    foreach ($camposRequeridos as $campo) {
        if (!isset($data[$campo])) {
            echo json_encode(['success' => false, 'message' => "Falta el campo: $campo"]);
            exit();
        }
    }

    $carrito = $data['carrito'];
    $metodo_pago = $data['metodo_pago'];
    $metodo_envio = $data['metodo_envio'];
    $total = floatval($data['total']);
    $subtotal = floatval($data['subtotal']);
    $descuentos = $data['descuentos'] ?? [];

    // Validar que el carrito no esté vacío
    if (empty($carrito)) {
        echo json_encode(['success' => false, 'message' => 'El carrito está vacío']);
        exit();
    }

    // Obtener la dirección del usuario
    $stmtDireccion = $pdo->prepare("SELECT id_direcciones FROM direcciones WHERE fk_usuario = ? LIMIT 1");
    $stmtDireccion->execute([$id_usuario]);
    $direccion = $stmtDireccion->fetch(PDO::FETCH_ASSOC);

    if (!$direccion) {
        echo json_encode(['success' => false, 'message' => 'No tienes una dirección registrada']);
        exit();
    }

    $id_direccion = $direccion['id_direcciones'];

    // Mapear métodos de pago
    $metodosPago = [
        '1' => 'mastercard',
        '2' => 'debito',
        '3' => 'oxxo'
    ];
    $metodo_pago_str = $metodosPago[$metodo_pago] ?? 'oxxo';

    // Mapear métodos de envío
    $metodosEnvio = [
        '80' => 'estandar',
        '150' => 'express',
        '100' => 'nacional',
        '300' => 'internacional'
    ];
    $metodo_envio_str = $metodosEnvio[$metodo_envio] ?? 'estandar';

    // Generar número de pedido único
    $numero_pedido = 'PED-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    // Generar número de rastreo
    $numero_rastreo = 'TRACK-' . strtoupper(uniqid());

    // Iniciar transacción
    $pdo->beginTransaction();

    // 1. INSERTAR EL PEDIDO
    $stmtPedido = $pdo->prepare("
        INSERT INTO Pedidos (
            numero_pedido, 
            fecha, 
            fk_direccion, 
            fk_usuario, 
            numero_rastreo, 
            total, 
            metodo_pago, 
            envio, 
            estado
        ) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, 'en tránsito')
    ");

    $stmtPedido->execute([
        $numero_pedido,
        $id_direccion,
        $id_usuario,
        $numero_rastreo,
        $total,
        $metodo_pago_str,
        $metodo_envio_str
    ]);

    $id_pedido = $pdo->lastInsertId();

    // 2. INSERTAR DETALLES DEL PEDIDO Y DESCONTAR STOCK
    $stmtDetalle = $pdo->prepare("
        INSERT INTO DetallePedido (
            fk_pedido, 
            fk_producto, 
            cantidad, 
            precio_unitario, 
            subtotal,
            descuento,
            fk_codigo_descuento
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmtStock = $pdo->prepare("
        UPDATE Productos 
        SET cantidad_stock = cantidad_stock - ? 
        WHERE id_producto = ? AND cantidad_stock >= ?
    ");

    $stmtVerificarStock = $pdo->prepare("
        SELECT cantidad_stock, nombre 
        FROM Productos 
        WHERE id_producto = ?
    ");

    foreach ($carrito as $item) {
        $id_producto = intval($item['id']);
        $cantidad = intval($item['cantidad']);
        $precio_unitario = floatval($item['precio']);
        $subtotal_item = $precio_unitario * $cantidad;

        // Calcular descuento aplicado a este producto
        $descuento_item = 0;
        $id_codigo_descuento = null;

        foreach ($descuentos as $desc) {
            if ($desc['tipo'] === 'producto_especifico' && intval($desc['id_producto']) === $id_producto) {
                $descuento_item = $subtotal_item * ($desc['valor'] / 100);

                // Obtener ID del código de descuento
                $stmtCodigo = $pdo->prepare("SELECT id_codigo FROM CodigosDescuento WHERE codigo = ?");
                $stmtCodigo->execute([$desc['codigo']]);
                $codigo = $stmtCodigo->fetch(PDO::FETCH_ASSOC);
                if ($codigo) {
                    $id_codigo_descuento = $codigo['id_codigo'];
                }
                break;
            }
        }

        // Verificar stock disponible
        $stmtVerificarStock->execute([$id_producto]);
        $producto = $stmtVerificarStock->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            throw new Exception("Producto con ID $id_producto no encontrado");
        }

        if ($producto['cantidad_stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para: " . $producto['nombre'] . ". Disponible: " . $producto['cantidad_stock']);
        }

        // Insertar detalle del pedido
        $stmtDetalle->execute([
            $id_pedido,
            $id_producto,
            $cantidad,
            $precio_unitario,
            $subtotal_item,
            $descuento_item,
            $id_codigo_descuento
        ]);

        // Descontar stock
        $stmtStock->execute([$cantidad, $id_producto, $cantidad]);

        if ($stmtStock->rowCount() === 0) {
            throw new Exception("No se pudo actualizar el stock del producto: " . $producto['nombre']);
        }
    }

    // 3. ACTUALIZAR USO DE CÓDIGOS DE DESCUENTO
    if (!empty($descuentos)) {
        $stmtActualizarCupon = $pdo->prepare("
            UPDATE CodigosDescuento 
            SET uso_actual = uso_actual + 1 
            WHERE codigo = ?
        ");

        foreach ($descuentos as $desc) {
            $stmtActualizarCupon->execute([$desc['codigo']]);
        }
    }

    // Confirmar transacción
    $pdo->commit();

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'message' => 'Pedido realizado con éxito',
        'numero_pedido' => $numero_pedido,
        'numero_rastreo' => $numero_rastreo,
        'id_pedido' => $id_pedido
    ]);

} catch (Exception $e) {
    // Revertir transacción en caso de error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode([
        'success' => false,
        'message' => 'Error al procesar el pedido: ' . $e->getMessage()
    ]);
}
?>