<?php
require_once "admin/includes/crudProductos.php";
$productoObj = new Productos();
if (!isset($_GET['id'])) {
    header("Location: index.php"); exit;
}
$id = (int) $_GET['id'];
$producto = $productoObj->getProductoById($id);
if (!$producto) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($producto['nombre']) ?> · Surf Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("menu.php"); ?>
<div class="container my-4">
  <div class="row">
    <div class="col-md-5">
      <img src="imagenes_producto/<?= htmlspecialchars($producto['imagen']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($producto['nombre']) ?>">
    </div>
    <div class="col-md-7">
      <h1 class="h3"><?= htmlspecialchars($producto['nombre']) ?></h1>
      <p class="text-muted mb-2"><?= htmlspecialchars($producto['categoria']) ?></p>
      <p><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
      <div class="d-flex align-items-center gap-3 my-3">
        <span class="display-6"><?= number_format($producto['precio'], 2) ?> €</span>
        <span class="badge bg-<?php echo ($producto['stock']>0?'success':'secondary'); ?>">
          <?php echo ($producto['stock']>0?'En stock':'Sin stock'); ?>
        </span>
      </div>
      <a href="index.php?cat=<?= (int)$producto['id_categoria'] ?>" class="btn btn-outline-primary">Ver más en la categoría</a>
    </div>
  </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>
