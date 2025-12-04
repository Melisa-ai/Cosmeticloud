<!DOCTYPE html>
<html lang="en">
<style>
    .container-fluid-superior {
        background: #f7eaf0ff;
        height: 20em;
    }
</style>

<body>
    <?php include('pages/includes/header.php');

    $sentencia = $pdo->prepare("
   SELECT p.*, i.url_imagen, r.calificacion
    FROM cosmeticloud.productos p
    INNER JOIN imagenesproducto i 
        ON p.id_producto = i.fk_producto
	LEFT JOIN reseñas r
		ON r.fk_producto = p.id_producto
    WHERE i.es_principal = 1 AND p.destacado = 1 ;
");
    $sentencia->execute();
    $destacados = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    //obteniendo el id y favorito
    $id_usuario = $_SESSION['usuario']['id'] ?? 0;
    $favoritos_ids = [];

    if ($id_usuario > 0) {
        $stmtFav = $pdo->prepare("SELECT fk_producto FROM favoritos WHERE fk_usuario = ?");
        $stmtFav->execute([$id_usuario]);
        $favoritos_ids = array_column($stmtFav->fetchAll(PDO::FETCH_ASSOC), 'fk_producto');
    }

    ?>
    <script>
        const usuarioLogueado = <?= isset($_SESSION['usuario']['id']) ? 'true' : 'false' ?>;
    </script>

    <div class="container-fluid-superior">
        <div class="row">
            <div class="col d-flex flex-column justify-content-center align-items-center">
                <h1 class="mt-5 fw-bold fst-italic fs-1">Descubre tu Belleza</h1>
                <span class="mt-2 fs-5">Los mejores productos para realzar tu belleza natural</span>
            </div>
        </div>

        <div class="row justify-content-center g-3 mt-2">
            <div class="col-md-3 col-sm-6 mt-3 mb-2">
                <div class="feature-card p-2 bg-white rounded-5 h-100 text-center">
                    <i class="bi bi-star-fill text-warning"></i>
                    <span class="fw-bold">Productos de Alta Calidad</span>
                </div>
            </div>
            <div class="col-md-2 col-sm-3 mt-3 mb-2">
                <div class="feature-card p-2 bg-white rounded-5 h-100 text-center">
                    <i class="bi bi-graph-up-arrow text-success"></i>
                    <span class="fw-bold">Envío Rápido</span>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mt-3 mb-2">
                <div class="feature-card p-2 bg-white rounded-5 h-100 text-center">
                    <i class="bi bi-stars text-danger"></i>
                    <span class="fw-bold">Ofertas Especiales</span>
                </div>
            </div>
        </div>
    </div>
    <main class="container mt-5">
        <div class="d-flex align-items-center mt-4 mb-3">
            <h2 class="fw-bold mb-0 me-4">Productos Destacados</h2>
            <hr class="flex-grow-1 border border-danger border-2 opacity-75">
        </div>
        <div class="row">


            <?php foreach ($destacados as $producto): ?>
                <div class="col-3">
                    <div class="card card-producto text-decoration-none text-dark" style="width: 20rem; overflow: hidden;">
                        <?php
                        $esFavorito = in_array($producto['id_producto'], $favoritos_ids);
                        ?>
                        <button class="btn-favorito <?= $esFavorito ? 'active' : '' ?>" type="button"
                            onclick="toggleFavorito(<?= $producto['id_producto'] ?>, this)">
                            <i class="<?= $esFavorito ? 'bi bi-heart-fill' : 'bi bi-heart' ?>"></i>
                        </button>


                        <?php if ($producto['destacado'] == 1): ?>
                            <div class="badge-destacado">
                                <i class="bi bi-star-fill me-2"></i>Destacado
                            </div>
                        <?php endif; ?>

                        <a href="pages/producto_detalle.php?id=<?= urlencode($producto['id_producto']) ?>">
                            <img src="<?= htmlspecialchars($producto['url_imagen']) ?>" class="card-img-top"
                                alt="<?= htmlspecialchars($producto['nombre']) ?>">
                        </a>

                        <div class="card-body">
                            <span class="marcas"><?= htmlspecialchars($producto['marca']) ?></span>
                            <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>

                            <div class="d-flex align-items-center">
                                <div class="text-warning fs-5">
                                    <?php for ($i = 0; $i < $producto['calificacion']; $i++): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="ms-2 fw-bold">(<?= $producto['calificacion'] ?>)</span>
                            </div>

                            <h3 class="fw-bold">$<?= number_format($producto['precio'], 2) ?></h3>

                            <div class="d-flex justify-content-between align-items-center">
                                <p class="cantidad-stock text-success">
                                    Stock: <?= $producto['cantidad_stock'] ?>
                                </p>
                                <button type="button" id="btn-tono">
                                    <?= htmlspecialchars($producto['tono']) ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>


        </div>

        <div class="container-fluid mt-5 py-5" style="background: linear-gradient(135deg, #ff6b9d 0%, #c239b3 100%);">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center text-white mb-4">
                        <h2 class="fw-bold fs-1">¿Por qué elegir CosmetiCloud Beauty?</h2>
                        <p class="fs-5">Calidad, variedad y los mejores precios en productos de maquillaje</p>
                    </div>
                </div>

                <div class="row justify-content-center g-4 mt-3">
                    <!-- Productos Originales -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100"
                            style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                            <div class="card-body text-center text-white p-4">
                                <div class="mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="currentColor"
                                        class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                        <path
                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                    </svg>
                                </div>
                                <h4 class="fw-bold mb-3">Productos Originales</h4>
                                <p class="mb-0">Garantía de autenticidad en todos nuestros productos</p>
                            </div>
                        </div>
                    </div>

                    <!-- Envío Rápido -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100"
                            style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                            <div class="card-body text-center text-white p-4">
                                <div class="mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="currentColor"
                                        class="bi bi-truck text-warning" viewBox="0 0 16 16">
                                        <path
                                            d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5zm1.294 7.456A2 2 0 0 1 4.732 11h5.536a2 2 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456M12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2" />
                                    </svg>
                                </div>
                                <h4 class="fw-bold mb-3">Envío Rápido</h4>
                                <p class="mb-0">Recibe tus productos en tiempo récord</p>
                            </div>
                        </div>
                    </div>

                    <!-- Ofertas Exclusivas -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100"
                            style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                            <div class="card-body text-center text-white p-4">
                                <div class="mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="currentColor"
                                        class="bi bi-heart-fill text-danger" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                    </svg>
                                </div>
                                <h4 class="fw-bold mb-3">Ofertas Exclusivas</h4>
                                <p class="mb-0">Descuentos y promociones especiales</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </main>


</body>

</html>

<script>
    function toggleFavorito(idProducto, boton) {
        if (!usuarioLogueado) {
            alert("Debes iniciar sesión para agregar productos a favoritos");
            return;
        }

        const esFavorito = boton.classList.contains("active");
        const icono = boton.querySelector("i");
        const url = esFavorito ? "eliminar_favorito.php" : "agregar_favoritos.php";

        fetch(url, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id_producto: idProducto })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    boton.classList.toggle("active");
                    icono.className = esFavorito ? "bi bi-heart" : "bi bi-heart-fill";
                } else {
                    alert(data.message || "Error al actualizar favoritos");
                }
            })
            .catch(err => {
                console.error(err);
                alert("Error al actualizar favoritos");
            });
    }
</script>