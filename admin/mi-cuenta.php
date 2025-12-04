<?php include('includes/header.php');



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
                $stmt = $pdo->prepare("SELECT nombres, apPaterno, apMaterno, correo, telefono, rol 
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
                            <input type="text" class="form-control" value="Administrador" readonly disabled>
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