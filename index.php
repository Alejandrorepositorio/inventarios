<?php
require 'conexion.php';
session_start();

// Control de acceso - redirigir si no esta autenticado
if (!isset($_SESSION['user'])) {
    header('Location: test_api.html');
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario ABC</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <h1>Inventario ABC</h1>

  <!-- Mensaje de bienvenida y logout -->
  <p>👋 Bienvenido, <?= htmlspecialchars($_SESSION['user']['nombre']) ?> (<?= $_SESSION['user']['rol'] ?>)</p>
  <a href="logout.php" class="btn secondary">Cerrar sesión</a>

  <button id="btnAdd" class="btn primary">+ Agregar</button>
  <table>
    <thead><tr>
      <th>Código</th>
      <th>Nombre</th>
      <th>Categoría</th>
      <th>Precio</th>
      <th>Stock</th>
      <th></th>
    </tr></thead>
    <tbody>
    <?php
    // Consulta con JOIN para obtener nombre de categoria 
    $stmt = $pdo->query("SELECT p.*, c.nombre AS cat
                         FROM productos p
                         JOIN categorias c ON p.categoria_id = c.id");
    while ($row = $stmt->fetch()):
    ?>
    <tr data-id="<?= $row['id'] ?>">
      <td><?= $row['codigo'] ?></td>
      <td><?= $row['nombre'] ?></td>
      <td><?= $row['cat'] ?></td>
      <td>$<?= number_format($row['precio'], 2) ?></td>
      <td><?= $row['stock'] ?></td>
      <td>
        <button type="button" class="btn small edit">✏️</button>
        <button type="button" class="btn small delete">🗑️</button>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

 <!-- Modal para agregar/editar productos -->
  <div id="modal" class="hidden">
    <form id="formProducto">
      <h2 id="modalTitle">Nuevo Producto</h2>
      <input type="hidden" name="id">
      <input required name="codigo" placeholder="Código">
      <input required name="nombre" placeholder="Nombre">
      <select required name="categoria_id">
        <?php
        foreach ($pdo->query("SELECT * FROM categorias") as $cat):
          echo "<option value='{$cat['id']}'>{$cat['nombre']}</option>";
        endforeach;
        ?>
      </select>
  
      <input required name="precio" type="number" step="0.01" placeholder="Precio">
      <input required name="stock" type="number" placeholder="Stock">
      <button type="submit" class="btn primary">Guardar</button>
      <button type="button" class="btn secondary" id="btnCancel">Cancelar</button>
    </form>
  </div>
  <script src="js/app.js"></script>
</body>
</html>