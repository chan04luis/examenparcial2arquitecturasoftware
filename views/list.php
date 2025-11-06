<h2>Listado de Productos</h2>
<?php if (empty($productos)): ?>
  <p>No hay productos registrados.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Stock</th><th>Acciones</th>
    </tr>
    <?php foreach ($productos as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><a href="index.php?action=show&id=<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></a></td>
        <td>$<?= number_format($p['precio'], 2) ?></td>
        <td><?= htmlspecialchars($p['categoria']) ?></td>
        <td><?= $p['stock'] ?></td>
        <td>
          <a href="index.php?action=edit&id=<?= $p['id'] ?>">Editar</a> |
          <a href="index.php?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar producto?');">Eliminar</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
