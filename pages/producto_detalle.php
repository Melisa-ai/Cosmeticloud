<?php
require_once '../config/conexion.php'; // ajusta la ruta si está en otra carpeta
//if (!isset($_GET['id'])) {
//  header('Location: productos.php');
//exit();
//}

include('includes/header.php');



$id_usuario = $_SESSION["usuario"]["id"] ?? 0;

$id = intval($_GET['id']);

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
//obtener rese{as de }producto

$sen = $pdo->prepare('SELECT * FROM reseñas WHERE fk_producto = ?');
$sen->execute([$id]);

$reseñas = $sen->fetchAll(PDO::FETCH_ASSOC);




// Obtener datos del producto
$stmt = $pdo->prepare("SELECT * FROM Productos WHERE id_producto = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

$categoriaBuscar = $producto['fk_categoria'];

//Obtener productos relacionados
$consulta = $pdo->prepare(" SELECT 
        p.id_producto,
        p.nombre,
        p.descripcion,
        p.precio,
        p.marca,
        p.cantidad_stock,
        p.tono,
        p.fk_categoria,
        p.destacado,
        COALESCE(
            (SELECT url_imagen 
             FROM ImagenesProducto 
             WHERE fk_producto = p.id_producto 
             ORDER BY es_principal DESC, orden ASC 
             LIMIT 1),
            'imagenes/default.png'
        ) AS url_imagen
    FROM productos p
    WHERE p.fk_categoria = ? 
    AND p.id_producto != ?
    AND p.activo = 1
    LIMIT 6 ");
$consulta->execute([$categoriaBuscar, $id]);
$productosRelacionados = $consulta->fetchAll(PDO::FETCH_ASSOC);




// Verificar si el producto está en favoritos
$esFavorito = false;
if (isset($_SESSION['usuario']['id'])) {
    $id_usuario = $_SESSION['usuario']['id'];

    $stmtFav = $pdo->prepare("SELECT id_favorito FROM Favoritos WHERE fk_usuario = ? AND fk_producto = ?");
    $stmtFav->execute([$id_usuario, $id]);
    $esFavorito = $stmtFav->fetch() ? true : false;
}


if (!$producto) {
    die('Producto no encontrado.');
}

// Obtener las imágenes del producto
$stmtImgs = $pdo->prepare("SELECT url_imagen FROM ImagenesProducto WHERE fk_producto = ? ORDER BY orden ASC");
$stmtImgs->execute([$id]);
$imagenes = $stmtImgs->fetchAll(PDO::FETCH_COLUMN);
?>

<style>
    .reseñasProductoDetalle {
        font-size: 0.9em;
        color: #6a6a6aff;
    }

    #containerDescripcion {
        background-color: #f5f5f5ff;
        /*#f5f5f5ff */
    }

    .stockDescripcion {
        color: #006c38ff;
    }

    .especificacionesProducto {
        font-size: 1em;
        color: #6a6a6aff;
    }

    /*Contenedor de reseñas */
    #containerReseñas {
        background-color: #f5f5f5ff;
        /*#f5f5f5ff */
    }

    /*Boton Favorito */
    .btn-favoritoProducto {
        /* position: absolute;
        top: 245px;
        right: 10px;*/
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

    .btn-favoritoProducto i {
        font-size: 1.3rem;
        color: #555;
        transition: color 0.3s ease;
    }

    .btn-favoritoProducto.active i {
        color: #e91e63;
    }

    /*Carrusel de imagenes*/
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: #555;
        border-radius: 50%;
        padding: 15px;
    }

    .carousel-control-prev {
        left: 15px;
    }

    .carousel-control-next {
        right: 15px;
    }

    #carouselProducto img {
        width: 100%;
        height: 650px;
        object-fit: contain;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
    }
</style>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-7">
            <?php if (!empty($alertMsg)): ?>
                <div class="alert <?php echo $alertClass; ?> w-100 text-center" id="alerta-mensaje">
                    <?php echo $alertMsg; ?>
                </div>
            <?php endif; ?>
            <div id="carouselProducto" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($imagenes as $index => $img): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100 rounded"
                                alt="Imagen del producto">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" id="siguiente"></span>
                </button>
            </div>
        </div>

        <div class="col-md-5">
            <div class="row">
                <div class="col-5 d-flex justify-content-start">
                    <span class="marcas"><?= htmlspecialchars($producto['marca']) ?></span>
                </div>
                <div class="col d-flex justify-content-end">
                    <!--Boton Favorito-->
                    <button class="btn-favoritoProducto <?= $esFavorito ? 'active' : '' ?>" type="button"
                        onclick="toggleFavorito(<?= $producto['id_producto'] ?>, this)">
                        <i class="bi <?= $esFavorito ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                    </button>

                </div>
            </div>


            <h4 class="fw-bold mt-1"><?= htmlspecialchars($producto['nombre']) ?></h4>
            <div class="d-flex align-items-center mt-3">
                <div class="text-warning fs-5">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
                <span class="reseñasProductoDetalle ms-2">(1 reseñas)</span>
            </div>
            <h4 class="fw-bold mt-2">$<?= number_format($producto['precio'], 2) ?></h4>
            <div class="container-sm rounded-2 mt-4" id="containerDescripcion">
                <p class="mx-3"><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
                <div class="d-flex justify-content-around">
                    <div class="col-3">
                        <span class="fw-semibold">Tono:</span>
                        <span class="fs-6"><?= htmlspecialchars($producto['tono']) ?></span>
                    </div>

                    <div class="col-3">
                        <span class="fw-semibold">Acabado:</span>
                        <span class="fs-6"><?= htmlspecialchars($producto['acabado']) ?></span>
                    </div>
                </div>
                <div class="d-flex justify-content-around mt-2 mb-3">
                    <div class="col-3 mb-2">
                        <span class="fw-semibold">Textura:</span>
                        <span class="fs-6"><?= htmlspecialchars($producto['textura']) ?></span>
                    </div>

                    <div class="col-3 mb-2">
                        <span class="fw-semibold">Stock:</span>
                        <span class="stockDescripcion fs-6"><?= htmlspecialchars($producto['cantidad_stock']) ?>
                            disponibles</span>
                    </div>
                </div>
            </div>
            <h5 class="fs-6 mt-2">Especificaciones</h5>
            <p class="especificacionesProducto"><?= htmlspecialchars($producto['especificaciones']) ?></p>
            <div class="row">
                <div class="col-4 mt-3">
                    <div class="botonCounter-container">
                        <div class="d-flex align-items-center border">
                            <button class="btn btn-light rounded-0 px-3 py-2" id="decremento-btn">
                                <span class="fw-bold">-</span>
                            </button>
                            <div class="btonCounter-display flex-grow-1 text-center px-3 py-2" id="contador_valor">
                                1
                            </div>
                            <button class="btn btn-light rounded-0 px-3 py-2" id="incremento-btn">
                                <span class="fw-bold">+</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col mt-3">

                    <button type="button" id="agregarProducto" class="btn btn-danger w-100 p-2 btn-agregar-carrito"
                        data-id="<?= $producto['id_producto'] ?>"
                        data-nombre="<?= htmlspecialchars($producto['nombre']) ?>"
                        data-precio="<?= $producto['precio'] ?>" data-imagen="<?= htmlspecialchars($imagenes[0]) ?>">
                        <i class="bi bi-cart me-2"></i>Agregar al carrito
                    </button>

                </div>
            </div>
            <hr>
            <h5 class="fs-6">Reseñas de clientes</h5>
            <div class="container">

                <form action="../controllers/usuarios/productos/agregar_reseña.php" method="POST"
                    class="d-flex flex-column align-items-center gap-2 w-100">
                    <h3 class="form-label">Agregar reseña</h3>
                    <textarea class="form-control" name="resena" id="resena" rows="3"
                        placeholder="Redacta tu reseña aqui"></textarea>
                    <input type="hidden" id="id_usuario" name="id_usuario"
                        value="<?php echo htmlspecialchars($id_usuario) ?>">
                    <input type="hidden" id="id_producto" name="id_producto"
                        value="<?php echo htmlspecialchars($id) ?>">
                    <div class="container">
                        <label for="calificacion" class="form-label">Calificación</label>
                        <select id="calificacion" class="form-select" name="calificacion">
                            <option value="">Seleccione...</option>
                            <option value="1">1 - Muy malo</option>
                            <option value="2">2 - Malo</option>
                            <option value="3">3 - Regular</option>
                            <option value="4">4 - Bueno</option>
                            <option value="5">5 - Excelente</option>
                        </select>
                    </div>

                    <button type="submit" class=" btn btn-danger w-50 p-2">Enviar</button>
                </form>
            </div>
            <div class="container" id="containerDescripcion">
                <?php foreach ($reseñas as $item): ?>
                    <div class="container-sm rounded-2 mt-3 p-2 border">

                        <!-- Estrellas -->
                        <div class="d-flex align-items-center mt-2">
                            <div class="text-warning fs-6">
                                <?php
                                $estrellas = (int) $item['calificacion'];
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $estrellas) {
                                        echo '<i class="bi bi-star-fill"></i>';
                                    } else {
                                        echo '<i class="bi bi-star"></i>';
                                    }
                                }
                                ?>
                            </div>
                        </div>

                        <!-- Texto de la reseña -->
                        <span class="reseñasProductoDetalle">
                            <?= htmlspecialchars($item['reseña']) ?>
                        </span>

                    </div>
                <?php endforeach; ?>

            </div>


            <!---->


        </div>
    </div>

    <hr class="flex-grow-1 border border-secondary border-2 opacity-40">

    <h2 class="fw-bold mb-0 me-4 text-center">Productos Relacionados</h2>
    <div class="row">

        <?php
        foreach ($productosRelacionados as $relacionado):
            // Verificar si este producto relacionado está en favoritos
            $esFavoritoRelacionado = false;
            if (isset($_SESSION['usuario']['id'])) {
                $stmtFavRel = $pdo->prepare("SELECT id_favorito FROM Favoritos WHERE fk_usuario = ? AND fk_producto = ?");
                $stmtFavRel->execute([$_SESSION['usuario']['id'], $relacionado['id_producto']]);
                $esFavoritoRelacionado = $stmtFavRel->fetch() ? true : false;
            }
            ?>

            <div class="col-3">
                <div class="card card-producto text-decoration-none text-dark" style="width: 20rem; overflow: hidden;">
                    <button class="btn-favorito <?= $esFavoritoRelacionado ? 'active' : '' ?>" type="button"
                        onclick="toggleFavorito(<?= $relacionado['id_producto'] ?>, this)">
                        <i class="<?= $esFavoritoRelacionado ? 'bi bi-heart-fill ' : 'bi bi-heart' ?>"></i>
                    </button>
                    <!--<div class="badge-destacado"><i class="bi bi-star-fill me-2"></i>Destacado</div>-->
                    <img src="<?= htmlspecialchars($relacionado['url_imagen']) ?>" class="card-img-top"
                        alt="<?= htmlspecialchars($relacionado['nombre']) ?>">
                    <div class="card-body">
                        <span class="marcas"><?= htmlspecialchars($relacionado['marca']) ?></span>
                        <h5 class="card-title"><?= htmlspecialchars($relacionado['nombre']) ?></h5>
                        <div class="d-flex align-items-center">
                            <div class="text-warning fs-5">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <span class="ms-2 fw-bold">(5)</span>
                        </div>
                        <h3 class="fw-bold">$<?= htmlspecialchars($relacionado['precio']) ?></h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="cantidad-stock text-success">Stock:
                                <?= htmlspecialchars($relacionado['cantidad_stock']) ?>
                            </p>
                            <button type="button" class=""
                                id="btn-tono"><?= htmlspecialchars($relacionado['tono']) ?></button>
                        </div>
                        <div class="d-grid">
                            <button type="button" class="btn btn-danger btn-agregar-carrito"
                                data-id="<?= $relacionado['id_producto'] ?>"
                                data-nombre="<?= htmlspecialchars($relacionado['nombre']) ?>"
                                data-precio="<?= $relacionado['precio'] ?>" data-imagen="<?= $relacionado['url_imagen'] ?>">
                                <i class="bi bi-cart"></i>Agregar al carrito
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>

<script>


    const usuarioLogueado = <?= isset($_SESSION['usuario']['id']) ? 'true' : 'false' ?>;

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
        });

        // Decremento (mínimo 1)
        btnDecremento.addEventListener("click", () => {
            if (cantidad > 1) {
                cantidad--;
                displayValor.textContent = cantidad;
            }
        });

    });
    // BTON AÑADIR A FAVORITOS
    function toggleFavorito(idProducto, boton) {
        const usuarioLogueado = <?= isset($_SESSION['usuario']['id']) ? 'true' : 'false' ?>;

        if (!usuarioLogueado) {
            alert('Debes iniciar sesión para agregar favoritos');
            //window.location.href = '../login.php';
            return;
        }

        const esFavorito = boton.classList.contains('active');
        const icono = boton.querySelector('i');

        // Archivo correcto según acción
        const url = esFavorito
            ? 'eliminar_favorito.php'
            : 'agregar_favoritos.php';

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_producto: idProducto })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {

                    // actualizar estado visual
                    boton.classList.toggle('active');
                    icono.className = esFavorito ? 'bi bi-heart' : 'bi bi-heart-fill';

                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error al conectar con el servidor.');
            });
    }
</script>



<script>

    // Esperar a que el documento cargue
    document.addEventListener("DOMContentLoaded", function () {
        const alerta = document.getElementById("alerta-mensaje");

        if (alerta) {
            setTimeout(() => {
                alerta.style.transition = "opacity 0.5s ease";
                alerta.style.opacity = "0";

                // Remover del DOM después de desvanecerse
                setTimeout(() => alerta.remove(), 500);
            }, 5000); // 5 segundos
        }
    });


    document.addEventListener("DOMContentLoaded", function () {

        // Obtener o crear carrito
        let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

        // Seleccionar TODOS los botones con la clase
        const botones = document.querySelectorAll(".btn-agregar-carrito");

        botones.forEach(boton => {
            boton.addEventListener("click", function () {


                // 🔒 Validación: si no está logueado → impedir agregar
                if (!usuarioLogueado) {
                    alert("Debes iniciar sesión para agregar al carrito");
                    //window.location.href = "/CosmetiCloud/pages/login.php";
                    return;
                }



                // Verificar si existe el contador (producto principal)
                const contadorElement = document.getElementById("contador_valor");
                const cantidadFinal = contadorElement ? parseInt(contadorElement.textContent) : 1;

                const producto = {
                    id: this.dataset.id,
                    nombre: this.dataset.nombre,
                    precio: parseFloat(this.dataset.precio),
                    imagen: this.dataset.imagen,
                    cantidad: cantidadFinal
                };

                agregarAlCarrito(producto);
            });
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