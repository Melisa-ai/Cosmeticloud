<?php
session_start();

// Inicializamos la variable de error
$errorMsg = '';
if (isset($_SESSION['errorMsg'])) {
    $errorMsg = $_SESSION['errorMsg'];
    unset($_SESSION['errorMsg']); // Elimina el mensaje para que no aparezca al recargar
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    #btn {
        background-color: #ff69b4;
        border: none
    }

    #text {
        color: #ff69b4;
    }

    .login-icono {
        background-color: #ff69b4;
        color: white;
        padding: 2em;


        height: 2em;
        width: 2em;

    }

    body {
        background: linear-gradient(to bottom right,
                /* Dirección: abajo a la derecha */
                #fdf2f8,
                /* pink-50 */
                #ffe4e6
                /* rose-100 */
            );
        height: 100vh;
    }

    /* Estilo por defecto para pantallas grandes (desktop-first) */
    #form {
        width: 40%;
        /* 50% de ancho en pantallas >= 768px */
        background: white
    }

    /* ----------------------------------------------------- */
    /* Media Query para pantallas pequeñas (ej. smartphones) */
    /* ----------------------------------------------------- */

    @media (min-width: 468px) and (max-width: 1024px) {
        #form {
            width: 70%;
            /* 90% de ancho en pantallas < 768px */
        }
    }
</style>

<body>
    <!-- Mensaje de error -->
    <?php if ($errorMsg != ''): ?>
        <div class="alert alert-danger w-100 text-center">
            <?php echo $errorMsg; ?>
        </div>
    <?php endif; ?>
    <div class="container d-flex justify-content-center align-items-center h-100 ">


        <form action="controllers/auth/register_usuario.php" method="POST"
            class="form mt-5 rounded-4 p-4  needs-validation" novalidate id='form'>
            <div class="row">
                <div class="col d-flex justify-content-center">
                    <span class='d-flex justify-content-center align-items-center login-icono rounded-circle '>
                        <i class="bi bi-person-add fs-2"></i>
                    </span>

                </div>
            </div>
            <div class="row d-flex justify-content-center">
                <div class="col  d-flex justify-content-center flex-column text-center">

                    <h1>Crear cuenta</h1>

                    <span>Unete a Cosmeticloud</span>
                </div>
                <div class="row  ">
                    <div class="col-6 mb-3 mt-4 ">
                        <label for="InputNombre" class="form-label fw-bold">Nombres</label>
                        <input type="text" class="form-control " id="InputNombre" name="InputNombre"
                            aria-describedby="nombreHelp" placeholder="" required>
                        <div id="nombreHelp" class="form-text"></div>
                    </div>
                    <div class="col-6 mb-3 mt-4">
                        <label for="InputApellido" class="form-label fw-bold">Apellido Paterno</label>
                        <input type="text" class="form-control" id="InputApellidoP" name="InputApellidoP"
                            aria-describedby="apellidoHelp" placeholder="" required>
                        <div id="apellidoHelp" class="form-text"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3 mt-4">
                        <label for="InputApellidoP" class="form-label fw-bold">Apellido Materno</label>
                        <input type="text" class="form-control" id="InputApellidoM" name="InputApellidoM"
                            aria-describedby="apellidopHelp" placeholder="" required>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="col-6 mb-3 mt-4">
                        <label for="exampleInputTelefono" class="form-label fw-bold">Télefono</label>
                        <input type="number" class="form-control" id="InputTelefono" name="InputTelefono"
                            aria-describedby="telefonoHelp" placeholder="" required>
                        <div id="telefonoHelp" class="form-text"></div>
                    </div>
                </div>
                <div class='row'>
                    <div class="col mb-3 mt-4">

                        <label for="exampleInputEmail1" class="form-label fw-bold">Correo Electrónico</label>
                        <input type="email" class="form-control" id="InputEmail" name="InputEmail"
                            aria-describedby="emailHelp" placeholder="" required>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-6 mb-3 mt-4">
                        <label for="exampleInputPassword" class="form-label fw-bold">Contraseña</label>
                        <input type="password" class="form-control" id="InputPassword" name="InputPassword"
                            aria-describedby="passwordHelp" placeholder="" required>
                        <div id="passwordHelp" class="form-text"></div>
                    </div>
                    <div class="col-6 mb-3 mt-4">
                        <label for="exampleInputEmail1" class="form-label fw-bold">Confirmar contraseña</label>
                        <input type="password" class="form-control" id="InputPasswordConfirm"
                            name="InputPasswordConfirm" aria-describedby="passwordConfirmHelp" placeholder="" required>
                        <div id="passwordConfirmHelp" class="form-text"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" id='btn'>Crear cuenta</button>
                        </div>
                    </div>
                </div>
                <div class="col d-flex justify-content-center">
                    <p class="mt-4">Ya tienes cuenta?<a class='text-decoration-none fw-bold ms-2' href="pages/login.php"
                            id="text">Inicia sesión aquí</a></p>
                </div>




            </div>

        </form>


    </div>
</body>

</html>

<script>
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {




            const password = document.getElementById('InputPassword');
            const passwordConfirm = document.getElementById('InputPasswordConfirm');

            // Limpiamos la validación previa
            passwordConfirm.setCustomValidity('');

            // Validamos coincidencia
            if (password.value !== passwordConfirm.value) {
                passwordConfirm.setCustomValidity("Las contraseñas no coinciden");
            }

            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })

</script>