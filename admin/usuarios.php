<?php
require_once "includes/sessions.php";
require_once "includes/crudUsuarios.php";

$ses = new Sessions();
if (!$ses->comprobarSesion()) { header("Location: ../login.php"); exit; }

// Mostrar error si no eres admin y no dejar entrar
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: index.php?err=permiso");
    exit;
}

$usr = new Usuarios();

// Acción e ID
$accion = $_POST['accion'] ?? $_GET['accion'] ?? null;
$id_usuario = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id_usuario'] ?? 0);
$mostrarFormulario = ($accion === 'crear') || ($accion === 'editar' && !empty($id_usuario));

// Evitar borrarse a sí misma
$currentUserId = (int)($_SESSION['user_id'] ?? 0);

// Eliminar
if ($accion === 'eliminar' && $id_usuario) {
    if ($id_usuario === $currentUserId) {
        header("Location: usuarios.php?err=self");
        exit;
    }
    $usr->eliminarUsuario($id_usuario);
    header("Location: usuarios.php?ok=1");
    exit;
}

// Modelo vacío o cargar para edición
$usuario = [
        'id_usuario' => '',
        'nombre' => '',
        'email' => '',
        'rol' => 'editor'
];
if ($accion === 'editar' && $id_usuario) {
    $usuario = $usr->getById($id_usuario);
    if (!$usuario) {
        header("Location: usuarios.php?err=notfound");
        exit;
    }
}

// Procesar form crear/editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post  = (int)($_POST['id_usuario'] ?? 0);
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rol      = $_POST['rol'] ?? 'editor';
    $rol      = ($rol === 'admin') ? 'admin' : 'editor';

    if ($id_post > 0) {
        $ok = $usr->updateUsuario($id_post, $nombre, $email, $password, $rol);
    } else {
        if ($password === '') {
            header("Location: usuarios.php?accion=crear&err=pwd");
            exit;
        }
        $ok = $usr->addUsuario($nombre, $email, $password, $rol);
    }

    if (!$ok) {
        header("Location: usuarios.php?err=email");
        exit;
    }
    header("Location: usuarios.php?ok=1");
    exit;
}

$lista = $usr->showUsuarios();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios · Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php include("menu.php"); ?>

<div class="container">

    <!-- Alerts -->
    <?php if (!empty($_GET['ok'])): ?>
        <div class="alert alert-success mt-3">Cambios guardados correctamente.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['err']) && $_GET['err']==='email'): ?>
        <div class="alert alert-warning mt-3">El email ya está en uso por otro usuario.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['err']) && $_GET['err']==='self'): ?>
        <div class="alert alert-warning mt-3">No puedes eliminar tu propio usuario.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['err']) && $_GET['err']==='pwd'): ?>
        <div class="alert alert-warning mt-3">La contraseña es obligatoria al crear un usuario.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['err']) && $_GET['err']==='notfound'): ?>
        <div class="alert alert-danger mt-3">Usuario no encontrado.</div>
    <?php endif; ?>

    <!-- Action bar -->
    <div class="d-flex align-items-center justify-content-between my-3">
        <h2 class="h4 mb-0">Gestión de usuarios</h2>
        <a class="btn btn-success d-flex align-items-center gap-2" href="?accion=crear">
            <i class="bi bi-plus-circle"></i> Añadir usuario
        </a>
    </div>

    <div class="row g-4">
        <?php if ($mostrarFormulario): ?>
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-semibold"><?= $accion === 'editar' ? 'Editar usuario' : 'Nuevo usuario' ?></span>
                        <a class="btn btn-sm btn-outline-secondary" href="usuarios.php">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="accion" value="<?= htmlspecialchars($accion ?? '') ?>">
                            <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario']) ?>">

                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control" required
                                       value="<?= htmlspecialchars($usuario['nombre']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required
                                       value="<?= htmlspecialchars($usuario['email']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" <?= $accion==='crear' ? 'required' : '' ?>>
                                <?php if ($accion==='editar'): ?>
                                    <div class="form-text">Déjala vacía para mantener la contraseña actual.</div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rol</label>
                                <select name="rol" class="form-select" required>
                                    <option value="editor" <?= ($usuario['rol']==='editor') ? 'selected' : '' ?>>Editor</option>
                                    <option value="admin"  <?= ($usuario['rol']==='admin')  ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <?php if ($accion === 'editar'): ?>
                                    <button class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
                                <?php else: ?>
                                    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Guardar</button>
                                <?php endif; ?>
                                <a class="btn btn-outline-secondary" href="usuarios.php">Cancelar</a>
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
                    <span class="fw-semibold">Listado de usuarios</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th style="width:70px">#</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th style="width:120px">Rol</th>
                                <th class="text-end" style="width:220px">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($lista as $u): ?>
                                <tr>
                                    <td><?= (int)$u['id_usuario'] ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($u['nombre']) ?></td>
                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                    <span class="badge <?= $u['rol']==='admin' ? 'bg-primary' : 'bg-secondary' ?>">
                      <?= htmlspecialchars($u['rol']) ?>
                    </span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="?accion=editar&id=<?= (int)$u['id_usuario'] ?>">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </a>
                                        <?php if ((int)$u['id_usuario'] !== $currentUserId): ?>
                                            <a class="btn btn-sm btn-outline-danger"
                                               href="?accion=eliminar&id=<?= (int)$u['id_usuario'] ?>"
                                               onclick="return confirm('¿Eliminar este usuario?')">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                                <i class="bi bi-lock"></i> Eliminar
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer small text-muted">
                    Total: <?= count($lista) ?> usuario(s)
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>