<style>
    .empty-favorites {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-favorites i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .btn-remove-favorite {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border: none;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        transition: all 0.3s;
        z-index: 10;
    }

    .btn-remove-favorite:hover {
        background: #ff66b2;
        color: white;
        transform: scale(1.1);
    }

    .card-producto {
        position: relative;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card-producto:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
</style>

<?php

//include __DIR__ . '/../includes/header.php';
//include __DIR__ . '/../config/conexion.php';

include('includes/header.php');
include '../config/conexion.php';

// Verificar que el usuario esté logueado


$id_usuario = $_SESSION['usuario']['id'];

// Obtener favoritos del usuario
try {
    $stmt = $pdo->prepare("
        SELECT 
            f.id_favorito,
            p.id_producto,
            p.nombre,
            p.descripcion,
            p.precio_venta as precio,
            p.marca,
            p.cantidad_stock,
            p.stock_minimo,
            p.tono,
            p.destacado,
            c.nombre as categoria_nombre,
            COALESCE(AVG(r.calificacion), 0) as calificacion_promedio,
            COUNT(DISTINCT r.id_reseña) as total_reseñas,
            COALESCE(
                (SELECT url_imagen 
                FROM ImagenesProducto 
                WHERE fk_producto = p.id_producto 
                ORDER BY es_principal DESC, orden ASC 
                LIMIT 1),
                'imagenes/default.png'
            ) AS url_imagen
        FROM Favoritos f
        INNER JOIN Productos p ON f.fk_producto = p.id_producto
        LEFT JOIN Categorias c ON p.fk_categoria = c.id_categoria
        LEFT JOIN Reseñas r ON p.id_producto = r.fk_producto
        WHERE f.fk_usuario = :id_usuario
        AND p.activo = 1
        GROUP BY f.id_favorito, p.id_producto
    ");

    $stmt->execute([':id_usuario' => $id_usuario]);
    $favoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die('Error: ' . $e->getMessage());
}
?>


<main class="container-fluid mx-5 mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h3 class="fw-bold mb-0">Mis Favoritos</h3>
            <span class="marcas"><?= count($favoritos) ?> producto<?= count($favoritos) != 1 ? 's' : '' ?>
                favorito<?= count($favoritos) != 1 ? 's' : '' ?></span>
        </div>

        <?php if (count($favoritos) > 0): ?>
            <button type="button" class="btn btn-outline-danger me-5" onclick="limpiarTodosFavoritos()">
                <i class="bi bi-trash"></i> Limpiar todo
            </button>
        <?php endif; ?>
    </div>

    <?php if (count($favoritos) > 0): ?>
        <!--row row-cols-1 row-cols-md-3 g-4 mt-3-->
        <div class="row row-cols-1 row-cols-md-3 g-4 mt-3 mb-2 me-5">
            <?php foreach ($favoritos as $producto): ?>
                <div class="col" id="favorito-<?= $producto['id_producto'] ?>">
                    <div class="card card-producto text-decoration-none text-dark">
                        <!-- Botón para eliminar de favoritos -->
                        <button class="btn-remove-favorite" onclick="eliminarDeFavoritos(<?= $producto['id_producto'] ?>)"
                            title="Eliminar de favoritos">
                            <i class="bi bi-x-lg"></i>
                        </button>

                        <a href="producto_detalle.php?id=<?= urlencode($producto['id_producto']) ?>">
                            <?php if ($producto['destacado']): ?>
                                <div class="badge-destacado">
                                    <i class="bi bi-star-fill me-2"></i>Destacado
                                </div>
                            <?php endif; ?>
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
                                    <?= htmlspecialchars(string: $producto['stock_minimo']) ?>
                                </p>
                                <button type="button" class="mb-3"
                                    id="btn-tono"><?= htmlspecialchars($producto['tono']) ?></button>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0">
                            <div class="d-grid">
                                <button type="button" class="btn btn-danger"
                                    onclick="agregarAlCarrito(<?= $producto['id_producto'] ?>)" <?= $producto['cantidad_stock'] <= 0 ? 'disabled' : '' ?>>
                                    <i class="bi bi-cart"></i>
                                    <?= $producto['cantidad_stock'] > 0 ? 'Agregar al carrito' : 'Agotado' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Estado vacío -->
        <div class="empty-favorites">
            <i class="bi bi-heart"></i>
            <h4>No tienes productos favoritos</h4>
            <p class="text-muted">Explora nuestro catálogo y guarda tus productos favoritos aquí</p>
            <a href="productos.php" class="btn btn-danger mt-3">
                <i class="bi bi-search"></i> Explorar productos
            </a>
        </div>
    <?php endif; ?>
</main>

<script>
    // Eliminar un producto de favoritos
    function eliminarDeFavoritos(idProducto) {
        if (!confirm('¿Eliminar este producto de favoritos?')) {
            return;
        }

        fetch('eliminar_favorito.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_producto: idProducto })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Animar la eliminación
                    const elemento = document.getElementById(`favorito-${idProducto}`);
                    elemento.style.transition = 'all 0.3s';
                    elemento.style.opacity = '0';
                    elemento.style.transform = 'scale(0.8)';

                    setTimeout(() => {
                        elemento.remove();

                        // Actualizar contador
                        const favoritos = document.querySelectorAll('.card-producto').length;
                        const contador = document.querySelector('.marcas');
                        if (contador) {
                            contador.textContent = `${favoritos} producto${favoritos != 1 ? 's' : ''} favorito${favoritos != 1 ? 's' : ''}`;
                        }

                        // Si no quedan favoritos, recargar para mostrar estado vacío
                        if (favoritos === 0) {
                            location.reload();
                        }
                    }, 300);
                } else {
                    alert(data.message || 'Error al eliminar de favoritos');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al eliminar de favoritos');
            });
    }

    // Limpiar todos los favoritos
    function limpiarTodosFavoritos() {
        if (!confirm('¿Estás seguro de eliminar TODOS tus productos favoritos?')) {
            return;
        }

        fetch('limpiar_favoritos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error al limpiar favoritos');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al limpiar favoritos');
            });
    }
</script>