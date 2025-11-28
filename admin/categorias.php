<?php
require_once "includes/sessions.php";
require_once "includes/crudCategorias.php";

$ses = new Sessions();
if (!$ses->comprobarSesion()) { header("Location: ../login.php"); exit; }

$cat = new Categorias();

// Acción/ID
$accion = $_POST['accion'] ?? $_GET['accion'] ?? null;
$id     = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id_categoria'] ?? 0);

// Mostrar formulario solo en crear/editar
$mostrarFormulario = ($accion === 'crear') || ($accion === 'editar' && !empty($id));

// Eliminar
if ($accion === 'eliminar' && $id) {
    $ok = $cat->eliminarCategoria($id);
    if (!$ok) {
        header("Location: categorias.php?err=fk");
    } else {
        header("Location: categorias.php?ok=1");
    }
    exit;
}

// Modelo vacío o cargar para edición
$categoria = [
        'id_categoria' => '',
        'categoria'    => ''
];
if ($accion === 'editar' && $id) {
    $categoria = $cat->getById($id);
}

// POST crear/editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = (int)($_POST['id_categoria'] ?? 0);
    $nombre  = trim($_POST['categoria'] ?? '');

    if ($id_post > 0) {
        $cat->updateCategoria($id_post, $nombre);
    } else {
        $cat->addCategoria($nombre);
    }
    header("Location: categorias.php?ok=1");
    exit;
}

$lista = $cat->showCategorias();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías · Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php include("menu.php"); ?>

<div class="container">

    <!-- Alerts -->
    <?php if (!empty($_GET['ok'])): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            Cambios guardados correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($_GET['err']) && $_GET['err'] === 'fk'): ?>
        <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
            No se puede eliminar la categoría porque tiene productos asociados.
            Elimina o reasigna esos productos antes de borrar la categoría.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <!-- Action bar -->
    <div class="d-flex align-items-center justify-content-between my-3">
        <h2 class="h4 mb-0">Gestión de categorías</h2>
        <a class="btn btn-success d-flex align-items-center gap-2" href="?accion=crear">
            <i class="bi bi-plus-circle"></i> Añadir categoría
        </a>
    </div>

    <div class="row g-4">
        <?php if ($mostrarFormulario): ?>
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-semibold"><?= $accion === 'editar' ? 'Editar categoría' : 'Nueva categoría' ?></span>
                        <a class="btn btn-sm btn-outline-secondary" href="categorias.php">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="accion" value="<?= htmlspecialchars($accion ?? '') ?>">
                            <input type="hidden" name="id_categoria" value="<?= htmlspecialchars($categoria['id_categoria']) ?>">

                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="categoria" class="form-control" required
                                       value="<?= htmlspecialchars($categoria['categoria']) ?>">
                            </div>

                            <div class="d-flex gap-2">
                                <?php if ($accion === 'editar'): ?>
                                    <button class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
                                <?php else: ?>
                                    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Guardar</button>
                                <?php endif; ?>
                                <a class="btn btn-outline-secondary" href="categorias.php">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Listado -->
        <div class="<?= $mostrarFormulario ? 'col-md-7' : 'col-12' ?>">
            <div class="card shadow-sm">
                <div class="card-header">
                    <span class="fw-semibold">Listado de categorías</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th style="width:80px">#</th>
                                <th>Nombre</th>
                                <th class="text-end" style="width:220px">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($lista as $c): ?>
                                <tr>
                                    <td><?= (int)$c['id_categoria'] ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($c['categoria']) ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="?accion=editar&id=<?= (int)$c['id_categoria'] ?>">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </a>
                                        <a class="btn btn-sm btn-outline-danger"
                                           href="?accion=eliminar&id=<?= (int)$c['id_categoria'] ?>"
                                           onclick="return confirm('¿Eliminar esta categoría?')">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer small text-muted">
                    Total: <?= count($lista) ?> categoría(s)
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>
