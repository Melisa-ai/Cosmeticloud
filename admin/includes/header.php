<!-- HEADER -->
<?php
// Iniciar la sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexión a la base de datos (subimos 2 niveles desde includes/)
require_once(__DIR__ . '/../../config/conexion.php');

// Declarar la variable global del PDO (si se usa en otros archivos)
global $pdo;
?>

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.datatables.net/v/dt/dt-2.3.4/datatables.min.css" rel="stylesheet"
        integrity="sha384-pmGS6IIcXhAVIhcnh9X/mxffzZNHbuxboycGuQQoP3pAbb0SwlSUUHn2v22bOenI" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/v/dt/dt-2.3.4/datatables.min.js"></script>


    <script src="https://cdn.datatables.net/v/dt/dt-2.3.4/datatables.min.js"
        integrity="sha384-X2pTSfom8FUa+vGQ+DgTCSyBZYkC1RliOduHa0X96D060s7Q//fnOh3LcazRNHyo"
        crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glam Beauty</title>

    <style>
        #iconCircle {
            background-color: #ff69b4;
            color: white;
            height: 24em;
            width: 30em;
        }

        .TituloGlam {
            color: #ff69b4;
        }

        .nav-link.active {
            color: #ff69b4;
        }

        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            padding: 10px 16px;
            transition: background-color 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f3f4f6;
        }

        .dropdown-item.text-danger:hover {
            background-color: #fee2e2;
            color: #dc3545 !important;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }
    </style>
</head>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand ms-5" href="#">
            <i class="bi bi-c-circle-fill p-2 rounded-3 ms-3" id="iconCircle" alt="Glam Beauty"></i>
        </a>
        <a class="navbar-brand" href="#">
            <h3 class="TituloGlam me-1">Glam Beauty</h3>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse ms-3 justify-content-between" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href='../admin/productos.php'>Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../admin/pedidos.php">Pedidos</a>
                </li>
                <li class="nav-item">

                </li>
            </ul>

            <ul class="navbar-nav me-5">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-person"></i> Admin
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <!--<li><a class="dropdown-item" href="#"><i class="bi bi-grid"></i> Dashboard</a></li>-->
                        <li><a class="dropdown-item" href="mi-cuenta.php"><i class="bi bi-person-circle"></i> Mi
                                cuenta</a></li>

                        <li>
                        <li><a class="dropdown-item cursor-pointer" data-bs-toggle="modal"
                                data-bs-target="#exampleModal"><i class="bi bi-envelope-plus"></i> Enviar
                                Noticias </a></li>

                        <li></li>
                        <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item text-danger" href="../pages/cerrar_sesion.php"><i
                            class="bi bi-box-arrow-right"></i> Cerrar
                        Sesión</a></li>
            </ul>
            </li>
            <!-- Modal NOTICIAS-->
            <!-- Modal NOTICIAS -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">
                                <i class="bi bi-envelope-heart me-2"></i>Enviar Newsletter a Usuarios
                            </h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <!-- Alertas -->
                            <div id="alertaNewsletter" class="alert d-none" role="alert"></div>

                            <form id="formNewsletter">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">
                                        <i class="bi bi-card-heading me-1"></i>Título de la Noticia
                                    </label>
                                    <input type="text" class="form-control" id="titulo" name="titulo"
                                        placeholder="Ej: ¡Nueva Colección de Otoño!" required>
                                    <small class="text-muted">Este será el asunto del correo</small>
                                </div>

                                <div class="mb-3">
                                    <label for="mensaje" class="form-label">
                                        <i class="bi bi-chat-text me-1"></i>Mensaje
                                    </label>
                                    <textarea class="form-control" name="mensaje" id="mensaje" rows="5"
                                        placeholder="Escribe tu mensaje aquí..." required></textarea>
                                    <small class="text-muted">El mensaje se enviará a todos los usuarios
                                        suscritos</small>
                                </div>

                                <div class="alert alert-info mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <small>
                                        Este correo se enviará solo a usuarios que aceptaron recibir promociones.
                                    </small>
                                </div>
                            </form>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </button>
                            <button type="button" class="btn btn-primary" id="btnEnviarNewsletter">
                                <span id="spinnerEnvio" class="spinner-border spinner-border-sm d-none me-2"
                                    role="status"></span>
                                <i class="bi bi-send me-1"></i>Enviar Correos
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            </ul>
        </div>
    </div>
</nav>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnEnviar = document.getElementById('btnEnviarNewsletter');
        const formNewsletter = document.getElementById('formNewsletter');
        const alertaDiv = document.getElementById('alertaNewsletter');
        const spinner = document.getElementById('spinnerEnvio');

        btnEnviar.addEventListener('click', async function () {
            const titulo = document.getElementById('titulo').value.trim();
            const mensaje = document.getElementById('mensaje').value.trim();

            // Validar campos
            if (!titulo || !mensaje) {
                mostrarAlerta('Por favor completa todos los campos', 'danger');
                return;
            }

            // Confirmar envío
            if (!confirm('¿Estás seguro de enviar este newsletter a todos los usuarios suscritos?')) {
                return;
            }

            // Mostrar spinner y deshabilitar botón
            spinner.classList.remove('d-none');
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

            try {
                // Enviar datos
                const formData = new FormData();
                formData.append('titulo', titulo);
                formData.append('mensaje', mensaje);

                const response = await fetch('/CosmetiCloud/admin/correo.php', {
                    method: 'POST',
                    body: formData
                });

                // Verificar si la respuesta es JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Respuesta no JSON:', text);
                    throw new Error('El servidor respondió con HTML en lugar de JSON. Revisa el archivo correo.php');
                }

                const data = await response.json();

                if (data.error) {
                    mostrarAlerta(data.error, 'danger');
                } else {
                    mostrarAlerta(
                        `✅ Newsletter enviado exitosamente<br>
                    📧 Enviados: ${data.enviados}<br>
                    ❌ Errores: ${data.errores}<br>
                    👥 Total usuarios: ${data.total}`,
                        'success'
                    );

                    // Limpiar formulario
                    formNewsletter.reset();

                    // Cerrar modal después de 3 segundos
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
                        if (modal) modal.hide();
                    }, 3000);
                }
            } catch (error) {
                console.error('Error:', error);
                //   mostrarAlerta('Error al enviar el newsletter: ' + error.message, 'danger');
            } finally {
                // Restaurar botón
                spinner.classList.add('d-none');
                btnEnviar.disabled = false;
                btnEnviar.innerHTML = '<i class="bi bi-send me-1"></i>Enviar Correos';
            }
        });

        function mostrarAlerta(mensaje, tipo) {
            alertaDiv.className = `alert alert-${tipo}`;
            alertaDiv.innerHTML = mensaje;
            alertaDiv.classList.remove('d-none');

            // Auto-ocultar después de 5 segundos
            setTimeout(() => {
                alertaDiv.classList.add('d-none');
            }, 5000);
        }
    });
    const btnEnviar = document.getElementById('btnEnviarNewsletter');
    const formNewsletter = document.getElementById('formNewsletter');
    const alertaDiv = document.getElementById('alertaNewsletter');
    const spinner = document.getElementById('spinnerEnvio');

    btnEnviar.addEventListener('click', function () {
        const titulo = document.getElementById('titulo').value.trim();
        const mensaje = document.getElementById('mensaje').value.trim();

        // Validar campos
        if (!titulo || !mensaje) {
            mostrarAlerta('Por favor completa todos los campos', 'danger');
            return;
        }

        // Confirmar envío
        if (!confirm('¿Estás seguro de enviar este newsletter a todos los usuarios suscritos?')) {
            return;
        }

        // Mostrar spinner y deshabilitar botón
        spinner.classList.remove('d-none');
        btnEnviar.disabled = true;
        btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

        // Enviar datos
        const formData = new FormData();
        formData.append('titulo', titulo);
        formData.append('mensaje', mensaje);

        fetch('/CosmetiCloud/admin/correo.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    mostrarAlerta(data.error, 'danger');
                } else {
                    mostrarAlerta(
                        `✅ Newsletter enviado exitosamente<br>
                    📧 Enviados: ${data.enviados}<br>
                    ❌ Errores: ${data.errores}<br>
                    👥 Total usuarios: ${data.total}`,
                        'success'
                    );

                    // Limpiar formulario
                    formNewsletter.reset();

                    // Cerrar modal después de 3 segundos
                    setTimeout(() => {
                        bootstrap.Modal.getInstance(document.getElementById('exampleModal')).hide();
                    }, 3000);
                }
            })
            .catch(error => {
                mostrarAlerta('Error al enviar el newsletter: ' + error, 'danger');
            })
            .finally(() => {
                // Restaurar botón
                spinner.classList.add('d-none');
                btnEnviar.disabled = false;
                btnEnviar.innerHTML = '<i class="bi bi-send me-1"></i>Enviar Correos';
            });
    });

    function mostrarAlerta(mensaje, tipo) {
        alertaDiv.className = `alert alert-${tipo}`;
        alertaDiv.innerHTML = mensaje;
        alertaDiv.classList.remove('d-none');

        // Auto-ocultar después de 5 segundos
        setTimeout(() => {
            alertaDiv.classList.add('d-none');
        }, 5000);
    }

</script>