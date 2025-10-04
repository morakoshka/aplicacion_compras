<?php
//Conexión
$host = 'localhost';
$db   = 'empresa';
$user = 'root';
$pass = '';
$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die('Error de conexión (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// 2. Manejo de formulario: insertar nueva compra
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni    = intval($_POST['dni_cliente']);
    $codigo = intval($_POST['codigo_producto']);

    $stmt = $mysqli->prepare(
        "INSERT INTO compras (dni_cliente, codigo_producto) VALUES (?, ?)"
    );
    $stmt->bind_param('ii', $dni, $codigo);
    if ($stmt->execute()) {
        $message = 'Compra registrada correctamente.';
    } else {
        $message = 'Error al registrar la compra: ' . $stmt->error;
    }
    $stmt->close();
}

// 3. Consultas para poblar selects y lista de compras
// Clientes
$clientes = [];
$result = $mysqli->query("SELECT dni, nombre FROM cliente");
while ($row = $result->fetch_assoc()) {
    $clientes[] = $row;
}
$result->free();

// Productos
$productos = [];
$result = $mysqli->query("SELECT codigo, nombre FROM producto");
while ($row = $result->fetch_assoc()) {
    $productos[] = $row;
}
$result->free();

// Compras registradas
$compras = [];
$sql = "SELECT c.dni, c.nombre AS cliente, p.nombre AS producto
        FROM compras co
        JOIN cliente c ON co.dni_cliente = c.dni
        JOIN producto p ON co.codigo_producto = p.codigo";
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) {
    $compras[] = $row;
}
$result->free();

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registro de Compras</title>
  <link rel="stylesheet" href="estilo/estilo.css" />
</head>
<body>
  <header>
    <h1>Registro de Compras</h1>
    <nav>
      <ul>
        <li><a href="#">Inicio</a></li>
        <li><a href="#">Clientes</a></li>
        <li><a href="#">Productos</a></li>
        <li><a href="#">Proveedores</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="form-section">
      <h2>Registrar Compra</h2>
      <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>
      <form method="post">
        <label for="dni_cliente">Cliente:</label>
        <select id="dni_cliente" name="dni_cliente" required>
          <option value="">Selecciona...</option>
          <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['dni'] ?>">
              <?= htmlspecialchars($c['dni'] . ' – ' . $c['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="codigo_producto">Producto:</label>
        <select id="codigo_producto" name="codigo_producto" required>
          <option value="">Selecciona...</option>
          <?php foreach ($productos as $p): ?>
            <option value="<?= $p['codigo'] ?>">
              <?= htmlspecialchars($p['codigo'] . ' – ' . $p['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <button type="submit">Guardar Compra</button>
      </form>
    </section>

    <section class="list-section">
      <h2>Compras Registradas</h2>
      <?php if (count($compras) === 0): ?>
        <p>No hay compras registradas.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>DNI Cliente</th>
              <th>Cliente</th>
              <th>Producto</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($compras as $row): ?>
            <tr>
              <td><?= $row['dni'] ?></td>
              <td><?= htmlspecialchars($row['cliente']) ?></td>
              <td><?= htmlspecialchars($row['producto']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Registro de Compras</p>
  </footer>
</body>
</html>