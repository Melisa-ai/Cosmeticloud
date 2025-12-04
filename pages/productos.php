<?php include('includes/header.php'); ?>
<script>
    const usuarioLogueado = <?= isset($_SESSION['usuario']['id']) ? 'true' : 'false' ?>;
</script>


<style>
    .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .form-control {
        border-radius: 0 8px 8px 0;
    }

    .dropdown-menu {
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
    }

    .dropdown-toggle {
        border: 1px solid #060606ff;
        border-radius: 8px;
    }

    .sidebar-filtros {
        border-radius: 16px;
        height: 100%;
    }

    .sidebar-filtros h6 {
        color: #111;
    }

    .sidebar-filtros .nav-link {
        color: #000;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .sidebar-filtros .nav-link:hover {
        background-color: #f3f3f3;
        color: #000;
    }

    .sidebar-filtros .nav-link.active {
        background-color: #ffe4ef;
        color: #e91e63;
        font-weight: 600;
    }

    .rangoHeader {
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 15px;
    }

    .form-range {
        width: 100%;
        height: 8px;
    }

    .form-range::-webkit-slider-thumb {
        background-color: #0d6efd;
        border: 0;
        height: 20px;
        width: 20px;
        border-radius: 50%;
        cursor: pointer;
    }

    .form-range::-moz-range-thumb {
        background-color: #0d6efd;
        border: 0;
        height: 20px;
        width: 20px;
        border-radius: 50%;
        cursor: pointer;
    }

    .form-range::-webkit-slider-track {
        background-color: #dee2e6;
        height: 8px;
        border-radius: 4px;
    }

    .form-range::-moz-range-track {
        background-color: #dee2e6;
        height: 8px;
        border-radius: 4px;
        border: 0;
    }

    #precioActual {
        font-size: 14px;
        color: #0d6efd;
        font-weight: 600;
        text-align: center;
        margin-top: 10px;
    }
</style>

<?php
// Capturar todos los filtros desde la URL
$busqueda = $_GET['buscar'] ?? '';
$categoria_filtro = $_GET['categoria'] ?? '';
$marca_filtro = $_GET['marca'] ?? '';
$precio_max = $_GET['precio'] ?? 900;
$orden = $_GET['orden'] ?? 'destacados';

// Obtener categorías para el sidebar
$consulta_categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC");
$categorias = $consulta_categorias->fetchAll(PDO::FETCH_ASSOC);

// Obtener marcas únicas para el sidebar
$consulta_marcas = $pdo->query("SELECT DISTINCT marca FROM Productos WHERE activo = 1 AND marca IS NOT NULL ORDER BY marca ASC");
$marcas = $consulta_marcas->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container-fluid mx-5 mt-5">
    <h2 class="fw-bold mb-0 me-4 mb-2">Nuestros Productos</h2>
    <span class="marcas">Descubre nuestra colección completa de maquillaje de alta calidad</span>

    <div class="container-fluid mt-3">
        <form method="GET" action="" class="d-flex justify-content-start align-items-center" role="search"
            id="formFiltros">
            <div class="input-group" style="width: 980px;">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input class="form-control border-start-0" type="search" name="buscar"
                    placeholder="Buscar productos, marcas..." value="<?= htmlspecialchars($busqueda) ?>"
                    aria-label="Buscar" />
            </div>

            <!-- Inputs ocultos para mantener los filtros -->
            <input type="hidden" name="categoria" value="<?= htmlspecialchars($categoria_filtro) ?>">
            <input type="hidden" name="marca" value="<?= htmlspecialchars($marca_filtro) ?>">
            <input type="hidden" name="precio" value="<?= htmlspecialchars($precio_max) ?>">

            <div class="dropdown ms-3">
                <button class="btn btn-light dropdown-toggle" type="button" id="dropdownOrden" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <?php
                    switch ($orden) {
                        case 'precio_asc':
                            echo 'Precio: Menor a Mayor';
                            break;
                        case 'precio_desc':
                            echo 'Precio: Mayor a Menor';
                            break;
                        case 'nombre_asc':
                            echo 'Nombre A-Z';
                            break;
                        default:
                            echo 'Destacados';
                    }
                    ?>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownOrden">
                    <li><a class="dropdown-item" href="#" onclick="setOrden('destacados')">Destacados</a></li>
                    <li><a class="dropdown-item" href="#" onclick="setOrden('precio_asc')">Precio: Menor a Mayor</a>
                    </li>
                    <li><a class="dropdown-item" href="#" onclick="setOrden('precio_desc')">Precio: Mayor a Menor</a>
                    </li>
                    <li><a class="dropdown-item" href="#" onclick="setOrden('nombre_asc')">Nombre A-Z</a></li>
                </ul>
            </div>
            <input type="hidden" name="orden" id="inputOrden" value="<?= htmlspecialchars($orden) ?>">
        </form>
    </div>

    <div class="row">
        <aside class="col-md-3 col-lg-2 bg-white shadow-sm rounded-3 p-3 sidebar-filtros">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Filtros</h6>
                <?php if ($busqueda || $categoria_filtro || $marca_filtro || $precio_max < 900): ?>
                    <a href="productos.php" class="btn btn-sm btn-outline-danger">Limpiar</a>
                <?php endif; ?>
            </div>

            <!-- FILTRO CATEGORÍAS -->
            <div class="mb-4">
                <h6 class="fw-semibold text-secondary mb-2">Categorías</h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= empty($categoria_filtro) ? 'active' : '' ?>"
                            href="?<?= http_build_query(array_merge($_GET, ['categoria' => ''])) ?>">
                            Todas
                        </a>
                    </li>
                    <?php foreach ($categorias as $cat): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $categoria_filtro == $cat['id_categoria'] ? 'active' : '' ?>"
                                href="?<?= http_build_query(array_merge($_GET, ['categoria' => $cat['id_categoria']])) ?>">
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- FILTRO MARCAS -->
            <div class="mb-4">
                <h6 class="fw-semibold text-secondary mb-2">Marcas</h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= empty($marca_filtro) ? 'active' : '' ?>"
                            href="?<?= http_build_query(array_merge($_GET, ['marca' => ''])) ?>">
                            Todas
                        </a>
                    </li>
                    <?php foreach ($marcas as $marca): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $marca_filtro == $marca['marca'] ? 'active' : '' ?>"
                                href="?<?= http_build_query(array_merge($_GET, ['marca' => $marca['marca']])) ?>">
                                <?= htmlspecialchars($marca['marca']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- FILTRO RANGO DE PRECIO -->
            <div>
                <h6 class="rangoHeader">Rango de Precio</h6>
                <input type="range" class="form-range" id="priceRange" min="0" max="900" value="<?= $precio_max ?>"
                    step="10">
                <div id="precioActual">Hasta: $<?= number_format($precio_max, 2) ?></div>
                <div class="precio d-flex justify-content-between mt-2">
                    <span>$0</span>
                    <span>$900</span>
                </div>
            </div>
        </aside>

        <div class="col-9">
            <div class="row">
                <?php
                $id_usuario = $_SESSION['usuario']['id'] ?? 0;

                try {
                    // Construir la consulta SQL con filtros dinámicos
                    $sql = "SELECT 
                                p.id_producto,
                                p.nombre,
                                p.descripcion,
                                p.precio,
                                p.marca,
                                p.stock_minimo,
                                p.tono,
                                p.fk_categoria,
                                COALESCE(
                                    (SELECT url_imagen 
                                    FROM ImagenesProducto 
                                    WHERE fk_producto = p.id_producto 
                                    ORDER BY es_principal DESC, orden ASC 
                                    LIMIT 1),
                                    'imagenes/default.png'
                                ) AS url_imagen
                            FROM Productos p
                            WHERE p.activo = 1";

                    $params = [];

                    // Filtro de búsqueda por nombre o marca
                    if (!empty($busqueda)) {
                        $sql .= " AND (p.nombre LIKE :busqueda OR p.marca LIKE :busqueda OR p.descripcion LIKE :busqueda)";
                        $params[':busqueda'] = '%' . $busqueda . '%';
                    }

                    // Filtro por categoría
                    if (!empty($categoria_filtro)) {
                        $sql .= " AND p.fk_categoria = :categoria";
                        $params[':categoria'] = $categoria_filtro;
                    }

                    // Filtro por marca
                    if (!empty($marca_filtro)) {
                        $sql .= " AND p.marca = :marca";
                        $params[':marca'] = $marca_filtro;
                    }

                    // Filtro por precio máximo
                    if (!empty($precio_max)) {
                        $sql .= " AND p.precio <= :precio_max";
                        $params[':precio_max'] = $precio_max;
                    }

                    // Ordenamiento
                    switch ($orden) {
                        case 'precio_asc':
                            $sql .= " ORDER BY p.precio ASC";
                            break;
                        case 'precio_desc':
                            $sql .= " ORDER BY p.precio DESC";
                            break;
                        case 'nombre_asc':
                            $sql .= " ORDER BY p.nombre ASC";
                            break;
                        default:
                            $sql .= " ORDER BY p.id_producto DESC";
                    }

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Obtener favoritos del usuario
                    $favoritos_ids = [];
                    if ($id_usuario > 0) {
                        $stmt_fav = $pdo->prepare("SELECT fk_producto FROM favoritos WHERE fk_usuario = ?");
                        $stmt_fav->execute([$id_usuario]);
                        $favoritos_ids = array_column($stmt_fav->fetchAll(PDO::FETCH_ASSOC), 'fk_producto');
                    }

                } catch (PDOException $e) {
                    die('Error: ' . $e->getMessage());
                }
                ?>

                <?php if (count($productos) > 0): ?>
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <?php foreach ($productos as $producto):
                            $esFavorito = in_array($producto['id_producto'], $favoritos_ids);
                            ?>
                            <div class="col">
                                <div class="card card-producto text-decoration-none text-dark">
                                    <a href="producto_detalle.php?id=<?= urlencode($producto['id_producto']) ?>">
                                        <div class="badge-destacado"><i class="bi bi-star-fill me-2"></i>Destacado</div>
                                        <img src="<?= htmlspecialchars($producto['url_imagen']) ?>" class="card-img-top"
                                            alt="<?= htmlspecialchars($producto['nombre']) ?>">
                                    </a>

                                    <div class="card-body">
                                        <span class="marcas"><?= htmlspecialchars($producto['marca']) ?></span>
                                        <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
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
                                        <p class="fw-bold">$<?= number_format($producto['precio'], 2) ?></p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <p class="cantidad-stock text-success">Stock:
                                                <?= htmlspecialchars($producto['stock_minimo']) ?>
                                            </p>
                                            <button type="button" class="mb-3"
                                                id="btn-tono"><?= htmlspecialchars($producto['tono']) ?></button>
                                        </div>
                                    </div>

                                    <div class="card-footer bg-white border-0">
                                        <button class="btn-favorito <?= $esFavorito ? 'active' : '' ?>" type="button"
                                            data-producto-id="<?= $producto['id_producto'] ?>"
                                            onclick="toggleFavorito(<?= $producto['id_producto'] ?>, this)">
                                            <i class="<?= $esFavorito ? 'bi bi-heart-fill' : 'bi bi-heart' ?>"></i>
                                        </button>

                                        <div class="d-grid">
                                            <button type="button" class="btn btn-danger btn-agregar-carrito"
                                                data-id="<?= $producto['id_producto'] ?>"
                                                data-nombre="<?= htmlspecialchars($producto['nombre']) ?>"
                                                data-precio="<?= $producto['precio'] ?>"
                                                data-imagen="<?= $producto['url_imagen'] ?>">
                                                <i class="bi bi-cart"></i> Agregar al carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center mt-4">
                        <i class="bi bi-search fs-1"></i>
                        <h4 class="mt-3">No se encontraron productos</h4>
                        <p>Intenta ajustar los filtros o realiza una nueva búsqueda</p>
                        <a href="productos.php" class="btn btn-primary">Ver todos los productos</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
    // Función para cambiar el orden
    function setOrden(orden) {
        document.getElementById('inputOrden').value = orden;
        document.getElementById('formFiltros').submit();
    }

    // Rango de precio en tiempo real
    const priceRange = document.getElementById('priceRange');
    const precioActual = document.getElementById('precioActual');

    priceRange.addEventListener('input', function () {
        const valor = this.value;
        precioActual.textContent = `Hasta: $${parseFloat(valor).toFixed(2)}`;
    });

    // Aplicar filtro de precio al soltar el slider
    priceRange.addEventListener('change', function () {
        const formFiltros = document.getElementById('formFiltros');
        const inputPrecio = formFiltros.querySelector('input[name="precio"]');
        inputPrecio.value = this.value;
        formFiltros.submit();
    });

    // AÑADIR AL CARRITO
    document.addEventListener("DOMContentLoaded", function () {
        let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

        document.querySelectorAll(".btn-agregar-carrito").forEach(btn => {
            btn.addEventListener("click", function () {

                // 🔒 Validación: si no está logueado → impedir agregar
                if (!usuarioLogueado) {
                    alert("Debes iniciar sesión para agregar al carrito");
                    //window.location.href = "/CosmetiCloud/pages/login.php";
                    return;
                }

                const producto = {
                    id: this.dataset.id,
                    nombre: this.dataset.nombre,
                    precio: parseFloat(this.dataset.precio),
                    imagen: this.dataset.imagen,
                    cantidad: 1
                };

                agregarAlCarrito(producto);
            });
        });

        function agregarAlCarrito(producto) {
            const index = carrito.findIndex(item => item.id == producto.id);

            if (index >= 0) {
                carrito[index].cantidad += 1;
            } else {
                carrito.push(producto);
            }

            localStorage.setItem("carrito", JSON.stringify(carrito));
            alert("Producto agregado al carrito");
        }
    });


    // Toggle favorito
    function toggleFavorito(idProducto, boton) {
        const usuarioLogueado = <?= $id_usuario > 0 ? 'true' : 'false' ?>;

        if (!usuarioLogueado) {
            alert('Debes iniciar sesión para agregar productos a favoritos');
            //window.location.href = 'login.php';
            return;
        }

        const esFavorito = boton.classList.contains('active');
        const icono = boton.querySelector('i');
        const url = esFavorito ? 'eliminar_favorito.php' : 'agregar_favoritos.php';

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_producto: idProducto })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    boton.classList.toggle('active');
                    icono.className = esFavorito ? 'bi bi-heart' : 'bi bi-heart-fill';
                } else {
                    alert(data.message || 'Error al actualizar favoritos');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar favoritos');
            });
    }
</script>

<?php include('includes/footer.php'); ?>