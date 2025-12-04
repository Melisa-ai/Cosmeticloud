<?php include('includes/header.php');
require_once "../config/conexion.php";



$alertMsg = '';
$alertClass = '';
$tabTarget = ''; // pestaña destino (por ejemplo: productos, categorias, usuarios)

if (isset($_GET['ok'])) {
    $alertMsg = htmlspecialchars($_GET['ok']);
    $alertClass = 'alert-success';
} elseif (isset($_GET['error'])) {
    $alertMsg = htmlspecialchars($_GET['error']);
    $alertClass = 'alert-danger';
}

?>

<style>
    .big-switch {
        transform: scale(1.9);
        /* Aumenta el tamaño */
        margin-right: 10px;
        /* Espaciado opcional */
    }
</style>


<body>
    <div class="container mt-4">
        <div class="tab-content" id=""></div>
        <div class="card mb-4">
            <?php if (!empty($alertMsg)): ?>
                <div class="alert <?php echo $alertClass; ?> w-100 text-center" data-tab="<?php echo $tabTarget; ?>"
                    id="alerta-mensaje">
                    <?php echo $alertMsg; ?>
                </div>
            <?php endif; ?>
            <div class="card-header">
                <h5>Información Personal</h5>
            </div>
            <div class="card-body">
                <?php
                $idUsuario = $_SESSION['usuario']['id'];
                // Consulta a la base de datos
                $stmt = $pdo->prepare("SELECT nombres, apPaterno, apMaterno, correo, telefono, rol, avisos
                        FROM usuarios 
                        WHERE id_usuario = ?");
                $stmt->execute([$idUsuario]);
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                ?>
                <form id="actualizar_perfil" method="POST" action="../controllers/admin/perfil/actualizar_perfil.php">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($idUsuario) ?>">
                            <label for="nombreAdmin" class="form-label">Nombre(s) *</label>
                            <input type="text" class="form-control" id="nombreAdmin" name="nombreAdmin"
                                value="<?= htmlspecialchars($usuario['nombres'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="AdminPaterno" class="form-label">Apellido Paterno *</label>
                            <input type="text" class="form-control" id="AdminPaterno" name="AdminPaterno"
                                value="<?= htmlspecialchars($usuario['apPaterno'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="AdminMaterno" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="AdminMaterno" name="AdminMaterno"
                                value="<?= htmlspecialchars($usuario['apMaterno'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="correoAdmin" class="form-label">Correo Electrónico *</label>
                            <input type="email" class="form-control" id="correoAdmin" name="correoAdmin"
                                value="<?= htmlspecialchars($usuario['correo'] ?? '') ?>">
                            <small class="text-muted">Este correo será usado para iniciar sesión</small>
                        </div>
                        <div class="col-md-6">
                            <label for="telefonoAdmin" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefonoAdmin" name="telefonoAdmin"
                                value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
                            <small class="text-muted">10 dígitos sin espacios</small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <label class="form-label">Rol</label>
                            <input type="text" class="form-control" value="Usuario" readonly disabled>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-check-lg"></i> Guardar Cambios
                        </button>
                    </div>

                </form>
            </div>
        </div>
        <!---DESEA RECIBIR AVISOS  SOBRE NOTICIAS ETC---->
        <div class="card mb-4">
            <div class="card-header">
                <h5>¿Desea recibir correos sobre noticias, promociones y más?</h5>
            </div>
            <div class="card-body ">

                <form action="../controllers/usuarios/perfil/cambiar_estado_avisos.php" method="POST">
                    <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($idUsuario); ?>">
                    <div class="form-check form-switch form-check-reverse gap-3">
                        <input class="form-check-input big-switch ms-4 cursor-pointer" type="checkbox" name="avisos"
                            id="switchCheckReverse" value="1" <?php echo ($usuario['avisos']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="switchCheckReverse">
                            Conocer promociones, noticias, descuentos
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Guardar</button>
                </form>


            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Seguridad de la Cuenta</h5>
            </div>
            <div class="card-body">

                <form method="POST" action="../controllers/admin/perfil/cambiar_password.php">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($idUsuario) ?>">
                            <label for="NuevaPassword" class="form-label">Nueva Contraseña *</label>
                            <input type="password" class="form-control" id="NuevaPassword" name="NuevaPassword"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="ConfirmarPassword" class="form-label">Confirmar Nueva Contraseña *</label>
                            <input type="password" class="form-control" id="ConfirmarPassword" name="ConfirmarPassword"
                                required>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-shield-lock"></i> Cambiar Contraseña
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Dirección de envío</h5>
            </div>
            <div class="card-body">
                <?php
                $idUsuario = $_SESSION['usuario']['id'];
                // Consulta a la base de datos
                $stmt = $pdo->prepare("SELECT calle, numero_exterior, numero_interior, colonia, ciudad, estado, codigo_postal, pais
                        FROM direcciones 
                        WHERE fk_usuario = ?");
                $stmt->execute([$idUsuario]);
                $direccion = $stmt->fetch(PDO::FETCH_ASSOC);

                ?>
                <form id="añadir_direccion" method="POST" action="../controllers/usuarios/perfil/agregar_direccion.php">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="hidden" name="nombre_completo"
                                value="<?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>">
                            <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($idUsuario) ?>">
                            <label for="InputPais" class="form-label">País</label>
                            <input type="text" class="form-control" id="InputPais" name="InputPais" required
                                value="<?= htmlspecialchars($direccion['pais'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="Estado" class="form-label">Estado</label>
                            <input type="text" class="form-control" id="Estado" name="Estado" required
                                value="<?= htmlspecialchars($direccion['estado'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="Ciudad" class="form-label">Ciudad</label>
                            <input type="text" class="form-control" id="Ciudad" name="Ciudad" required
                                value="<?= htmlspecialchars($direccion['ciudad'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="Colonia" class="form-label">Colonia</label>
                            <input type="text" class="form-control" id="Colonia" name="Colonia" required
                                value="<?= htmlspecialchars($direccion['colonia'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="Calle" class="form-label">Calle</label>
                            <input type="text" class="form-control" id="Calle" name="Calle" required
                                value="<?= htmlspecialchars($direccion['calle'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="CodPostal" class="form-label">Código Postal</label>
                            <input type="text" class="form-control" id="CodPostal" name="CodPostal" required
                                value="<?= htmlspecialchars($direccion['codigo_postal'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="NumExterior" class="form-label">Número Exterior</label>
                            <input type="text" class="form-control" id="NumExterior" name="NumExterior" required
                                value="<?= htmlspecialchars($direccion['numero_exterior'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="NumInterior" class="form-label">Número Interior</label>
                            <input type="text" class="form-control" id="NumInterior" name="NumInterior" required
                                value="<?= htmlspecialchars($direccion['numero_interior'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-bookmark-check"></i> Guardar Dirección
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const alertBox = document.getElementById("alerta-mensaje");

        if (alertBox) {
            // Tiempo en milisegundos antes de ocultar el mensaje (ej. 5 segundos)
            const tiempo = 5000;

            setTimeout(() => {
                // Ocultar el mensaje visualmente
                alertBox.style.transition = "opacity 0.5s";
                alertBox.style.opacity = 0;

                // Opcional: eliminar el nodo después de la transición
                setTimeout(() => {
                    alertBox.remove();
                }, 500);

                // Limpiar la URL sin recargar la página
                const url = new URL(window.location);
                url.searchParams.delete('ok');
                url.searchParams.delete('error');
                url.searchParams.delete('tab');
                window.history.replaceState({}, document.title, url.toString());

            }, tiempo);
        }
    });
</script>