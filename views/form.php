<h2><?= isset($producto['id']) ? 'Editar' : 'Nuevo' ?> Producto</h2>

<form method="post" action="index.php?action=<?= isset($producto['id']) ? 'update' : 'store' ?>">
  <?php if (isset($producto['id'])): ?>
    <input type="hidden" name="id" value="<?= $producto['id'] ?>">
  <?php endif; ?>

  <label>Nombre:</label><br>
  <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>"><br>

  <label>Precio:</label><br>
  <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>"><br>

  <label>Categoría:</label><br>
  <input type="text" name="categoria" value="<?= htmlspecialchars($producto['categoria']) ?>"><br>

  <label>Stock:</label><br>
  <input type="number" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>"><br><br>

  <button type="submit">Guardar</button>
  <a href="index.php">Cancelar</a>
</form>

<?php if (!empty($errores)): ?>
  <div class="error">
    <ul>
      <?php foreach ($errores as $e): ?><li><?= $e ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
