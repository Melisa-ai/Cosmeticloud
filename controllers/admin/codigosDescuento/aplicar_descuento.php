<?php
session_start();
require_once '../../../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_POST['codigo_cupon'])) {
    echo json_encode(['success' => false, 'message' => 'Código no proporcionado']);
    exit();
}

$codigo = trim($_POST['codigo_cupon']);
$productosCarrito = isset($_POST['productos_carrito']) ?
    json_decode($_POST['productos_carrito'], true) : [];

try {
    // Verificar si el código existe y es válido
    $stmt = $pdo->prepare("
        SELECT cd.*, p.nombre as producto_nombre 
        FROM codigosdescuento cd
        LEFT JOIN productos p ON cd.fk_producto = p.id_producto
        WHERE cd.codigo = ? 
        AND cd.estado = 1 
        AND NOW() BETWEEN cd.fecha_inicio AND cd.fecha_expiracion
    ");

    $stmt->execute([$codigo]);
    $cupon = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cupon) {
        echo json_encode(['success' => false, 'message' => 'Código inválido o expirado']);
        exit();
    }

    // Verificar límite de usos
    if ($cupon['uso_maximo'] !== null && $cupon['uso_actual'] >= $cupon['uso_maximo']) {
        echo json_encode(['success' => false, 'message' => 'Cupón ha alcanzado su límite de usos']);
        exit();
    }

    // Verificar si es para producto específico
    if ($cupon['fk_producto'] !== null) {
        if (empty($productosCarrito)) {
            echo json_encode(['success' => false, 'message' => 'Este cupón requiere productos específicos en el carrito']);
            exit();
        }

        // Verificar si el producto está en el carrito


        // Verificar si el producto está en el carrito
        $enCarrito = false;
        $idProductoCupon = (int) $cupon['fk_producto'];

        foreach ($productosCarrito as $productoCarrito) {
            // CORRECCIÓN: Verificar si existe 'id' o 'id_producto'
            $idCarrito = isset($productoCarrito['id_producto']) ?
                (int) $productoCarrito['id_producto'] :
                (int) $productoCarrito['id'];

            if ($idCarrito === $idProductoCupon) {
                $enCarrito = true;
                break;
            }
        }

        if (!$enCarrito) {
            // Obtener IDs para el mensaje de error
            $idsEnCarrito = array_map(function ($item) {
                return isset($item['id_producto']) ? $item['id_producto'] : $item['id'];
            }, $productosCarrito);

            echo json_encode([
                'success' => false,
                'message' => 'Este cupón solo aplica para: ' . $cupon['producto_nombre'] . '. Agrega este producto al carrito para usar el cupón.'
            ]);
            exit();
        }
        // Cupón para producto específico
        echo json_encode([
            'success' => true,
            'message' => 'Cupón aplicado correctamente para ' . $cupon['producto_nombre'],
            'tipo' => 'producto_especifico',
            'valor' => floatval($cupon['descuento']),
            'id_producto' => $cupon['fk_producto']
        ]);
    } else {
        // Cupón general (porcentaje o monto fijo)
        // Determinar tipo basado en el valor del descuento
        $tipo = $cupon['descuento'] <= 100 ? 'porcentaje' : 'monto_fijo';

        echo json_encode([
            'success' => true,
            'message' => 'Cupón aplicado correctamente',
            'tipo' => $tipo,
            'valor' => floatval($cupon['descuento'])
        ]);
    }

    // Incrementar contador de usos (opcional - podrías hacerlo al finalizar la compra)
    // $stmt = $pdo->prepare("UPDATE CodigosDescuento SET uso_actual = uso_actual + 1 WHERE id_codigo = ?");
    // $stmt->execute([$cupon['id_codigo']]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error en el sistema: ' . $e->getMessage()]);
}
?>