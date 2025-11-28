<?php
require_once "includes/sessions.php";
require_once "includes/crudProductos.php";
require_once "includes/crudCategorias.php";

// Carpeta donde se guardan las imágenes de los productos
$guardarProductos = dirname(__DIR__) . '/imagenes_producto/';
$cargarProductos = '../imagenes_producto/';

$sesion = new Sessions();
if (!$sesion->comprobarSesion()) {
    header("Location: ../login.php");
    exit;
}
$categoriaObj = new Categorias();
//listar todas las categorias para cargar en el select
$listaCategorias = $categoriaObj->showCategorias();

$productoObj = new Productos();
//lista para cargar todos los productos
$listaProductos = $productoObj->showProductos();

//Obtener accion e ID de URL
$accion = $_POST['accion'] ?? $_GET['accion'] ?? null;
$id_producto = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id_producto'] ?? 0);
$mensaje = "";

$mostrarFormulario = ($accion === 'crear') || ($accion === 'editar' && !empty($id_producto));

//eliminar
if ($accion === "eliminar" && $id_producto) {
    $productoObj->deleteProducto($id_producto);
    $mensaje = "Eliminado correctamente";
    header("location:productos.php");
    exit();
}


// Inicializar producto vacío o cargar existente
$producto = [
        'id_producto' => '',
        'nombre' => '',
        'descripcion' => '',
        'precio' => '',
        'stock' => '',
        'imagen' => '',
        'id_categoria' => ''
];
if ($accion === "editar" && $id_producto) {
    $producto = $productoObj->getProductoById($id_producto);
}


//procesar form (añadir o editar producto)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = (int)($_POST['id_producto'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $id_categoria = (int)($_POST['id_categoria'] ?? 0);
    $imagenActual = $_POST['imagenActual'] ?? '';

    if ($precio === '' || !is_numeric($precio)) {
        $precio = 0.0;
    } else {
        $precio = (float)$precio; // convertir a double/float
    }
    $imagen = $imagenActual;

    if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['imagen']['tmp_name'];
        $origName = $_FILES['imagen']['name'];
        $size = (int)$_FILES['imagen']['size'];

        // Validaciones
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $permitidas)) {
            die('Extensión no permitida. Usa jpg, jpeg, png, gif o webp.');
        }
        if ($size > 2 * 1024 * 1024) { // Máx 2 MB
            die('Archivo demasiado grande (máx 2MB).');
        }

        // Crear nombre con timestamp
        $base = pathinfo($origName, PATHINFO_FILENAME);
        $base = preg_replace('/[^A-Za-z0-9 _.-]/u', '', $base);
        $nuevoNombre = $base . '_' . time() . '.' . $ext;

        // Mover archivo
        if (!move_uploaded_file($tmpName, $guardarProductos . $nuevoNombre)) {
            die('No se pudo guardar la portada en el servidor.');
        }

        // Guardamos solo el nombre
        $imagen = $nuevoNombre;
    }

    if ($accion === "crear") {
        $productoObj->addProducto($nombre, $descripcion, $precio, $stock, $imagen, $id_categoria);
    } elseif ($accion === 'editar' && $id_producto) {
        $productoObj->updateProducto($id_producto, $nombre, $descripcion, $precio, $stock, $imagen, $id_categoria);
    }

    header("Location: productos.php");
    exit;
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos · Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .img-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
    </style>

</head>
<body>
<?php include("menu.php"); ?>
<div class="container">
    <!-- Action bar superior -->
    <div class="d-flex align-items-center justify-content-between my-3">
        <h2 class="h4 mb-0">Gestión de productos</h2>
        <a class="btn btn-success d-flex align-items-center gap-2" href="?accion=crear">
            <i class="bi bi-plus-circle"></i> Añadir producto
        </a>
    </div>

    <div class="row g-4">
        <?php if ($mostrarFormulario): ?>
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header d-flex align-items-center justify-content-between">
            <span class="fw-semibold">
              <?= $accion === 'editar' ? 'Editar producto' : 'Alta de producto' ?>
            </span>
                        <a class="btn btn-sm btn-outline-secondary" href="productos.php">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="accion" value="<?= htmlspecialchars($accion ?? '') ?>">
                            <input type="hidden" name="id_producto"
                                   value="<?= htmlspecialchars($producto['id_producto']) ?>">
                            <input type="hidden" name="imagenActual"
                                   value="<?= htmlspecialchars($producto['imagen']) ?>">

                            <!-- Nombre -->
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control" required
                                       value="<?= htmlspecialchars($producto['nombre']) ?>">
                            </div>

                            <!-- Descripción -->
                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" class="form-control"
                                          rows="4"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                            </div>

                            <!-- Precio / Stock / Categoría -->
                            <div class="row g-3">
                                <div class="col-6 col-md-4">
                                    <label class="form-label">Precio</label>
                                    <div class="input-group">
                                        <span class="input-group-text">€</span>
                                        <input type="number" step="0.01" min="0" name="precio" class="form-control"
                                               required
                                               value="<?= htmlspecialchars($producto['precio']) ?>">
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="form-label">Stock</label>
                                    <input type="number" min="0" name="stock" class="form-control" required
                                           value="<?= htmlspecialchars($producto['stock']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Categoría</label>
                                    <select name="id_categoria" class="form-select" required>
                                        <?php foreach ($listaCategorias as $c): ?>
                                            <option value="<?= $c['id_categoria'] ?>"
                                                    <?= (int)$producto['id_categoria'] === (int)$c['id_categoria'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($c['categoria']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Imagen -->
                            <div class="mt-3">
                                <label class="form-label">Imagen</label>
                                <?php if (!empty($producto['imagen'])): ?>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="<?= $cargarProductos . htmlspecialchars($producto['imagen']) ?>"
                                             alt=""
                                             class="rounded border " style="max-height:80px">
                                        <small class="text-muted">Si subes una nueva, se reemplazará.</small>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="imagen" class="form-control "
                                       accept=".jpg,.jpeg,.png,.gif,.webp">
                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <?php if ($accion === 'editar'): ?>
                                    <button class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
                                <?php else: ?>
                                    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Guardar</button>
                                    <a class="btn btn-outline-secondary" href="productos.php">Cancelar</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- LISTADO -->
        <div class="<?= $mostrarFormulario ? 'col-md-7' : 'col-12' ?>">
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span class="fw-semibold">Listado de productos</span>
                    <form class="d-flex align-items-center gap-2" method="get">
                        <input type="hidden" name="accion" value="<?= htmlspecialchars($accion ?? '') ?>">
                        <select name="cat" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todas las categorías</option>
                            <?php
                            $catSel = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
                            foreach ($listaCategorias as $c):
                                ?>
                                <option value="<?= $c['id_categoria'] ?>" <?= $catSel === (int)$c['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['categoria']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th style="width:90px">Imagen</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th class="text-end" style="width:110px">Precio</th>
                                <th style="width:90px">Stock</th>
                                <th class="text-end" style="width:180px">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $items = $listaProductos;
                            if (!empty($catSel)) {
                                $items = array_values(array_filter($listaProductos, function ($it) use ($catSel) {
                                    return (int)$it['id_categoria'] === (int)$catSel;
                                }));
                            }
                            foreach ($items as $p):
                                ?>
                                <tr>
                                    <td>
                                        <?php if ($p['imagen']): ?>
                                            <img src="<?= $cargarProductos . htmlspecialchars($p['imagen']) ?>"
                                                 class="img-fluid rounded border img-preview" alt="">
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></td>
                                    <td>
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                      <?= htmlspecialchars($p['categoria']) ?>
                    </span>
                                    </td>
                                    <td class="text-end"><?= number_format($p['precio'], 2) ?> €</td>
                                    <td>
                                        <?php if ((int)$p['stock'] > 0): ?>
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle"><?= (int)$p['stock'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="?accion=editar&id=<?= $p['id_producto'] ?>">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEliminar"
                                                data-href="?accion=eliminar&id=<?= $p['id_producto'] ?>">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer small text-muted">
                    Total: <?= count($items) ?> producto(s)
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal genérico eliminación -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Confirmar
                    eliminación
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Seguro que deseas eliminar este producto? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="btnConfirmDelete" href="#" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Eliminar
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Rellena el href del botón de confirmación con el data-href del botón pulsado (modal)
    const modal = document.getElementById('modalEliminar');
    if (modal) {
        modal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const href = button?.getAttribute('data-href') || '#';
            const confirm = modal.querySelector('#btnConfirmDelete');
            if (confirm) confirm.setAttribute('href', href);
        });
    }
</script>
<?php include("footer.php"); ?>
</body>
</html>