<?php
session_start();

include $_SERVER['DOCUMENT_ROOT'] . '/CosmetiCloud/config/conexion.php';

//include("../config/conexion.php");

//include '../../config/conexion.php';

?>

<!-- HEADER -->

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.datatables.net/v/dt/dt-2.3.4/datatables.min.css" rel="stylesheet"
        integrity="sha384-pmGS6IIcXhAVIhcnh9X/mxffzZNHbuxboycGuQQoP3pAbb0SwlSUUHn2v22bOenI" crossorigin="anonymous">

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

        .btn-icon {
            position: relative;
            background-color: transparent;
            border: none;
            font-size: 1.5rem;
            color: #444;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .btn-icon:hover {
            color: #e91e63;
        }

        /*Texto favorito y carrito */
        .tooltip-text {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #000;
            color: #fff;
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 6px;
            white-space: nowrap;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .btn-icon:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

        /* Cajas del card de productos */
        .marcas {
            font-size: 0.9em;
            color: #6a6a6aff;
        }

        .badge-destacado {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ffc107;
            color: #fff;
            padding: 4px 10px;
            font-weight: bold;
            border-radius: 8px;
            font-size: 0.9rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .marcas {
            font-size: 0.9em;
            color: #6a6a6aff;
        }

        #btn-tono {
            height: 2em;
            background: rgba(208, 208, 208, 0.67);
            border: none;
            border-radius: 5px;
            font-size: 0.8rem
        }

        /*Card producto */
        .card-producto {
            height: 650px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid #e0e0e0;
            border-radius: 15px;
        }

        .card-producto:hover {
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        .card-producto img {
            height: 400px;
            object-fit: contain;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        /*Botón de favorito del producto*/
        .btn-favorito {
            position: absolute;
            bottom: 245px;
            right: 10px;
            background-color: #fff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-favorito i {
            font-size: 1.3rem;
            color: #555;
            transition: color 0.3s ease;
        }

        .btn-favorito.active i {
            color: #e91e63;
        }

        a.btn.inicioSesion {
            background-color: mediumpurple;
            color: white;

        }

        a.btn.inicioSesion:hover {
            background-color: mediumorchid;
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<!-- Toast Bootstrap Global -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="toastSistema" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
            <div id="toastMensaje" class="toast-body">
                Acción realizada correctamente.
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>


<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand ms-3" href="#">
            <i class="bi bi-c-circle-fill p-2 rounded-3 ms-3" id="iconCircle" alt="Glam Beauty"></i>
        </a>
        <a class="navbar-brand" href="#">
            <h3 class="TituloGlam">CosmetiCloud Beauty</h3>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse ms-3 justify-content-between" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/CosmetiCloud/pages/inicio.php">Inicio</a>
                </li>
                <li class="nav-item"><!--href="../productos.php"-->
                    <a class="nav-link" href="/CosmetiCloud/pages/productos.php">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/CosmetiCloud/pages/ayuda.php">Ayuda</a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-center me-5">
                <?php if (isset($_SESSION['usuario']['id'])): ?>
                    <!-- Favoritos -->
                    <li class="nav-item me-3 position-relative">
                        <a href="favoritos.php" class="btn-icon d-flex align-items-center justify-content-center">
                            <i class="bi bi-heart"></i>
                            <span class="tooltip-text">Favoritos</span>
                        </a>
                    </li>

                    <!-- Carrito -->
                    <li class="nav-item me-3 position-relative">
                        <a href="carrito.php" class="btn-icon d-flex align-items-center justify-content-center">
                            <i class="bi bi-cart"></i>
                            <span class="tooltip-text">Carrito</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item dropdown">
                    <?php if (!isset($_SESSION['usuario']['id'])): ?>
                        <!-- Usuario NO logueado: mostrar botón Iniciar sesión -->
                        <a href="/CosmetiCloud/pages/login.php" class="btn inicioSesion">
                            <i class="bi bi-person me-1 fw-bold"></i> Iniciar sesión
                        </a>
                    <?php else: ?>
                        <!-- Usuario logueado: mostrar menú desplegable -->
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person me-1"></i>
                            <?= isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'
                                ? 'Admin'
                                : (isset($_SESSION['usuario']['nombre'])
                                    ? htmlspecialchars($_SESSION['usuario']['nombre'])
                                    : 'Invitado'); ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="/CosmetiCloud/pages/mis_pedidos.php">
                                    <i class="bi bi-box"></i> Mis pedidos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/CosmetiCloud/pages/mi-perfil.php">
                                    <i class="bi bi-person-circle"></i> Mi perfil
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="/CosmetiCloud/pages/cerrar_sesion.php">
                                    <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/CosmetiCloud/chatbot_widget.php'; ?>


</nav>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.btn-favorito').forEach((btn) => {
            btn.addEventListener('click', () => {
                btn.classList.toggle('active');
                const icon = btn.querySelector('i');
                if (btn.classList.contains('active')) {
                    icon.classList.replace('bi-heart', 'bi-heart-fill');
                } else {
                    icon.classList.replace('bi-heart-fill', 'bi-heart');
                }
            });
        });
    });

    function mostrarToast(mensaje, tipo = "success") {
        const toastEl = document.getElementById("toastSistema");
        const toastMsg = document.getElementById("toastMensaje");

        // Cambiar color según tipo
        toastEl.classList.remove("bg-success", "bg-danger", "bg-warning", "bg-info");
        toastEl.classList.add({
            success: "bg-success",
            error: "bg-danger",
            warning: "bg-warning",
            info: "bg-info"
        }[tipo] || "bg-success");

        toastMsg.textContent = mensaje;

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
</script>