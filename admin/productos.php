<?php
session_start();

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

// Capturar la pestaña enviada en la URL (si existe)
if (isset($_GET['tab'])) {
    $tabTarget = htmlspecialchars($_GET['tab']);
}
?>

<?php include('includes/header.php'); ?>


<!DOCTYPE html>
<html lang="en">

<style>
    .nav-pills .nav-link {
        background-color: #f8f9fa;
        /* color base */
        color: #000;
        margin-right: 5px;
        border-radius: 10px;
    }

    .nav-pills .nav-link.active {
        background-color: #ff66b2ff;
        /* color del botón activo */
        color: white;
    }

    .nav-pills .nav-link:hover {
        background-color: #ffe0f0;
    }
</style>

<body>

    <div class="container mt-4">
        <div class="card shadow h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <ul class="nav nav-pills" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button id="btn-productos" type="button" role="tab" class="nav-link active"
                            data-bs-toggle="pill" data-bs-target="#productos" aria-controls="productos"
                            aria-selected="true">Productos</button>
                    </li>
                    <li class="nav-item">
                        <button id="btn-categoria" type="button" role="tab" class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#categorias" aria-controls="categorias"
                            aria-selected="false">Categorías</button>
                    </li>
                    <li class="nav-item">
                        <button id="btn-imagenes" type="button" role="tab" class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#imagenes" aria-controls="imagenes" aria-selected="false">Imágenes</button>
                    </li>
                    <li class="nav-item">
                        <button id="btn-codDescuento" type="button" role="tab" class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#descuentos" aria-controls="descuentos" aria-selected="false">Códigos de
                            descuentos</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <!--PRODUCTOS-->
                <div class="card-body border-top-0 tab-pane fade show active" id="productos" role="tabpanel"
                    aria-labelledby="btn-productos" tabindex="0">

                    <?php if (!empty($alertMsg) && !empty($tabTarget)): ?>
                        <div class="alert <?php echo $alertClass; ?> w-100 text-center" data-tab="<?php echo $tabTarget; ?>"
                            id="alerta-mensaje">
                            <?php echo $alertMsg; ?>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold">Gestión de productos</h2>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#nuevoProducto">
                            <i class="bi bi-plus-lg"></i> Nuevo Producto
                        </button>
                    </div>

                    <table class="table table-striped tabla-datos table-white table-hover mt-3" id="table-productos">
                        <thead>
                            <tr>
                                <th scope="col">CÓDIGO</th>
                                <th scope="col">NOMBRE</th>
                                <th scope="col">MARCA</th>
                                <th scope="col">PRECIO</th>
                                <th scope="col">STOCK</th>
                                <th scope="col">ESTADO</th>
                                <th scope="col">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            // Consulta a la base de datos
                            $stmt = $pdo->prepare("SELECT id_producto, codigo_producto, nombre, descripcion, especificaciones, precio, fecha_caducidad, cantidad_stock,
                                precio_venta, stock_minimo, fk_categoria, destacado, activo, marca, descuento, tono, acabado, textura FROM productos");
                            $stmt->execute();
                            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            // Recorrido de los productos
                            foreach ($productos as $producto) { ?>
                                <tr>
                                    <th scope="row"><?php echo htmlspecialchars($producto['codigo_producto']); ?></th>
                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['marca']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['precio_venta']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['cantidad_stock']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['activo']); ?></td>

                                    <td>
                                        <div class="d-flex flex-row gap-3 ">
                                            <button type="button"
                                                data-id="<?php echo htmlspecialchars($producto['id_producto']); ?>"
                                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                                data-descripcion="<?= htmlspecialchars($producto['descripcion']) ?>"
                                                data-especificaciones="<?= htmlspecialchars($producto['especificaciones']) ?>"
                                                data-precio="<?php echo htmlspecialchars($producto['precio_venta']); ?>"
                                                data-fechaCaducidad="<?php echo htmlspecialchars($producto['fecha_caducidad']); ?>"
                                                data-cantidad_stock="<?php echo htmlspecialchars($producto['cantidad_stock']); ?>"
                                                data-costo="<?php echo htmlspecialchars($producto['precio']); ?>"
                                                data-cantidad_stockMinimo="<?php echo htmlspecialchars($producto['stock_minimo']); ?>"
                                                data-categoria="<?php echo htmlspecialchars($producto['fk_categoria']); ?>"
                                                data-destacado="<?php echo htmlspecialchars($producto['destacado']); ?>"
                                                data-activo="<?php echo htmlspecialchars($producto['activo']); ?>"
                                                data-marca="<?php echo htmlspecialchars($producto['marca']); ?>"
                                                data-descuento="<?php echo htmlspecialchars($producto['descuento']); ?>"
                                                data-tono="<?php echo htmlspecialchars($producto['tono']); ?>"
                                                data-acabado="<?php echo htmlspecialchars($producto['acabado']); ?>"
                                                data-textura="<?php echo htmlspecialchars($producto['textura']); ?>"
                                                class="btn btn-outline-primary " data-bs-toggle="modal"
                                                data-bs-target="#editarProducto"
                                                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .60em;">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <div>
                                                <form method="POST"
                                                    action="../controllers/admin/productos/eliminar_producto.php"
                                                    style="display:inline;">
                                                    <input type="hidden" name="id_producto"
                                                        value="<?php echo htmlspecialchars($producto['id_producto']); ?>">
                                                    <button type="submit" class="btn btn-outline-danger"
                                                        style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .65em;">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <!-- Modal nuevoProducto -->
                    <div class="modal modal-lg fade" id="nuevoProducto" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="nuevoProducto" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="nuevoProducto">Nuevo Producto</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id='nuevo_producto' method="POST"
                                        action="../controllers/admin/productos/agregar_producto.php">

                                        <div class="mb-3">
                                            <label for="InputNombre" class="form-label">Nombre</label>
                                            <input type="text" class="form-control" name='InputNombre' id="InputNombre">
                                        </div>
                                        <div class='mb-3 d-flex flex-row justify-content-between gap-5'>
                                            <div class="mb-3 w-100">
                                                <label for="InputDescripcion" class="form-label">Descripción</label>
                                                <textarea class="form-control" name="InputDescripcion"
                                                    id="InputDescripcion" rows="3"></textarea>
                                            </div>
                                            <div class="mb-3 w-100">
                                                <label for="InputEspecificacion"
                                                    class="form-label">Especificaciones</label>
                                                <textarea class="form-control" name="InputEspecificacion"
                                                    id="InputEspecificacion" rows="3"></textarea>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col">
                                                <label for="InputMarca" class="form-label">Marca</label>
                                                <input type="text" class="form-control" name="InputMarca"
                                                    id="InputMarca">
                                            </div>
                                            <div class="col">
                                                <label for="InputCategoria" name="InputCategoria" id="InputCategoria"
                                                    class="form-label">Categoría</label>
                                                <select class="form-select" name='CategoriaNuevoProducto'
                                                    id='CategoriaNuevoProducto' aria-label="Default select example">
                                                    <?php
                                                    // Consulta a la base de datos
                                                    $stmt = $pdo->prepare("SELECT id_categoria, nombre, descripcion FROM categorias");
                                                    $stmt->execute();
                                                    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                                    // Recorrido de las categorías
                                                    foreach ($categorias as $categoria) { ?>
                                                        <option value=<?php echo htmlspecialchars($categoria['id_categoria']); ?>> <?php echo htmlspecialchars($categoria['nombre']); ?> </option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col mb-3">
                                                <label for="InputPrecio" class="form-label">Precio de venta</label>
                                                <input type="number" class="form-control" id="InputPrecio"
                                                    name="InputPrecio" aria-describedby="precioHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputPrecioVenta" class="form-label">Costo </label>
                                                <input type="number" class="form-control" id="InputPrecioVenta"
                                                    name="InputPrecioVenta" aria-describedby="descuentoHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputDescuento" class="form-label">Descuento %</label>
                                                <input type="number" class="form-control" id="InputDescuento"
                                                    name="InputDescuento" aria-describedby="descuentoHelp">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="InputStock" class="form-label">Stock</label>
                                                <input type="number" class="form-control" id="InputStock"
                                                    name="InputStock" aria-describedby="stockHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputStockMinimo" class="form-label">Stock Mínimo</label>
                                                <input type="number" class="form-control" id="InputStockMinimo"
                                                    name="InputStockMinimo" aria-describedby="stockMinHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputTono" class="form-label">Tono</label>
                                                <input type="text" class="form-control" id="InputTono" name="InputTono"
                                                    aria-describedby="tonoHelp">
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="col mb-3">
                                                <label for="InputAcabado" class="form-label">Acabado</label>
                                                <select class="form-select" id="SelectAcabado" name='SelectAcabado'
                                                    aria-label="Default select example">
                                                    <option selected value='mate'>Mate</option>
                                                    <option value="brillante">Brillante</option>
                                                    <option value="satinado">Satinado</option>
                                                    <option value="luminoso">Luminoso</option>
                                                </select>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputTextura" class="form-label">Textura</label>
                                                <input type="text" class="form-control" id="InputTextura"
                                                    name="InputTextura" aria-describedby="texturaHelp">
                                            </div>
                                        </div>
                                        <div class="row d-flex flex-direction-row  align-items-center">

                                            <div class="col mb-3">
                                                <label for="fechaCaducidad" class="form-label">Fecha de
                                                    caducidad</label>
                                                <input type="date" class="form-control" name="fechaCaducidad"
                                                    id="fechaCaducidad" />
                                            </div>
                                            <div
                                                class="col d-flex flex-direction-row  align-items-center justify-content-center  form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="destacado"
                                                    name="destacado" value="destacado">
                                                <label class="form-check-label" for="destacado">Destacado</label>
                                            </div>
                                            <div
                                                class="col d-flex flex-direction-row  align-items-center justify-content-center form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="activo"
                                                    name="activo" value="activo">
                                                <label class="form-check-label" for="activo">Activo</label>
                                            </div>
                                        </div>



                                    </form>
                                </div>
                                <div class="modal-footer d-flex justify-content-center">
                                    <button type="button" class="btn btn-secondary opacity-50 col-6"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" form='nuevo_producto'
                                        class="btn  btn-danger col">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal EditarProducto -->
                    <div class="modal modal-lg fade" id="editarProducto" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="editarProducto" aria-hidden="true">
                        <div class="modal-dialog ">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar producto</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id='editar_producto' method="POST"
                                        action="../controllers/admin/productos/editar_producto.php">
                                        <div class="mb-3">
                                            <input type="hidden" name='editProductoID' id='editProductoID'>
                                            <label for="InputNombre" class="form-label">Nombre</label>
                                            <input type="text" class="form-control" name='EditNombreProducto'
                                                id="EditNombreProducto">
                                        </div>
                                        <div class='mb-3 d-flex flex-row justify-content-between gap-5'>
                                            <div class="mb-3 w-100">
                                                <label for="InputDescripcion" class="form-label">Descripción</label>
                                                <textarea class="form-control" name="EditDescripcion"
                                                    id="EditDescripcion" rows="3"></textarea>
                                            </div>
                                            <div class="mb-3 w-100">
                                                <label for="InputEspecificacion"
                                                    class="form-label">Especificaciones</label>
                                                <textarea class="form-control" name="EditEspecificacion"
                                                    id="EditEspecificacion" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="InputMarca" class="form-label">Marca</label>
                                                <input type="text" class="form-control" name="EditMarcaProducto"
                                                    id="EditMarcaProducto">
                                            </div>
                                            <div class="col">
                                                <label for="InputCategoria" class="form-label">Categoría</label>
                                                <select class="form-select" name='EditCategoriaNuevoProducto'
                                                    id='EditCategoriaNuevoProducto' aria-label="Default select example">
                                                    <?php
                                                    // Consulta a la base de datos
                                                    $stmt = $pdo->prepare("SELECT id_categoria, nombre, descripcion FROM categorias");
                                                    $stmt->execute();
                                                    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                                    // Recorrido de las categorías
                                                    foreach ($categorias as $categoria) { ?>
                                                        <option value=<?php echo htmlspecialchars($categoria['id_categoria']); ?>> <?php echo htmlspecialchars($categoria['nombre']); ?> </option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col mb-3">
                                                <label for="InputPrecio" class="form-label">Precio de venta</label>
                                                <input type="number" class="form-control" id="EditPrecioVentaProducto"
                                                    name="EditPrecioVentaProducto" aria-describedby="precioHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputPrecioVenta" class="form-label">Costo </label>
                                                <input type="number" class="form-control" id="EditPrecioCosto"
                                                    name="EditPrecioCosto" aria-describedby="descuentoHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputDescuento" class="form-label">Descuento %</label>
                                                <input type="number" class="form-control" id="EditDescuento"
                                                    name="EditDescuento" aria-describedby="descuentoHelp">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="InputStock" class="form-label">Stock</label>
                                                <input type="number" class="form-control" id="EditStock"
                                                    name="EditStock" aria-describedby="stockHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputStockMinimo" class="form-label">Stock Mínimo</label>
                                                <input type="number" class="form-control" id="EditStockMinimo"
                                                    name="EditStockMinimo" aria-describedby="stockMinHelp">
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputTono" class="form-label">Tono</label>
                                                <input type="text" class="form-control" id="EditTono" name="EditTono"
                                                    aria-describedby="tonoHelp">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="InputAcabado" class="form-label">Acabado</label>
                                                <select class="form-select" id="EditAcabado" name='EditAcabado'
                                                    aria-label="Default select example">
                                                    <option selected value='mate'>Mate</option>
                                                    <option value="brillante">Brillante</option>
                                                    <option value="satinado">Satinado</option>
                                                    <option value="luminoso">Luminoso</option>
                                                </select>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="InputTextura" class="form-label">Textura</label>
                                                <input type="text" class="form-control" id="EditTextura"
                                                    name="EditTextura" aria-describedby="texturaHelp">
                                            </div>
                                        </div>
                                        <div class="row d-flex flex-direction-row  align-items-center">
                                            <div class="col mb-3">
                                                <label for="fechaCaducidad" class="form-label">Fecha de
                                                    caducidad</label>
                                                <input type="date" class="form-control" name="EditfechaCaducidad"
                                                    id="EditfechaCaducidad" />
                                            </div>
                                            <div
                                                class="col d-flex flex-direction-row  align-items-center justify-content-center  form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="EditDestacado"
                                                    name="EditDestacado" value="destacado">
                                                <label class="form-check-label" for="destacado">Destacado</label>
                                            </div>
                                            <div
                                                class="col d-flex flex-direction-row  align-items-center justify-content-center form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="EditActivo"
                                                    name="EditActivo" value="activo">
                                                <label class="form-check-label" for="activo">Activo</label>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer d-flex justify-content-center">
                                    <button type="button" class="btn btn-secondary opacity-50 col-6"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" form='editar_producto' class="btn  btn-danger col">Guardar
                                        cambios</button>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <!--CATEGORIAS-->
                <div class="card-body border-top-0 tab-pane fade h-100" id="categorias" role="tabpanel"
                    aria-labelledby="btn-categoria" tabindex="0">
                    <!-- Mensaje de error -->

                    <?php if (!empty($alertMsg) && !empty($tabTarget)): ?>
                        <div class="alert <?php echo $alertClass; ?> w-100 text-center" data-tab="<?php echo $tabTarget; ?>"
                            id="alerta-mensaje">
                            <?php echo $alertMsg; ?>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold">Gestión de categorías</h2>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#nuevaCategoria">
                            <i class="bi bi-plus-lg"></i> Agregar Categoría
                        </button>
                    </div>

                    <table class="table table-striped tabla-datos table-white table-hover mt-3" id="table-categorias">
                        <thead>
                            <tr>
                                <th scope='col'>ID</th>
                                <th scope="col">NOMBRE</th>
                                <th scope="col">DESCRIPCIÓN</th>
                                <th scope="col">ACCIONES</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            // Consulta a la base de datos
                            $stmt = $pdo->prepare("SELECT id_categoria, nombre, descripcion FROM categorias");
                            $stmt->execute();
                            $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            // Recorrido de las categorías
                            foreach ($categorias as $categoria) { ?>
                                <tr>
                                    <th scope="row"><?php echo htmlspecialchars($categoria['id_categoria']); ?></th>
                                    <td><?php echo htmlspecialchars($categoria['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($categoria['descripcion']); ?></td>
                                    <td>
                                        <div class="d-grid gap-2 d-md-block">
                                            <button type="button"
                                                data-id="<?php echo htmlspecialchars($categoria['id_categoria']); ?>"
                                                data-nombre="<?php echo htmlspecialchars($categoria['nombre']); ?>"
                                                data-descripcion="<?php echo htmlspecialchars($categoria['descripcion']); ?>"
                                                class="btn btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#editarCategoria"
                                                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .60em;">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button"
                                                data-id="<?php echo htmlspecialchars($categoria['id_categoria']); ?>"
                                                data-nombre="<?php echo htmlspecialchars($categoria['nombre']); ?>"
                                                class="btn btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#eliminarCategoria"
                                                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .60em;">
                                                <i class="bi bi-trash3"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <!-- Modal nuevaCategoria -->
                    <div class="modal modal-lg fade" id="nuevaCategoria" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="nuevaCategoria" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="nuevoProducto">Nueva Categoría</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id='nueva_categoria' method="POST"
                                        action="../controllers/admin/agregar_categoria.php">
                                        <div class="col mb-3">
                                            <div class="col">
                                                <label for="InputNombreCategoria" class="form-label">Nombre de la
                                                    categoria</label>
                                                <input type="text" class="form-control" id="InputNombreCategoria"
                                                    name="InputNombreCategoria" aria-describedby="nombreCategoriaoHelp">
                                            </div>
                                            <div class="col">
                                                <label for="InputDescripcionCategoria"
                                                    class="form-label">Descripción</label>
                                                <textarea class="form-control" id="InputDescripcionCategoria"
                                                    name="InputDescripcionCategoria"></textarea>
                                            </div>
                                        </div>


                                    </form>
                                </div>
                                <div class="modal-footer d-flex justify-content-center">
                                    <button type="button" class="btn btn-secondary opacity-50 col-6"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" form="nueva_categoria"
                                        class="btn  btn-danger col">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal editarCategoria -->
                    <div class="modal modal-lg fade" id="editarCategoria" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="editarCategoria" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="nuevoProducto">Editar Categoría</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id='editar_categoria' autocomplete='off' method="POST"
                                        action="../controllers/admin/categoria/editar_categoria.php">
                                        <div class="col mb-3">
                                            <input type="hidden" name='editCategoriaID' id='editCategoriaID'>
                                            <div class="col">
                                                <label for="EditNombreCategoria" class="form-label">Nombre de la
                                                    categoria</label>
                                                <input type="text" class="form-control" id="EditNombreCategoria"
                                                    name="EditNombreCategoria" aria-describedby="nombreCategoriaoHelp">
                                            </div>
                                            <div class="col">
                                                <label for="EditDescripcionCategoria"
                                                    class="form-label">Descripción</label>
                                                <textarea class="form-control" id="EditDescripcionCategoria"
                                                    name="EditDescripcionCategoria"></textarea>
                                            </div>
                                        </div>


                                    </form>
                                </div>
                                <div class="modal-footer d-flex justify-content-center">
                                    <button type="button" class="btn btn-secondary opacity-50 col-6"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" form="editar_categoria"
                                        class="btn  btn-danger col">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal eliminar categoría -->
                    <div class="modal fade" id="eliminarCategoria" tabindex="-1"
                        aria-labelledby="eliminarCategoriaLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="../controllers/admin/categoria/eliminar_categoria.php" method="POST">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="eliminarCategoriaLabel">
                                            <i class="bi bi-exclamation-triangle me-2"></i> Confirmar eliminación
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <input type="hidden" name="delete_id_categoria" id="delete_id_categoria">

                                        <p>¿Estás seguro de eliminar la categoría <strong id="delete_nombre_categoria"
                                                name="delete_nombre_categoria"></strong>?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>




                </div>

                <!--IMÁGENES-->
                <div class="card-body border top-0 tab-pane fade h-100" id="imagenes" role="tabpanel"
                    aria-labelledby="btn-imagenes" tabindex="0">
                    <!-- Mensaje de error -->
                    <?php if (!empty($alertMsg) && !empty($tabTarget)): ?>
                        <div class="alert <?php echo $alertClass; ?> w-100 text-center" data-tab="<?php echo $tabTarget; ?>"
                            id="alerta-mensaje">
                            <?php echo $alertMsg; ?>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold">Gestión de imágenes</h2>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#nuevaImagen">
                            <i class="bi bi-plus-lg"></i> Agregar imagen
                        </button>
                    </div>

                    <table class="table table-striped tabla-datos table-white table-hover mt-3" id="table-imagenes">
                        <thead>
                            <tr>
                                <th scope="col">NOMBRE DEL PRODUCTO</th>
                                <th scope="col">CÓDIGO DEL PRODUCTO</th>
                                <th scope="col">URL DE LA IMAGEN</th>
                                <th scope="col">ORDEN</th>
                                <th scope="col">PRINCIPAL</th>
                                <th scope="col">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Consulta para obtener imágenes junto con el nombre y código del producto
                            $stmt = $pdo->prepare("
                                SELECT 
                                    i.id_imagen,
                                    i.fk_producto,
                                    p.nombre AS nombre_producto,
                                    p.codigo_producto,
                                    i.url_imagen,
                                    i.es_principal,
                                    i.orden
                                FROM imagenesproducto i
                                INNER JOIN productos p ON i.fk_producto = p.id_producto
                                ORDER BY p.nombre ASC, i.orden ASC
                            ");
                            $stmt->execute();
                            $imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            if (count($imagenes) > 0):
                                foreach ($imagenes as $img): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($img['nombre_producto']); ?></td>
                                        <td><?= htmlspecialchars($img['codigo_producto']); ?></td>
                                        <td>
                                            <a href="<?= htmlspecialchars($img['url_imagen']); ?>" target="_blank">
                                                <?= htmlspecialchars($img['url_imagen']); ?>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($img['orden']); ?></td>
                                        <td>
                                            <?= $img['es_principal'] ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>'; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-3 ">
                                                <div>
                                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                                        data-bs-toggle="modal" data-bs-target="#editarImagen"
                                                        data-id="<?= htmlspecialchars($img['id_imagen']); ?>"
                                                        data-idProducto="<?= htmlspecialchars($img['fk_producto']) ?>"
                                                        data-url="<?= htmlspecialchars($img['url_imagen']); ?>"
                                                        data-orden="<?= htmlspecialchars($img['orden']); ?>"
                                                        data-principal="<?= htmlspecialchars($img['es_principal']); ?>">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                </div>


                                                <form method="POST" action="../controllers/admin/imagenes/eliminar_imagen.php"
                                                    style="display:inline;">
                                                    <input type="hidden" name="id_imagen"
                                                        value="<?php echo htmlspecialchars($img['id_imagen']); ?>">
                                                    <button type="submit" class="btn btn-outline-danger"
                                                        style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .60em;">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No hay imágenes registradas</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <!-- Modal EditarImagen -->
                    <div class="modal modal-lg fade" id="editarImagen" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="editarImagenLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form id="editar_imagen" method="POST"
                                    action="../controllers/admin/imagenes/editar_imagen.php">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5">Editar Imagen</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <!-- ID oculto -->
                                        <input type="hidden" id="EditIdImagen" name="EditIdImagen">

                                        <!-- Producto -->
                                        <div class="mb-3">
                                            <label class="form-label">Producto</label>
                                            <select class="form-select" id="EditImagenIdProducto"
                                                name="EditImagenIdProducto" required>
                                                <?php
                                                $stmt = $pdo->query("SELECT id_producto, nombre FROM productos");
                                                foreach ($stmt as $p): ?>
                                                    <option value="<?= htmlspecialchars($p['id_producto']) ?>">
                                                        <?= htmlspecialchars($p['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <!-- URL -->
                                        <div class="mb-3">
                                            <label class="form-label">URL de la Imagen</label>
                                            <input type="text" class="form-control" id="EditImagenUrl"
                                                name="EditImagenUrl" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Orden</label>
                                            <input type="number" class="form-control" id="EditImagenOrden"
                                                name="EditImagenOrden" required>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="EditImagenPrincipal"
                                                name="EditImagenPrincipal" value="1">
                                            <label class="form-check-label" for="EditImagenPrincipal">Marcar como imagen
                                                principal</label>
                                        </div>
                                    </div>

                                    <div class="modal-footer d-flex justify-content-center">
                                        <button type="button" class="btn btn-secondary opacity-50 col-6"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-danger col">Guardar Cambios</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <!-- Modal Agregar Imagenes -->
                    <div class="modal modal-lg fade" id="nuevaImagen" data-bs-backdrop="static" data-bs-keyboard="false"
                        tabindex="-1" aria-labelledby="nuevaImagen" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5">Agregar Imágenes al Producto</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Cerrar"></button>
                                </div>

                                <form method="POST" action="../controllers/admin/imagenes/agregar_imagen.php">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Selecciona el producto (ID)</label>
                                            <select class="form-select" id="nuevaImagenIdProducto"
                                                name="nuevaImagenIdProducto" required>
                                                <?php
                                                $stmt = $pdo->prepare("SELECT id_producto, nombre FROM productos");
                                                $stmt->execute();
                                                $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                foreach ($productos as $producto): ?>
                                                    <option value="<?= htmlspecialchars($producto['id_producto']) ?>">
                                                        <?= htmlspecialchars($producto['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="cantidadImagenes" class="form-label">Cantidad de imágenes a
                                                agregar</label>
                                            <select class="form-select" id="cantidadImagenes">
                                                <option value="1">1 imagen</option>
                                                <option value="2">2 imágenes</option>
                                                <option value="3">3 imágenes</option>
                                                <option value="4">4 imágenes</option>
                                                <option value="5">5 imágenes</option>
                                            </select>
                                        </div>
                                        <div id="contenedorImagenes"></div>

                                    </div>

                                    <div class="modal-footer d-flex justify-content-center">
                                        <button type="button" class="btn btn-secondary opacity-50 col-6"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-danger col">Guardar Imágenes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        const selectCantidad = document.getElementById('cantidadImagenes');
                        const contenedor = document.getElementById('contenedorImagenes');

                        selectCantidad.addEventListener('change', () => {
                            const cantidad = parseInt(selectCantidad.value);
                            contenedor.innerHTML = ''; // Limpiar campos anteriores

                            for (let i = 1; i <= cantidad; i++) {
                                contenedor.innerHTML += `
                            <div class="border rounded p-3 mb-3">
                            <h6>Imagen ${i}</h6>
                            <div class="mb-2">
                                <label class="form-label">URL de la imagen</label>
                                <input type="text" class="form-control" name="imagenes[${i}][url]" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Orden en galería</label>
                                <input type="number" class="form-control" name="imagenes[${i}][orden]" min="1" value="${i}">
                            </div>
                            <div class="form-check">
                                <label class="form-check-label">Marcar como imagen principal</label>
                                <input class="form-check-input" type="checkbox" name="imagenes[${i}][principal]" value="1">
                                
                            </div>
                            </div>
                        `;
                            }
                        });

                        // Generar 1 por defecto
                        selectCantidad.dispatchEvent(new Event('change'));
                    </script>


                </div>


                <!--CÓDIGOS DE DESCUENTO-->
                <div class="card-body border-top-0 tab-pane fade h-100" id="descuentos" role="tabpanel"
                    aria-labelledby="btn-codDescuento" tabindex="0">
                    <?php if (!empty($alertMsg) && !empty($tabTarget)): ?>
                        <div class="alert <?php echo $alertClass; ?> w-100 text-center" data-tab="<?php echo $tabTarget; ?>"
                            id="alerta-mensaje">
                            <?php echo $alertMsg; ?>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold">Gestión de códigos de descuentos</h2>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#nuevoDescuento">
                            <i class="bi bi-plus-lg"></i> Agregar Descuento
                        </button>
                    </div>

                    <table class="table table-striped tabla-datos table-white table-hover mt-3" id="table-descuento">
                        <thead>
                            <tr>
                                <th scope="col">CÓDIGO</th>
                                <th scope="col">FECHA DE INICIO</th>
                                <th scope="col">FECHA DE EXPIRACIÓN</th>
                                <th scope="col">LÍMITE DE USOS</th>
                                <th scope="col">PRODUCTO ASOCIADO</th>
                                <th scope="col">ESTADO</th>
                                <th scope="col">DESCUENTO</th>
                                <th scope="col"> ACCIONES</th>

                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            // Consulta a la base de datos
                            $stmt = $pdo->prepare("
                                SELECT 
                                    cd.id_codigo,
                                    cd.codigo,
                                    cd.fecha_inicio,
                                    cd.fecha_expiracion,
                                    cd.uso_maximo,
                                    cd.estado,
                                    cd.descuento,
                                    p.id_producto AS id_producto,
                                    p.nombre AS nombre_producto
                                    
                                FROM codigosdescuento cd
                                INNER JOIN productos p ON cd.fk_producto = p.id_producto
                            ");
                            $stmt->execute();
                            $descuentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            // Recorrido de los productos
                            foreach ($descuentos as $descuento) { ?>
                                <tr>
                                    <th scope="row"><?php echo htmlspecialchars($descuento['codigo']); ?></th>
                                    <td><?php echo htmlspecialchars($descuento['fecha_inicio']); ?></td>
                                    <td><?php echo htmlspecialchars($descuento['fecha_expiracion']); ?></td>
                                    <td><?php echo htmlspecialchars($descuento['uso_maximo']); ?></td>
                                    <td><?php echo htmlspecialchars($descuento['nombre_producto']); ?></td>
                                    <td>
                                        <?php if ($descuento['estado'] == 1): ?>
                                            <button type="button"
                                                class="btn btn-outline-success rounded-50 d-flex justify-content-center"
                                                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                                                <i class="bi bi-eye me-2"></i>Activo
                                            </button>
                                        <?php else: ?>
                                            <button type="button"
                                                class="btn btn-outline-secondary rounded-50 d-flex justify-content-center"
                                                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                                                <i class="bi bi-eye-slash me-2"></i>Inactivo
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($descuento['descuento']); ?></td>

                                    <td>
                                        <div class="d-flex flex-row gap-3 ">
                                            <button type="button"
                                                data-idCodigo="<?php echo htmlspecialchars($descuento['id_codigo']); ?>"
                                                data-codigo="<?php echo htmlspecialchars($descuento['codigo']); ?>"
                                                data-fechaInicio="<?= htmlspecialchars($descuento['fecha_inicio']) ?>"
                                                data-fechaExpiracion="<?= htmlspecialchars($descuento['fecha_expiracion']) ?>"
                                                data-usoMaximo="<?php echo htmlspecialchars($descuento['uso_maximo']); ?>"
                                                data-productoAsociado="<?php echo htmlspecialchars($descuento['id_producto']); ?>"
                                                data-estado="<?php echo htmlspecialchars($descuento['estado']); ?>"
                                                data-montoDescuento="<?php echo htmlspecialchars($descuento['descuento']); ?>"
                                                class="btn btn-outline-primary " data-bs-toggle="modal"
                                                data-bs-target="#editarDescuento"
                                                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .60em;">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <div>
                                                <form method="POST"
                                                    action="../controllers/admin/codigosDescuento/eliminar_descuento.php"
                                                    style="display:inline;">
                                                    <input type="hidden" name="id_codigo"
                                                        value="<?php echo htmlspecialchars($descuento['id_codigo']); ?>">
                                                    <button type="submit" class="btn btn-outline-danger"
                                                        style="--bs-btn-padding-y:.25rem;--bs-btn-padding-x:.5rem;--bs-btn-font-size:.65em;">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>


                    </table>

                    <!--Modal Agregar descuento-->
                    <div div class="modal modal-lg fade" id="nuevoDescuento" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="nuevoDescuento" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="nuevoProducto">Nuevo Descuento</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="nuevo_descuento" method="POST"
                                        action="../controllers/admin/codigosDescuento/agregar_descuento.php">
                                        <div class="mb-3">
                                            <!--<input type="hidden" name='codigoID' id='codigoID'>-->
                                            <label for="InputDescuentoProducto" class="form-label">Ingresa el código de
                                                descuento</label>
                                            <input type="number" class="form-control" id="InputDescuentoProducto"
                                                name="InputDescuentoProducto" aria-describedby="InputDescuentoHelp">
                                        </div>
                                        <div class="mb-3">
                                            <label for="InputPrductoConDescuento" class="form-label">Selecciona el
                                                producto que incluye el descuento</label>
                                            <select class="form-select" id="ProductoDescuento" name="ProductoDescuento"
                                                aria-label="Default select example">
                                                <?php
                                                $stmt = $pdo->prepare("SELECT id_producto, nombre FROM productos");
                                                $stmt->execute();
                                                $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                foreach ($productos as $producto): ?>
                                                    <option value="<?= htmlspecialchars($producto['id_producto']) ?>">
                                                        <?= htmlspecialchars($producto['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="fechaInicio" class="form-label">Fecha de inicio</label>
                                                <input type="date" class="form-control" name="DescuentofechaInicio"
                                                    id="DescuentofechaInicio" />
                                            </div>
                                            <div class="col mb-3">
                                                <label for="fechaExpiración" class="form-label">Fecha de
                                                    expiración</label>
                                                <input type="date" class="form-control" name="DescuentofechaExpiracion"
                                                    id="DescuentofechaExpiracion" />
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="MontoDescuento" class="form-label">Monto de descuento</label>
                                            <input type="number" class="form-control" id="MontoDescuento"
                                                name="MontoDescuento" aria-describedby="montoDescuentoHelp">
                                        </div>
                                        <div class="mb-3">
                                            <label for="UsoMaximo" class="form-label">Uso máximo del código</label>
                                            <input type="number" class="form-control" id="UsoMaximoDescuento"
                                                name="UsoMaximoDescuento" min="1" required>
                                        </div>
                                        <div class="mb-5">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                id="DescuentoActivo" name="DescuentoActivo" value="DescuentoActivo"
                                                switch>
                                            <label class="form-check-label" for="checkNativeSwitch">
                                                Marcar como activo
                                            </label>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary opacity-50 col-6"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" form="nuevo_descuento"
                                        class="btn  btn-danger col">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Modal Editar Descuento -->
                    <div class="modal modal-lg fade" id="editarDescuento" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" aria-labelledby="editarDescuento" aria-hidden="true">
                        <div class="modal-dialog ">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar descuento</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="editar_descuento" method="POST"
                                        action="../controllers/admin/codigosDescuento/editar_descuento.php">
                                        <div class="mb-3">
                                            <input type="hidden" name='EditIDcodigo' id='EditIDcodigo'>
                                            <label for="EditDescuentoProducto" class="form-label">Ingresa el código de
                                                descuento</label>
                                            <input type="number" class="form-control" id="EditDescuentoProducto"
                                                name="EditDescuentoProducto" aria-describedby="InputDescuentoHelp">
                                        </div>
                                        <div class="mb-3">
                                            <label for="EditProductoDescuento" class="form-label">Selecciona el producto
                                                que incluye el descuento</label>
                                            <select class="form-select" id="EditProductoDescuento"
                                                name="EditProductoDescuento" aria-label="Default select example">
                                                <?php
                                                $stmt = $pdo->prepare("SELECT id_producto, nombre FROM productos");
                                                $stmt->execute();
                                                $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                foreach ($productos as $producto): ?>
                                                    <option value="<?= htmlspecialchars($producto['id_producto']) ?>">
                                                        <?= htmlspecialchars($producto['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="EditDescuentofechaInicio" class="form-label">Fecha de
                                                    inicio</label>
                                                <input type="date" class="form-control" name="EditDescuentofechaInicio"
                                                    id="EditDescuentofechaInicio" />
                                            </div>
                                            <div class="col mb-3">
                                                <label for="EditDescuentofechaExpiracion" class="form-label">Fecha de
                                                    expiración</label>
                                                <input type="date" class="form-control"
                                                    name="EditDescuentofechaExpiracion"
                                                    id="EditDescuentofechaExpiracion" />
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="EditMontoDescuento" class="form-label">Monto de
                                                descuento</label>
                                            <input type="number" class="form-control" id="EditMontoDescuento"
                                                name="EditMontoDescuento" aria-describedby="montoDescuentoHelp">
                                        </div>
                                        <div class="mb-3">
                                            <label for="EditUsoMaximoDescuento" class="form-label">Uso máximo del
                                                código</label>
                                            <input type="number" class="form-control" id="EditUsoMaximoDescuento"
                                                name="EditUsoMaximoDescuento" min="1" required>
                                        </div>
                                        <div class="mb-5">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                id="EditDescuentoActivo" name="DescuentoActivo" value="DescuentoActivo"
                                                switch>
                                            <label class="form-check-label" for="checkNativeSwitch">
                                                Marcar como activo
                                            </label>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary opacity-50 col-6"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" form="editar_descuento" class="btn  btn-danger col">Guardar
                                        cambios</button>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>

            </div>


        </div>





    </div>

</body>

</html>

<script>

    $(document).ready(function () {
        $('.tabla-datos ').DataTable({
            language: {
                lengthMenu: 'Mostrar _MENU_elementos',
                search: 'Buscar',
                paginate: {
                    next: 'Siguiente',
                    previous: 'Atrás'
                }
            },
            info: false,
        });
    });





    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        const tabFromUrl = urlParams.get('tab');

        // Si hay un tab en la URL, lo guardamos en localStorage y lo activamos
        if (tabFromUrl) {
            localStorage.setItem("activeTab", `#${tabFromUrl}`);
        }

        // Mostrar la pestaña activa guardada
        const lastTab = localStorage.getItem("activeTab");
        if (lastTab) {
            const trigger = document.querySelector(`button[data-bs-target="${lastTab}"]`);
            if (trigger) {
                const tab = new bootstrap.Tab(trigger);
                tab.show();
            }
        }

        // Mostrar el mensaje solo si pertenece a la pestaña activa
        const alertBox = document.getElementById("alerta-mensaje");
        if (alertBox) {
            const alertTab = "#" + alertBox.dataset.tab;
            if (alertTab !== lastTab) {
                alertBox.style.display = "none"; // Oculta el mensaje si no es de la pestaña actual
            } else {
                // 🔥 Ocultar el mensaje después de 4 segundos (4000 ms)
                setTimeout(() => {
                    //alertBox.classList.add("fade");
                    //alertBox.classList.remove("show");
                    // O eliminarlo completamente del DOM:
                    alertBox.remove();
                }, 4000);
            }
        }

        // Guardar el tab cada vez que el usuario cambia de pestaña
        const tabButtons = document.querySelectorAll('button[data-bs-toggle="pill"]');
        tabButtons.forEach(btn => {
            btn.addEventListener('shown.bs.tab', e => {
                const active = e.target.getAttribute('data-bs-target');
                localStorage.setItem('activeTab', active);
            });
        });

        // 🧹 Limpiar los parámetros de la URL sin recargar la página
        if (urlParams.has('ok') || urlParams.has('error') || urlParams.has('tab')) {
            const cleanUrl = window.location.origin + window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
        }
    });


    //Modal editar categoria
    document.addEventListener("DOMContentLoaded", function () {
        const modalEditar = document.getElementById('editarCategoria');

        modalEditar.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Botón que abrió el modal

            // Obtener los valores desde los data-attributes
            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const descripcion = button.getAttribute('data-descripcion');
            // console.log({ id, nombre, descripcion });


            // Asignarlos a los inputs del modal
            document.getElementById('editCategoriaID').value = id;
            document.getElementById('EditNombreCategoria').value = nombre;
            document.getElementById('EditDescripcionCategoria').value = descripcion;
        });
    });

    //Modal eliminar categoria
    document.addEventListener("DOMContentLoaded", function () {
        //Modal eliminar categoria 
        const modalEliminar = document.getElementById('eliminarCategoria');

        if (modalEliminar) {
            //cuando se active el modal
            modalEliminar.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                //se recuperan los datos del boton que activa el modal
                const id = button.getAttribute('data-id');
                const nombre = button.getAttribute('data-nombre');

                // Llenamos los campos del modal
                modalEliminar.querySelector('#delete_id_categoria').value = id;
                modalEliminar.querySelector('#delete_nombre_categoria').textContent = nombre;
            });
        }
    });

    //Modal editar productos
    document.addEventListener("DOMContentLoaded", function () {
        const modalEditarProducto = document.getElementById('editarProducto');

        modalEditarProducto.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Botón que abrió el modal

            // Obtener los valores desde los data-attributes
            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const descripcion = button.getAttribute('data-descripcion')
            const especificaciones = button.getAttribute('data-especificaciones')
            const precio = button.getAttribute('data-precio')
            const fechaCaducidad = button.getAttribute('data-fechaCaducidad')
            const cantidadStock = button.getAttribute('data-cantidad_stock');
            const precioVenta = button.getAttribute('data-precio');
            const costo = button.getAttribute('data-costo');
            const cantidadStockMinimo = button.getAttribute('data-cantidad_stockMinimo');
            const categoria = button.getAttribute('data-categoria');
            const destacado = button.getAttribute('data-destacado');
            const activo = button.getAttribute('data-activo');
            const marca = button.getAttribute('data-marca');
            const descuento = button.getAttribute('data-descuento');
            const tono = button.getAttribute('data-tono');
            const acabado = button.getAttribute('data-acabado');
            const textura = button.getAttribute('data-textura');
            console.log('DATPS EDOTAR ', id)
            // console.log({ id, nombre, descripcion });
            // Asignarlos a los inputs del modal
            document.getElementById('editProductoID').value = id;
            document.getElementById('EditNombreProducto').value = nombre;
            document.getElementById('EditDescripcion').value = descripcion;
            document.getElementById('EditEspecificacion').value = especificaciones;
            document.getElementById('EditMarcaProducto').value = marca;
            document.getElementById('EditCategoriaNuevoProducto').value = categoria;
            document.getElementById('EditPrecioCosto').value = costo;
            document.getElementById('EditPrecioVentaProducto').value = precioVenta;
            document.getElementById('EditDescuento').value = descuento;
            document.getElementById('EditStock').value = cantidadStock;
            document.getElementById('EditStockMinimo').value = cantidadStockMinimo;
            document.getElementById('EditTono').value = tono;
            document.getElementById('EditAcabado').value = acabado;
            document.getElementById('EditTextura').value = textura;
            document.getElementById('EditfechaCaducidad').value = fechaCaducidad;
            document.getElementById('EditDestacado').checked = destacado == 1;
            document.getElementById('EditActivo').checked = activo == 1;





        });
    });

    // Modal editar imagenes
    document.addEventListener("DOMContentLoaded", function () {
        const modalEditarImagen = document.getElementById("editarImagen");

        modalEditarImagen.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const idImagen = button.getAttribute('data-id');
            const idProducto = button.getAttribute('data-idProducto');
            const url = button.getAttribute('data-url');
            const orden = button.getAttribute('data-orden');
            const principal = button.getAttribute('data-principal') === '1';

            document.getElementById('EditIdImagen').value = idImagen;
            document.getElementById('EditImagenIdProducto').value = idProducto;
            document.getElementById('EditImagenUrl').value = url;
            document.getElementById('EditImagenOrden').value = orden;
            document.getElementById('EditImagenPrincipal').checked = principal;
        })

    })

    // Modal editar descuentos
    document.addEventListener("DOMContentLoaded", function () {
        const modalEditarDescuento = document.getElementById("editarDescuento");

        modalEditarDescuento.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const idCodigo = button.getAttribute('data-idCodigo');
            const codigo = button.getAttribute('data-codigo');
            //const fechaInicio = button.getAttribute('data-fechaInicio');
            //const fechaFin = button.getAttribute('data-fechaExpiracion');
            const fechaInicio = button.getAttribute('data-fechaInicio')?.split(' ')[0] || "";
            const fechaFin = button.getAttribute('data-fechaExpiracion')?.split(' ')[0] || "";
            const usoMaximo = button.getAttribute('data-usoMaximo');
            const producto = button.getAttribute('data-productoAsociado');
            const estado = button.getAttribute('data-estado');
            const descuento = button.getAttribute('data-montoDescuento')


            document.getElementById('EditIDcodigo').value = idCodigo;
            document.getElementById('EditDescuentoProducto').value = codigo;
            document.getElementById('EditProductoDescuento').value = producto;
            //document.getElementById('EditDescuentofechaInicio').value = fechaInicio;
            //document.getElementById('EditDescuentofechaExpiracion').value = fechaFin;
            document.getElementById('EditDescuentofechaInicio').value = fechaInicio;
            document.getElementById('EditDescuentofechaExpiracion').value = fechaFin;

            document.getElementById('EditMontoDescuento').value = descuento;
            document.getElementById('EditUsoMaximoDescuento').value = usoMaximo;
            document.getElementById("EditDescuentoActivo").checked = estado === "1";




        })




    });







</script>