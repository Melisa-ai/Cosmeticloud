<?php include('includes/header.php'); ?>

<style>
    /* Pasos */
    .step-number {
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .step-number.active {
        background: #dc3545;
        color: white;
    }

    .step-number.inactive {
        background: #e9ecef;
        color: #6c757d;
    }

    .step-label.active {
        color: #dc3545;
    }

    .step-label.inactive {
        color: #6c757d;
    }

    /* Línea entre pasos superior */
    .list-group-item {
        border-top-width: 1px !important;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: #e9ecef;
    }

    @media (max-width: 576px) {
        .step-label {
            display: none;
        }
    }

    #paso2,
    #paso3 {
        display: none;
    }
</style>

<!-- Enlace superior -->
<div class="row mt-4 mb-2 ms-5">
    <a class="icon-link icon-link-hover text-decoration-none text-dark d-flex align-items-center gap-1"
        href="carrito.php">
        <i class="bi bi-arrow-left"></i>
        Volver al carrito
    </a>
</div>

<!-- Contenido principal -->
<div class="container-fluid px-5 mt-3 mb-5">
    <div class="row g-5">
        <div class="col-md-8">
            <div class="row">
                <!-- Pasos -->
                <div class="pagoPasos d-flex justify-content-between align-items-center p-2 ms-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="step-number active d-flex justify-content-center align-items-center fw-bold">1</div>
                        <div class="step-label active fw-semibold">Dirección</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="step-number inactive d-flex justify-content-center align-items-center fw-bold">2
                        </div>
                        <div class="step-label inactive fw-semibold">Envío</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="step-number inactive d-flex justify-content-center align-items-center fw-bold">3
                        </div>
                        <div class="step-label inactive fw-semibold">Pago</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="step-number inactive d-flex justify-content-center align-items-center fw-bold">4
                        </div>
                        <div class="step-label inactive fw-semibold">Revisar</div>
                    </div>
                </div>
            </div>
            <!--Paso1_Direccion-->
            <div class="card mt-3">
                <?php
                include '../config/conexion.php';
                $id_usuario = $_SESSION['usuario']['id'] ?? 0;
                $montoEnvio = 80;
                $envio = "";

                // Consultar dirección del usuario
                $stmt = $pdo->prepare("SELECT nombre_completo, calle, numero_exterior, numero_interior, colonia,
                              ciudad, estado, codigo_postal, pais
                       FROM direcciones
                       WHERE fk_usuario = ? 
                       LIMIT 1");
                $stmt->execute([$id_usuario]);
                $direccion = $stmt->fetch(PDO::FETCH_ASSOC);

                ?>
                <div class="card-body bg-white rounded-3 p-4 shadow-sm" id="paso1">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="d-flex align-items-center gap-2 fw-bold fs-4">
                            <i class="bi bi-geo-alt text-danger fs-3"></i>
                            Dirección de Envío
                        </h2>
                        <!--<button class="btn btn-link text-danger fw-semibold text-decoration-none">
                            + Agregar nueva
                        </button>-->
                    </div>
                    <div class="border border-danger rounded-4 p-4 position-relative mb-4">
                        <?php if ($direccion): ?>
                            <span class="badge bg-success-subtle text-success position-absolute top-0 end-0 m-3">
                                Predeterminada
                            </span>

                            <h5 class="fw-bold mb-2"><?= htmlspecialchars($direccion['nombre_completo']) ?></h5>

                            <p class="text-muted mb-0">
                                <?= htmlspecialchars($direccion['calle']) ?>
                                <?= htmlspecialchars($direccion['numero_exterior']) ?>
                                <?php if (!empty($direccion['numero_interior'])): ?>
                                    Int. <?= htmlspecialchars($direccion['numero_interior']) ?>
                                <?php endif; ?>
                                <br>

                                <?= htmlspecialchars($direccion['colonia']) ?>,
                                <?= htmlspecialchars($direccion['ciudad']) ?>,
                                <?= htmlspecialchars($direccion['estado']) ?><br>

                                <?= htmlspecialchars($direccion['codigo_postal']) ?>,
                                <?= htmlspecialchars($direccion['pais']) ?>
                            </p>

                        <?php else: ?>
                            <p class="text-muted">No tienes una dirección registrada.</p>
                        <?php endif; ?>
                    </div>

                    <!--<div class="border border-danger rounded-4 p-4 position-relative mb-4">
                        <span class="badge bg-success-subtle text-success position-absolute top-0 end-0 m-3">
                            Predeterminada
                        </span>
                        <h5 class="fw-bold mb-2">María García López</h5>
                        <p class="text-muted mb-0">
                            Reforma 123 A<br>
                            Centro, Ciudad de México, CDMX<br>
                            06000, México
                        </p>
                    </div>-->
                    <button class="btn btn-danger w-100 py-3 fw-semibold mt-3" id="continuar1">
                        Continuar
                    </button>
                </div>
                <!--Paso2_Metodo de envio-->
                <div class="card-body bg-white rounded-3 p-4 shadow-sm" id="paso2">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="d-flex align-items-center gap-2 fw-bold fs-4">
                            <i class="bi bi-truck text-danger fs-3"></i>
                            Método de Envío
                        </h2>
                    </div>
                    <?php
                    // Inicializar variables
                    
                    // Aquí ya tienes las variables guardadas
                    // $montoEnvio y $envio contienen los valores según la selección
                    // Puedes usarlas para calcular totales, guardar en BD, etc.
                    
                    ?>

                    <div class="list-group">
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_envio" value="80">
                                </div>
                                <div class="col">
                                    <h5 class="fw-bold mb-2">Envío Estándar</h5>
                                    <p class="text-muted mb-0">5-7 días</p>
                                </div>
                                <div class="col">
                                    <span class="d-flex justify-content-end fw-bold mb-2">80</span>
                                </div>
                            </div>
                        </label>
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_envio" value="150" ;>
                                </div>
                                <div class="col">
                                    <h5 class="fw-bold mb-2">Envío Express</h5>
                                    <p class="text-muted mb-0">2-3 días</p>
                                </div>
                                <div class="col">
                                    <span class="d-flex justify-content-end fw-bold mb-2">$150</span>
                                </div>
                            </div>
                        </label>
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_envio" value="100">
                                </div>
                                <div class="col">
                                    <h5 class="fw-bold mb-2">Envío Nacional</h5>
                                    <p class="text-muted mb-0">3-5 días</p>
                                </div>
                                <div class="col">
                                    <span class="d-flex justify-content-end fw-bold mb-2">$100</span>
                                </div>
                            </div>
                        </label>
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_envio" value="300">
                                </div>
                                <div class="col">
                                    <h5 class="fw-bold mb-2">Envío Internacional</h5>
                                    <p class="text-muted mb-0">10-15 días</p>
                                </div>
                                <div class="col">
                                    <span class="d-flex justify-content-end fw-bold mb-2">$300</span>
                                </div>
                            </div>
                        </label>
                    </div>
                    <div class="d-flex gap-3 mt-3">
                        <button class="btn btn-secondary opacity-50 py-3 fw-semibold flex-fill" id="atras2">
                            Atrás
                        </button>
                        <button class="btn btn-danger py-3 fw-semibold flex-fill" id="continuar2">
                            Continuar
                        </button>
                    </div>


                </div>
                <!--Paso3_Pago-->
                <div class="card-body bg-white rounded-3 p-4 shadow-sm" id="paso3">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="d-flex align-items-center gap-2 fw-bold fs-4">
                            <i class="bi bi-credit-card text-danger fs-3"></i>
                            Método de Pago
                        </h2>
                    </div>
                    <div class="list-group">
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_pago" value="1">
                                </div>
                                <div class="col mt-2">
                                    <i class="bi bi-credit-card text-warning rounded fw-bold fs-1"></i>
                                    <span class="fw-bold mb-2 text-center fs-5 ms-2">Mastercard</span>
                                </div>

                            </div>
                        </label>
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_pago" value="2">
                                </div>
                                <div class="col mt-2">
                                    <i class="bi bi-credit-card text-primary rounded fw-bold fs-1"></i>
                                    <span class="fw-bold mb-2 text-center fs-5 ms-2">Tarjeta de Débito</span>
                                </div>

                            </div>
                        </label>
                        <label class="list-group-item list-group-item-action border-danger rounded-4 mb-3">
                            <div class="row">
                                <div class="col-1 my-3">
                                    <input class="form-check-input" type="radio" name="metodo_pago" value="3">
                                </div>
                                <div class="col mt-2">
                                    <i class="bi bi-shop-window text-danger rounded fw-bold fs-1"></i>
                                    <span class="fw-bold mb-2 text-center fs-5 ms-2">OXXO pay</span>
                                </div>

                            </div>
                        </label>
                    </div>
                    <!-- Formulario de datos de tarjeta -->
                    <div id="form-tarjeta" class="mt-4 p-3 border rounded-4 shadow-sm bg-light d-none">
                        <h5 class="fw-bold mb-3">Datos de la Tarjeta</h5>
                        <div class="mb-3">
                            <label class="form-label">Número de tarjeta</label>
                            <input type="text" class="form-control" maxlength="16" placeholder="**** **** **** ****">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Vencimiento (MM/AA)</label>
                                <input type="text" class="form-control" maxlength="5" placeholder="MM/AA">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">CVV</label>
                                <input type="password" class="form-control" maxlength="3" placeholder="****">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre en la tarjeta</label>
                            <input type="text" class="form-control" placeholder="Nombre">
                        </div>

                    </div>

                    <div class="d-flex gap-3 mt-3">
                        <button class="btn btn-secondary opacity-50 py-3 fw-semibold flex-fill" id="atras3">
                            Atrás
                        </button>
                        <button class="btn btn-danger py-3 fw-semibold flex-fill" data-bs-toggle="modal"
                            data-bs-target="#modalPedidoConfirmado" id="continuar3">
                            Confirmar pedido
                        </button>
                    </div>
                    <div class="modal fade" id="modalPedidoConfirmado" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title d-flex align-items-center gap-2 fw-bold fs-4"><i
                                            class="bi bi-check-circle bg-success rounded-4 text-light"></i>!Pedido
                                        Confirmado!</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted mb-0">Tu pedido ha sido recibido y está siendo procesado</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary opacity-50"
                                        data-bs-dismiss="modal">Cerrar</button>
                                    <a href="mis_pedidos.php">
                                        <style>
                                            .btn_VerMisPedidos {
                                                background-color: mediumpurple;
                                                color: white;
                                            }
                                        </style>
                                        <button type="button" class="btn btn-danger btn_VerMisPedidos">Ver
                                            mis
                                            pedidos</button>
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Resumen-->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body bg-white rounded-3 p-4 shadow-sm position-sticky" style="top: 20px;" id="resumen">
                    <h3 class="fw-bold fs-4 mb-4">Resumen</h3>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-medium" id="subtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted" id="NameEnvio">Envío (<?php htmlspecialchars($envio) ?>)</span>
                        <span class="fw-medium" id="envio">$<?php htmlspecialchars($montoEnvio) ?>.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                        <span>Total</span>
                        <span class="text-danger" id="total">$0.00</span>
                    </div>
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-body bg-white rounded-3 p-4 shadow-sm position-sticky" style="top: 20px;" id="resumen">
                    <h3 class="fw-bold fs-4 mb-4">Ingresar código de Descuento</h3>
                    <form id="form-cupon" class="d-flex flex-column gap-2 justify-content-between mb-3">
                        <input type="text" class="form-control mb-2" placeholder="xxxx" id="codigo-cupon"
                            name="codigo_cupon">
                        <button type="submit" class="btn btn-danger py-3 fw-semibold flex-fill">Aplicar código</button>
                    </form>
                    <div id="mensaje-cupon" class="mt-2"></div>

                    <!-- Sección para mostrar descuentos aplicados -->
                    <div id="descuentos-aplicados" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const paso1 = document.getElementById("paso1");
        const paso2 = document.getElementById("paso2");
        const paso3 = document.getElementById("paso3");

        const steps = document.querySelectorAll(".step-number");
        const labels = document.querySelectorAll(".step-label");

        function mostrarPaso(numero) {
            // Ocultar todos
            paso1.style.display = "none";
            paso2.style.display = "none";
            paso3.style.display = "none";

            // Mostrar el que toca
            document.getElementById("paso" + numero).style.display = "block";

            // Actualizar estilos de pasos
            steps.forEach((s, i) => {
                if (i + 1 === numero) {
                    s.classList.add("active");
                    s.classList.remove("inactive");
                } else {
                    s.classList.remove("active");
                    s.classList.add("inactive");
                }
            });

            labels.forEach((l, i) => {
                if (i + 1 === numero) {
                    l.classList.add("active");
                    l.classList.remove("inactive");
                } else {
                    l.classList.remove("active");
                    l.classList.add("inactive");
                }
            });
        }

        // Botones paso 1 → paso 2
        document.getElementById("continuar1").addEventListener("click", () => {
            mostrarPaso(2);
        });

        // Botones paso 2 → atrás y continuar
        document.getElementById("atras2").addEventListener("click", () => {
            mostrarPaso(1);
        });

        document.getElementById("continuar2").addEventListener("click", () => {
            mostrarPaso(3);
        });

        // Botones paso 3 → atrás
        document.getElementById("atras3").addEventListener("click", () => {
            mostrarPaso(2);
        });

        // Agregar al final del script de compra, antes de cerrar el DOMContentLoaded

        // Botones paso 3 → atrás
        document.getElementById("atras3").addEventListener("click", () => {
            mostrarPaso(2);
        });

        // CONFIRMAR PEDIDO
        document.getElementById("continuar3").addEventListener("click", function (e) {
            e.preventDefault();

            // Validar que se haya seleccionado método de pago
            const metodoPago = document.querySelector('input[name="metodo_pago"]:checked');
            if (!metodoPago) {
                alert('Por favor selecciona un método de pago');
                return;
            }

            // Validar que se haya seleccionado método de envío
            const metodoEnvio = document.querySelector('input[name="metodo_envio"]:checked');
            if (!metodoEnvio) {
                alert('Por favor selecciona un método de envío');
                return;
            }

            console.log('=== DEBUG PEDIDO ===');

            // Obtener datos del pedido
            const datosPedido = window.obtenerDatosPedido();
            console.log('Datos base:', datosPedido);

            // Agregar método de pago y envío
            datosPedido.metodo_pago = metodoPago.value;
            datosPedido.metodo_envio = metodoEnvio.value;

            console.log('Datos completos a enviar:', datosPedido);
            console.log('JSON:', JSON.stringify(datosPedido));

            // Enviar pedido
            fetch('../controllers/usuarios/pedidos/generar_pedido.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(datosPedido)
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.text(); // Primero obtener como texto
                })
                .then(text => {
                    console.log('Response text:', text);
                    try {
                        const data = JSON.parse(text);
                        console.log('Response JSON:', data);

                        if (data.success) {
                            // Limpiar carrito
                            localStorage.removeItem('carrito');

                            // Mostrar modal de confirmación
                            const modal = new bootstrap.Modal(document.getElementById('modalPedidoConfirmado'));
                            modal.show();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    } catch (e) {
                        console.error('Error parseando JSON:', e);
                        alert('Error en el servidor. Revisa la consola.');
                    }
                })
                .catch(error => {
                    console.error('Error en fetch:', error);
                    alert('Error al procesar el pedido: ' + error.message);
                });
        });
    });
</script>

<!---CODIGO DE COMPRA--->
<script>
    // Variables globales
    let envio = 80;
    let tipoEnvio = "Estándar";
    let descuentos = [];
    let subtotalBase = 0;

    document.addEventListener("DOMContentLoaded", function () {
        // Elementos del DOM
        const subtotalEl = document.getElementById("subtotal");
        const envioEl = document.getElementById("envio");
        const totalEl = document.getElementById("total");
        const radiosEnvio = document.querySelectorAll('input[name="metodo_envio"]');
        const formTarjeta = document.getElementById("form-tarjeta");
        const nameEnvio = document.getElementById("NameEnvio");
        const formCupon = document.getElementById("form-cupon");
        const mensajeCupon = document.getElementById("mensaje-cupon");
        const descuentosAplicados = document.getElementById("descuentos-aplicados");

        // FUNCIÓN PARA ACTUALIZAR RESUMEN DEL PEDIDO
        function actualizarResumen() {
            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

            // Calcular subtotal base (sin descuentos)
            subtotalBase = carrito.reduce((sum, item) => {
                return sum + (item.precio * item.cantidad);
            }, 0);

            // Aplicar descuentos
            let subtotalConDescuentos = aplicarDescuentos(subtotalBase, carrito);
            let totalDescuentos = subtotalBase - subtotalConDescuentos;

            // Calcular total con el envío actual
            let total = subtotalConDescuentos + envio;

            // Actualizar DOM
            subtotalEl.textContent = `$${subtotalBase.toFixed(2)}`;
            envioEl.textContent = `$${envio.toFixed(2)}`;
            totalEl.textContent = `$${total.toFixed(2)}`;
            nameEnvio.textContent = `Envío (${tipoEnvio})`;

            // Mostrar descuentos aplicados
            mostrarDescuentosAplicados(totalDescuentos);
        }

        // FUNCIÓN PARA APLICAR DESCUENTOS
        function aplicarDescuentos(subtotal, carrito) {
            let subtotalFinal = subtotal;

            descuentos.forEach(descuento => {
                if (descuento.tipo === 'porcentaje') {
                    subtotalFinal -= subtotal * (descuento.valor / 100);
                } else if (descuento.tipo === 'monto_fijo') {
                    subtotalFinal -= descuento.valor;
                } else if (descuento.tipo === 'producto_especifico') {
                    carrito.forEach(item => {
                        if (parseInt(item.id) === parseInt(descuento.id_producto)) {
                            let descuentoProducto = item.precio * item.cantidad * (descuento.valor / 100);
                            subtotalFinal -= descuentoProducto;
                        }
                    });
                }
            });

            return Math.max(subtotalFinal, 0);
        }

        // FUNCIÓN PARA MOSTRAR DESCUENTOS APLICADOS
        function mostrarDescuentosAplicados(totalDescuentos) {
            if (descuentos.length === 0) {
                descuentosAplicados.innerHTML = '';
                return;
            }

            let html = `<div class="border-top pt-3">
                        <h6 class="fw-bold">Descuentos aplicados:</h6>`;

            descuentos.forEach(desc => {
                let texto = '';
                if (desc.tipo === 'porcentaje') {
                    texto = `${desc.codigo} - ${desc.valor}%`;
                } else if (desc.tipo === 'monto_fijo') {
                    texto = `${desc.codigo} - $${desc.valor}`;
                } else if (desc.tipo === 'producto_especifico') {
                    texto = `${desc.codigo} - ${desc.valor}% (Producto específico)`;
                }

                html += `<div class="d-flex justify-content-between text-success">
                            <span>${texto}</span>
                            <button class="btn btn-sm btn-outline-danger" onclick="removerCupon('${desc.codigo}')">×</button>
                         </div>`;
            });

            html += `<div class="d-flex justify-content-between border-top mt-2 pt-2">
                        <strong>Total descuento:</strong>
                        <strong class="text-success">-$${totalDescuentos.toFixed(2)}</strong>
                     </div>`;

            descuentosAplicados.innerHTML = html;
        }

        // EVENTO PARA EL FORMULARIO DE CUPÓN
        formCupon.addEventListener('submit', function (e) {
            e.preventDefault();

            const codigo = document.getElementById('codigo-cupon').value.trim();

            if (!codigo) {
                mostrarMensajeCupon('Por favor ingresa un código', 'danger');
                return;
            }

            if (descuentos.some(desc => desc.codigo === codigo)) {
                mostrarMensajeCupon('Este código ya fue aplicado', 'warning');
                return;
            }

            validarCupon(codigo);
        });

        // FUNCIÓN PARA VALIDAR CUPÓN CON PHP
        function validarCupon(codigo) {
            const formData = new FormData();
            formData.append('codigo_cupon', codigo);

            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
            let productosCarrito = carrito.map(item => ({
                id: item.id,
                nombre: item.nombre,
                precio: item.precio,
                cantidad: item.cantidad
            }));
            formData.append('productos_carrito', JSON.stringify(productosCarrito));

            fetch('../controllers/admin/codigosDescuento/aplicar_descuento.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        descuentos.push({
                            codigo: codigo,
                            tipo: data.tipo,
                            valor: data.valor,
                            id_producto: data.id_producto || null
                        });

                        mostrarMensajeCupon(data.message, 'success');
                        document.getElementById('codigo-cupon').value = '';
                        actualizarResumen();
                    } else {
                        mostrarMensajeCupon(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensajeCupon('Error al validar el código', 'danger');
                });
        }

        // FUNCIÓN PARA MOSTRAR MENSAJES DEL CUPÓN
        function mostrarMensajeCupon(mensaje, tipo) {
            mensajeCupon.innerHTML = `<div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        }

        // FUNCIÓN PARA REMOVER CUPÓN (global)
        window.removerCupon = function (codigo) {
            descuentos = descuentos.filter(desc => desc.codigo !== codigo);
            actualizarResumen();
            mostrarMensajeCupon('Cupón removido', 'info');
        };

        // EVENTOS PARA LOS RADIOS DE ENVÍO
        radiosEnvio.forEach(radio => {
            radio.addEventListener('change', function () {
                if (this.checked) {
                    envio = parseInt(this.value);
                    tipoEnvio = this.closest('label').querySelector('h5').textContent.replace('Envío ', '');
                    actualizarResumen();
                }
            });
        });

        // EVENTOS PARA LOS RADIOS DE PAGO
        const radiosPago = document.querySelectorAll("input[name='metodo_pago']");
        radiosPago.forEach(radio => {
            radio.addEventListener("change", () => {
                if (radio.value == "1" || radio.value == "2") {
                    formTarjeta.classList.remove("d-none");
                } else {
                    formTarjeta.classList.add("d-none");
                }
            });
        });

        // FUNCIÓN PARA OBTENER DATOS DEL PEDIDO COMPLETO (GLOBAL)
        window.obtenerDatosPedido = function () {
            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
            let subtotalConDescuentos = aplicarDescuentos(subtotalBase, carrito);
            let totalDescuentos = subtotalBase - subtotalConDescuentos;

            return {
                envio: envio,
                tipoEnvio: tipoEnvio,
                subtotal: subtotalBase,
                descuentos: descuentos,
                totalDescuento: totalDescuentos,
                total: subtotalConDescuentos + envio,
                carrito: carrito,
                metodo_pago: null,
                metodo_envio: null
            };
        };

        // Ejecutar al cargar página
        actualizarResumen();

        // Exportar función de actualización
        window.actualizarResumenPedido = actualizarResumen;
    });
</script>