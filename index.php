<?php
require_once "admin/includes/crudProductos.php";
$productoObj = new Productos();

$cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$heroImage = "imagenes_hero/120420_Apple_World_Surf_League_Docuseries_Big_Image_01_big_image_post.jpg.large.jpg";

// Imágenes según categoría
$imagenesCategorias = [
        1 => "imagenes_hero/tablas.webp",
        2 => "imagenes_hero/neoprenos.webp",
        3 => "imagenes_hero/bañadores.webp",
        4 => "imagenes_hero/accesorios.webp",
        5 => "imagenes_hero/escuela.webp"
];

// Si se pasa una categoría, usa su imagen
if (isset($_GET['cat'])) {
    $productos = $productoObj->getByCategoria($cat);
    $tituloCat = $productoObj->getNombreCategoria($cat);

    if (isset($imagenesCategorias[$cat])) {
        $heroImage = $imagenesCategorias[$cat];
    }
} else {
    $productosPop = $productoObj->getPopular(4);
    $productosNew = $productoObj->getRecientes(8);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Surf Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(rgba(0,0,0,.35), rgba(0,0,0,.35)), url('<?= $heroImage ?>') center/cover no-repeat;
            min-height: 48vh;
            color: #fff;
            display:flex;
            align-items:center;
            transition: background-image 0.5s ease-in-out;
        }
        .img-thumb {
            width: 500px;
            height: 500px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
<?php include("menu.php"); ?>

<section class="hero mb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <?php if ($cat): ?>
                    <h1 class="display-5 fw-bold"><?= htmlspecialchars($tituloCat) ?></h1>
                    <p class="lead">Descubre nuestra selección de <?= htmlspecialchars(strtolower($tituloCat)) ?>.</p>
                <?php else: ?>
                    <h1 class="display-5 fw-bold">Tu tienda de surf online</h1>
                    <p class="lead">Tablas, neoprenos, accesorios y clases. Prepárate para tu próxima ola.</p>
                    <a href="?cat=1" class="btn btn-primary btn-lg me-2">Ver Tablas</a>
                    <a href="?cat=2" class="btn btn-outline-light btn-lg">Neoprenos</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <?php if ($cat): ?>
        <h3 class="mb-3"><?= htmlspecialchars($tituloCat) ?></h3>
        <div class="row">
            <?php foreach ($productos as $p): ?>
                <div class="col-md-3 text-center mb-4">
                    <a href="producto.php?id=<?= $p['id_producto'] ?>">
                        <img src="imagenes_producto/<?= htmlspecialchars($p['imagen']) ?>" class="img-fluid rounded img-thumb" alt="<?= htmlspecialchars($p['nombre']) ?>">
                    </a>
                    <p class="mt-2 mb-0 fw-semibold"><?= htmlspecialchars($p['nombre']) ?></p>
                    <small class="text-muted"><?= number_format($p['precio'],2) ?> €</small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <h3 class="mb-3">Populares</h3>
        <div class="row">
            <?php foreach ($productosPop as $p): ?>
                <div class="col-md-3 text-center mb-4">
                    <a href="producto.php?id=<?= $p['id_producto'] ?>">
                        <img src="imagenes_producto/<?= htmlspecialchars($p['imagen']) ?>" class="img-fluid rounded img-thumb" alt="<?= htmlspecialchars($p['nombre']) ?>">
                    </a>
                    <p class="mt-2 mb-0 fw-semibold"><?= htmlspecialchars($p['nombre']) ?></p>
                    <small class="text-muted"><?= number_format($p['precio'],2) ?> €</small>
                </div>
            <?php endforeach; ?>
        </div>

        <h3 class="mb-3">Novedades</h3>
        <div class="row">
            <?php foreach ($productosNew as $p): ?>
                <div class="col-md-3 text-center mb-4">
                    <a href="producto.php?id=<?= $p['id_producto'] ?>">
                        <img src="imagenes_producto/<?= htmlspecialchars($p['imagen']) ?>" class="img-fluid rounded img-thumb" alt="<?= htmlspecialchars($p['nombre']) ?>">
                    </a>
                    <p class="mt-2 mb-0 fw-semibold"><?= htmlspecialchars($p['nombre']) ?></p>
                    <small class="text-muted"><?= number_format($p['precio'],2) ?> €</small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include("footer.php"); ?>
</body>
</html>
