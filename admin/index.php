<?php
require_once "includes/sessions.php";
$ses = new Sessions();
if (!$ses->comprobarSesion()) { header("Location: ../login.php"); exit; }

$nombre = $_SESSION['user_name'] ?? 'Usuario';
$rol    = $_SESSION['user_role'] ?? 'editor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel · Surf Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Hero */
        .hero-admin {
            background: linear-gradient(135deg, rgba(53,155,186,.95), rgba(168,216,233,.9)),
            url('../imagenes_hero/tablas.jpg') center/cover no-repeat;
            border-radius: 16px;
            padding: 32px;
            color: #0b2b33;
            box-shadow: 0 10px 25px rgba(0,0,0,.07);
        }
        .hero-admin h1, .hero-admin p { color: #062026; }
        .badge-rol {
            background: rgba(255,255,255,.6);
            color:#063945;
            border:1px solid rgba(255,255,255,.8);
            font-weight:600;
        }

        /* Cards */
        .admin-card {
            border: 1px solid #eaf3f6;
            border-radius: 14px;
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
            overflow: hidden;
        }
        .admin-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(0,0,0,.08);
            border-color: #d6ecf3;
        }
        .admin-card .icon-wrap {
            width: 56px; height: 56px;
            display: grid; place-items: center;
            border-radius: 12px;
        }
        .icon-products  { background: rgba(0,123,255,.12); color:#0d6efd; }
        .icon-cats      { background: rgba(25,135,84,.12); color:#198754; }
        .icon-users     { background: rgba(255,193,7,.18); color:#B88200; }
        .admin-card .card-footer {
            background: linear-gradient(90deg, rgba(255,255,255,.6), rgba(255,255,255,.85));
            border-top: 1px solid #eef4f6;
        }

        /* Botones */
        .btn-ocean {
            background:#359bba; border:none;
        }
        .btn-ocean:hover { background:#2b8ba7; }
        .link-more {
            text-decoration: none; font-weight:600;
        }
        .link-more i { transition: transform .15s ease; }
        .link-more:hover i { transform: translateX(3px); }
    </style>
</head>
<body>

<?php if (!empty($_GET['err']) && $_GET['err'] === 'permiso'): ?>
    <div class="container">
        <div class="alert alert-warning mt-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            No tienes permisos para acceder a la gestión de usuarios.
        </div>
    </div>
<?php endif; ?>

<?php include("menu.php"); ?>

<div class="container my-4">

    <!-- CABECERA -->
    <section class="hero-admin mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div class="me-3">
                <h1 class="h3 mb-1">Panel de administración</h1>
                <p class="mb-2">Gestiona contenido de tu Surf Shop: productos, categorías y usuarios.</p>
                <span class="badge badge-rol">
          <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($nombre) ?> · Rol: <?= htmlspecialchars($rol) ?>
        </span>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="productos.php?accion=crear" class="btn btn-light">
                    <i class="bi bi-plus-circle me-1"></i> Nuevo producto
                </a>
                <a href="../index.php" class="btn btn-outline-light">
                    <i class="bi bi-shop me-1"></i> Ver tienda
                </a>
            </div>
        </div>
    </section>

    <!-- CARDS -->
    <div class="row g-4">
        <!-- Productos -->
        <div class="col-md-4">
            <div class="card admin-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-wrap icon-products me-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Productos</h5>
                            <small class="text-muted">Crear, editar, eliminar</small>
                        </div>
                    </div>
                    <p class="card-text">Gestiona tablas de surf, neoprenos, bañadores y accesorios.</p>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="productos.php" class="btn btn-ocean btn-sm text-white">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                    </a>
                    <a href="productos.php?accion=crear" class="link-more">
                        Nuevo <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Categorías -->
        <div class="col-md-4">
            <div class="card admin-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-wrap icon-cats me-3">
                            <i class="bi bi-tags fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Categorías</h5>
                            <small class="text-muted">Crear, editar, eliminar</small>
                        </div>
                    </div>
                    <p class="card-text">Organiza el catálogo por familias para mejorar la navegación.</p>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="categorias.php" class="btn btn-success btn-sm text-white">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                    </a>
                    <a href="categorias.php?accion=crear" class="link-more">
                        Nueva <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Usuarios -->
        <div class="col-md-4">
            <div class="card admin-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-wrap icon-users me-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Usuarios</h5>
                            <small class="text-muted">Crear, editar, eliminar</small>
                        </div>
                    </div>
                    <p class="card-text">Gestión de cuentas del panel (solo administradores).</p>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <?php if ($rol === 'admin'): ?>
                        <a href="usuarios.php" class="btn btn-warning btn-sm text-dark">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                        </a>
                        <span class="small text-muted">Acceso total</span>
                    <?php else: ?>
                        <a href="usuarios.php" class="btn btn-outline-secondary btn-sm disabled" aria-disabled="true">
                            <i class="bi bi-lock me-1"></i> Sin permisos
                        </a>
                        <a href="index.php?err=permiso" class="link-more text-muted">Más info</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include("footer.php"); ?>
</body>
</html>
