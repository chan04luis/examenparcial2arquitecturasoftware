<h2>Detalle del Producto</h2>
<p><b>ID:</b> <?= $producto['id'] ?></p>
<p><b>Nombre:</b> <?= htmlspecialchars($producto['nombre']) ?></p>
<p><b>Precio:</b> $<?= number_format($producto['precio'], 2) ?></p>
<p><b>Categoría:</b> <?= htmlspecialchars($producto['categoria']) ?></p>
<p><b>Stock:</b> <?= $producto['stock'] ?></p>
<p><b>Fecha Registro:</b> <?= $producto['fecha_registro'] ?></p>
<a href="index.php?action=edit&id=<?= $producto['id'] ?>">Editar</a> |
<a href="index.php">Volver</a>
