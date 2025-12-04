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
</head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cosmeticloud</title>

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
    <?php if (!empty($errorMsg)): ?>
        <?php
        // Si el mensaje contiene la palabra "error" o "incorrecto" => rojo, si no => verde
        $alertClass = (stripos($errorMsg, 'error') !== false || stripos($errorMsg, 'incorrecto') !== false)
            ? 'alert-danger'
            : 'alert-success';
        ?>
        <div class="alert <?php echo $alertClass; ?> w-100 text-center">
            <?php echo htmlspecialchars($errorMsg); ?>
        </div>
    <?php endif; ?>

    <div class="container d-flex justify-content-center align-items-center h-100 ">

        <form action="controllers/auth/autenticacion_usaurio.php" method="POST"
            class="form mt-5 rounded-4 p-4 needs-validation" novalidate id='form'>
            <div class="row">
                <div class="col d-flex justify-content-center">
                    <span class='d-flex justify-content-center align-items-center login-icono rounded-circle '>
                        <i class="bi bi-box-arrow-in-right fs-2 "></i>
                    </span>

                </div>
            </div>
            <h1 class="d-flex justify-content-center">Iniciar sesion</h1>
            <span class="d-flex justify-content-center">Bienvenido a Cosmeticloud</span>
            <div class="mb-3 mt-4">
                <label for="exampleInputEmail1" class="form-label fw-bold">Email address</label>
                <input type="email" class="form-control" id="InputEmail" name="InputEmail" aria-describedby="emailHelp"
                    placeholder="tu@email.com" required>
                <div id="emailHelp" class="form-text"></div>
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label fw-bold">Contraseña</label>
                <input type="password" class="form-control" id="InputPassword" name='InputPassword'
                    aria-describedby="passwordHelp" placeholder="********" required>
                <div id="passwordHelp" class="form-text"></div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary" id='btn'>Iniciar sesion</button>
            </div>
            <div class="col d-flex justify-content-center">
                <p class="mt-4">¿No tienes cuenta?<a class='text-decoration-none fw-bold ms-2' href="registrate.php"
                        id="text">Registrate aqui</a></p>
            </div>

        </form>

    </div>
</body>

</html>

<script>


    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })






</script>