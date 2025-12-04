<?php include('includes/header.php');

?>

<body>
    <div class="container mt-5">
        <div class="card-shadow h-100">
            <div class="tab-content">
                <div class="card-body border-top-0 tab-pane fade show active" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold mt-3">Gestión de Pedidos</h2>
                    </div>

                    <table class="table table-striped tabla-datosPedidos table-white table-hover mt-3"
                        id="table-pedidos">
                        <thead>
                            <tr>
                                <th scope="col">NÚMERO</th>
                                <th scope="col">CLIENTE</th>
                                <th scope="col">FECHA</th>
                                <th scope="col">TOTAL</th>
                                <th scope="col">ESTADO</th>
                                <th scope="col">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Consulta de pedidos a la base de datos
                            $stmt = $pdo->prepare("SELECT 
                                p.id_pedido,
                                p.numero_pedido,
                                p.fecha,
                                p.total,
                                p.estado,
                                u.nombres,
                                u.apPaterno,
                                u.apMaterno
                                FROM pedidos p
                                INNER JOIN usuarios u ON p.fk_usuario = u.id_usuario");
                            $stmt->execute();
                            $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            //Recorrido de los pedidos
                            foreach ($pedidos as $pedido) { ?>
                                <tr>
                                    <th scope="row"><?php echo htmlspecialchars($pedido['numero_pedido']); ?></th>
                                    <td><?php echo htmlspecialchars($pedido['nombres'] . ' ' . $pedido['apPaterno'] . ' ' . $pedido['apMaterno']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($pedido['fecha']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['total']); ?></td>
                                    <td>
                                        <select class="form-select selector_estado" data-id="<?= $pedido['id_pedido']; ?>">
                                            <option value="pendiente" <?= $pedido['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                            <option value="en preparación" <?= $pedido['estado'] == 'en preparación' ? 'selected' : '' ?>>En preparación</option>
                                            <option value="enviado" <?= $pedido['estado'] == 'enviado' ? 'selected' : '' ?>>
                                                Enviado</option>
                                            <option value="en tránsito" <?= $pedido['estado'] == 'en tránsito' ? 'selected' : '' ?>>En tránsito</option>
                                            <option value="entregado" <?= $pedido['estado'] == 'entregado' ? 'selected' : '' ?>>Entregado</option>
                                        </select>
                                    </td>

                                    <td>
                                        <!-- Botón que activa el modal -->
                                        <button type="button" class="btn btn-outline-danger btn-detalles"
                                            data-id="<?= $pedido['id_pedido'] ?>">
                                            </i>Ver detalles
                                        </button>
                                    </td>

                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <!--Modal ver detalles-->
                    <div class="modal fade" id="verDetalles" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5 fw-bold" id="tituloPedido">Detalles del pedido</h1>
                                </div>

                                <div class="modal-body" id="contenidoDetalles">
                                    Cargando...
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary col-12"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>


<script>
    // Paginacion de la tabla
    $(document).ready(function () {
        $('.tabla-datosPedidos').DataTable({
            language: {
                lengthMenu: 'Mostrar _MENU_elementos',
                search: 'Buscar',
                paginate: {
                    next: 'Siguiente',
                    previous: 'Atrás'
                }
            },
            info: false,
        });
    });


    document.querySelectorAll('.selector_estado').forEach(select => {
        select.addEventListener('change', function () {

            const idPedido = this.dataset.id;
            const nuevoEstado = this.value;

            fetch('../controllers/admin/pedidos/editar_estado.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `id=${idPedido}&estado=${encodeURIComponent(nuevoEstado)}`
            })
                .then(resp => resp.json())
                .then(data => {
                    if (data.status === 'ok') {
                        // console.log("Estado actualizado correctamente");
                        alert("Estado actualizado correctamente")
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(err => {
                    alert("Error de conexión");

                });

        });
    });


</script>

<!--Detalle del pedido-->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".btn-detalles").forEach(btn => {
            btn.addEventListener("click", function () {
                let idPedido = this.dataset.id;

                document.getElementById("contenidoDetalles").innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando detalles...</p>
                </div>
            `;

                // Abrir el modal
                let modal = new bootstrap.Modal(document.getElementById('verDetalles'));
                modal.show();

                fetch("../controllers/admin/pedidos/obtener_detalle.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "idPedido=" + idPedido
                })
                    .then(res => {
                        // Primero verificar el tipo de contenido
                        const contentType = res.headers.get("content-type");
                        if (!contentType || !contentType.includes("application/json")) {
                            throw new Error('La respuesta no es JSON. Verifica errores de PHP en el servidor.');
                        }

                        if (!res.ok) {
                            return res.json().then(err => {
                                throw new Error(err.error || 'Error en la solicitud');
                            });
                        }

                        return res.json();
                    })
                    .then(data => {
                        // Verificar que tenemos los datos necesarios
                        if (!data.pedido || !data.productos) {
                            throw new Error('Respuesta incompleta del servidor');
                        }

                        // Título del modal
                        document.getElementById("tituloPedido").innerText =
                            "Pedido #" + data.pedido.numero_pedido;

                        // Mapeo de estados
                        const estadosMap = {
                            'pendiente': { texto: 'Pendiente', clase: 'warning' },
                            'en preparación': { texto: 'En preparación', clase: 'info' },
                            'enviado': { texto: 'Enviado', clase: 'primary' },
                            'en tránsito': { texto: 'En tránsito', clase: 'primary' },
                            'entregado': { texto: 'Entregado', clase: 'success' }
                        };

                        // Mapeo de métodos de pago
                        const pagoMap = {
                            'mastercard': 'Mastercard',
                            'debito': 'Tarjeta de Débito',
                            'oxxo': 'OXXO Pay'
                        };

                        // Mapeo de envío
                        const envioMap = {
                            'estandar': 'Estándar',
                            'express': 'Express',
                            'nacional': 'Nacional',
                            'internacional': 'Internacional'
                        };

                        const estadoInfo = estadosMap[data.pedido.estado] || { texto: 'Desconocido', clase: 'secondary' };

                        // Construir HTML del modal
                        let html = `
                   

                    <!-- Productos -->
                    <h6 class="fw-bold mb-3"><i class="bi bi-bag-check me-2"></i>Productos</h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cant.</th>
                                    <th class="text-end">Precio</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                        // Agregar productos a la tabla
                        data.productos.forEach(p => {
                            html += `
                        <tr>
                            <td>
                                <div class="fw-bold">${p.nombre}</div>
                                <small class="text-muted">${p.marca}</small>
                            </td>
                            <td class="text-center">${p.cantidad}</td>
                            <td class="text-end">$${p.precio_unitario}</td>
                            <td class="text-end fw-bold">$${p.total_producto}</td>
                        </tr>
                    `;

                            if (parseFloat(p.descuento) > 0) {
                                html += `
                            <tr>
                                <td colspan="3" class="text-end text-success">Descuento:</td>
                                <td class="text-end text-success">-$${p.descuento}</td>
                            </tr>
                        `;
                            }
                        });

                        html += `
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total:</td>
                                    <td class="text-end fw-bold fs-5 text-primary text-danger">$${data.pedido.total}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Dirección de envío -->
                    <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2"></i>Dirección de envío</h6>
                    <div class="p-3 bg-light rounded mb-3">
                        <p class="mb-1 fw-bold">${data.pedido.nombre_completo}</p>
                        <p class="mb-1">${data.pedido.calle} ${data.pedido.numero_exterior}${data.pedido.numero_interior ? ' Int. ' + data.pedido.numero_interior : ''}</p>
                        <p class="mb-1">${data.pedido.colonia}, ${data.pedido.ciudad}</p>
                        <p class="mb-0">${data.pedido.direccion_estado}, CP ${data.pedido.codigo_postal}, ${data.pedido.pais}</p>
                    </div>

                    <!-- Número de rastreo -->
                    <h6 class="fw-bold mb-3"><i class="bi bi-box-seam me-2"></i>Información de envío</h6>
                    <div class="p-3 bg-primary bg-opacity-10 rounded mb-3">
                        <p class="mb-1">
                            <strong>Número de rastreo:</strong> 
                            <span class="text-primary fw-bold">${data.pedido.rastreo}</span>
                        </p>
                        <p class="mb-0">
                            <strong>Método de envío:</strong> ${envioMap[data.pedido.envio] || data.pedido.envio}
                        </p>
                    </div>

                    <!-- Método de pago -->
                    <div class="p-3 bg-light rounded">
                        <p class="mb-0">
                            <i class="bi bi-credit-card me-2"></i>
                            <strong>Método de pago:</strong> ${pagoMap[data.pedido.metodo_pago] || data.pedido.metodo_pago}
                        </p>
                    </div>
                `;

                        document.getElementById("contenidoDetalles").innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error completo:', error);
                        document.getElementById("contenidoDetalles").innerHTML = `
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Error al cargar los detalles:</strong><br>
                        ${error.message}<br>
                        <small class="text-muted">Revisa la consola del navegador y los errores de PHP en el servidor.</small>
                    </div>
                `;
                    });
            });
        });
    });
</script>