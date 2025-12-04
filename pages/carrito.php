<?php include('includes/header.php'); ?>

<style>
    .btn-procederPago {
        background: #e01a1aff;
        color: white;
        border: none;
        padding: 15px;
        border-radius: 8px;
        width: 100%;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-procederPago:hover {
        background: #a30101ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 102, 178, 0.3);
    }

    /*Lista de ventajas*/
    .benefits-list {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }

    .benefits-list li {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .benefits-list li::before {
        content: "✓";
        color: #28a745;
        font-weight: bold;
    }

    /*Boton eliminar producto individual del carrito */
    .btn-EliminarProducto {
        color: #dc3545;
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        transition: all 0.2s;
    }

    .btn-EliminarProducto:hover {
        color: #c82333;
        transform: scale(1.1);
    }
</style>

<main class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 me-4 mb-2">Carrito de compras</h2>
        <button type="button" class="btn btn-outline-danger" onclick="vaciarCarrito()">
            <i class="bi bi-trash"></i> Vaciar carrito
        </button>
    </div>

    <div class="row">
        <!--Productos en el carrito-->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body bg-white rounded-3 p-4 shadow-sm" id="productosEnCarrito">
                </div>
            </div>

        </div>

        <!-- Columna derecha: Resumen del pedido -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body bg-white rounded-3 p-4 shadow-sm position-sticky" style="top: 20px;" id="resumen">
                    <h3 class="fw-bold fs-4 mb-4">Resumen del Pedido</h3>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-medium" id="subtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Envío (estándar)</span>
                        <span class="fw-medium" id="envio">$80.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                        <span>Total</span>
                        <span class="text-danger" id="total">$0.00</span>
                    </div>
                    <button class="btn-procederPago mt-3" onclick="window.location.href='pago_paso1.php'">
                        Proceder al Pago
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <ul class="benefits-list">
                        <li>Pago seguro</li>
                        <li>Devoluciones fáciles</li>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    // Añadiendo el producto al carrito
    document.addEventListener("DOMContentLoaded", function () {
        cargarCarrito();

        function cargarCarrito() {
            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
            let contenedor = document.getElementById("productosEnCarrito");

            if (carrito.length === 0) {
                contenedor.innerHTML = "<p class='text-muted'>Tu carrito está vacío.</p>";
                return;
            }

            contenedor.innerHTML = "";

            carrito.forEach((item, index) => {

                contenedor.innerHTML += `
                <div class="row align-items-center mb-3 border-bottom pb-3">

                    <div class="col-auto">
                        <img src="${item.imagen}" width="80" height="95">
                    </div>

                    <div class="col">
                        <h5 class="fw-bold mb-1">${item.nombre}</h5>
                        <p class="text-muted mb-0">${item.precio.toFixed(2)}</p>

                        <!-- Contador -->
                        <div class="d-flex mt-2">
                            <button class="btn btn-light px-3" onclick="cambiarCantidad(${index}, -1)">-</button>
                            <span class="px-3 d-flex align-items-center">${item.cantidad}</span>
                            <button class="btn btn-light px-3" onclick="cambiarCantidad(${index}, 1)">+</button>
                        </div>
                    </div>

                    <div class="col-auto text-end">
                        <button class="btn-EliminarProducto" onclick="eliminarProducto(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                        <h5 class="fw-bold">$${(item.precio * item.cantidad).toFixed(2)}</h5>
                    </div>

                </div>
            `;
            });
        }
        // Cambiar cantidad
        window.cambiarCantidad = function (index, cambio) {
            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

            carrito[index].cantidad += cambio;

            if (carrito[index].cantidad <= 0) carrito[index].cantidad = 1;

            localStorage.setItem("carrito", JSON.stringify(carrito));
            cargarCarrito();
            actualizarResumen();
        }
        // Eliminar producto
        window.eliminarProducto = function (index) {
            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
            carrito.splice(index, 1);

            localStorage.setItem("carrito", JSON.stringify(carrito));
            cargarCarrito();
            actualizarResumen();
        }

        // Vaciar carrito
        window.vaciarCarrito = function () {
            localStorage.removeItem("carrito");
            cargarCarrito();
            actualizarResumen();
        };

        // ACTUALIZAR EL RESUMEN DEL PEDIDO
        const envio = 80; // costo de envío fijo (puedes cambiarlo después)
        const subtotalEl = document.getElementById("subtotal");
        const envioEl = document.getElementById("envio");
        const totalEl = document.getElementById("total");

        function actualizarResumen() {
            let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

            // Calcular subtotal
            let subtotal = carrito.reduce((sum, item) => {
                return sum + (item.precio * item.cantidad);
            }, 0);

            // Calcular total
            let total = subtotal + envio;

            // Actualizar DOM
            subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
            envioEl.textContent = `$${envio.toFixed(2)}`;
            totalEl.textContent = `$${total.toFixed(2)}`;
        }

        // Ejecutar al cargar página
        actualizarResumen();

        // Exportar función (por si quieres llamarla desde otro script)
        window.actualizarResumenPedido = actualizarResumen;

    });
    //BOTON NUMERO DE PRODUCTSO A AÑADIR AL CARRITO
    document.addEventListener("DOMContentLoaded", () => {

        const btnIncremento = document.getElementById("incremento-btn");
        const btnDecremento = document.getElementById("decremento-btn");
        const displayValor = document.getElementById("contador_valor");

        let cantidad = 1;

        // Mostrar valor inicial
        displayValor.textContent = cantidad;

        // Incremento
        btnIncremento.addEventListener("click", () => {
            cantidad++;
            displayValor.textContent = cantidad;
            actualizarResumenPedido();
        });

        // Decremento (mínimo 1)
        btnDecremento.addEventListener("click", () => {
            if (cantidad > 1) {
                cantidad--;
                displayValor.textContent = cantidad;
                actualizarResumenPedido();
            }
        });

    });

    function vaciarCarrito() {
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        // Obtener o crear carrito
        let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

        // Botón agregar al carrito
        const boton = document.querySelector(".btn-agregar-carrito");

        boton.addEventListener("click", function () {
            const producto = {
                id: this.dataset.id,
                nombre: this.dataset.nombre,
                precio: parseFloat(this.dataset.precio),
                imagen: this.dataset.imagen,
                cantidad: parseInt(document.getElementById("contador_valor").textContent)
            };

            agregarAlCarrito(producto);
        });

        function agregarAlCarrito(producto) {

            const index = carrito.findIndex(item => item.id == producto.id);

            if (index >= 0) {
                carrito[index].cantidad += producto.cantidad;
            } else {
                carrito.push(producto);
            }

            localStorage.setItem("carrito", JSON.stringify(carrito));

            alert("Producto agregado al carrito");
        }

    });
</script>