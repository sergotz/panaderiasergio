<?php
require_once("encabezado.php");
require_once("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if ($nombre !== '') {
        if ($id !== '') {
            $stmt = $conexion->prepare("UPDATE clientes SET nombre = ?, telefono = ?, correo = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nombre, $telefono, $correo, $id);
            $stmt->execute();
        } else {
            $stmt = $conexion->prepare("INSERT INTO clientes (nombre, telefono, correo) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $telefono, $correo);
            $stmt->execute();
        }
    }
    header("Location: clientes.php");
    exit();
}

$clienteEditar = null;
if (isset($_GET['editar'])) {
    $idEditar = (int) $_GET['editar'];
    $resEdit = $conexion->query("SELECT * FROM clientes WHERE id = $idEditar");
    if ($resEdit && $resEdit->num_rows > 0) {
        $clienteEditar = $resEdit->fetch_assoc();
    }
}

$resultado = $conexion->query("SELECT * FROM clientes ORDER BY id DESC");
?>

<h2><?php echo $clienteEditar ? 'Editar Cliente' : 'Registrar Cliente'; ?></h2>

<form method="POST" action="clientes.php">
    <input type="hidden" name="id" value="<?php echo $clienteEditar['id'] ?? ''; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required value="<?php echo htmlspecialchars($clienteEditar['nombre'] ?? ''); ?>"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($clienteEditar['telefono'] ?? ''); ?>"><br><br>

    <label>Correo:</label><br>
    <input type="email" name="correo" value="<?php echo htmlspecialchars($clienteEditar['correo'] ?? ''); ?>"><br><br>

    <button type="submit"><?php echo $clienteEditar ? 'Guardar cambios' : 'Agregar cliente'; ?></button>
    <?php if ($clienteEditar): ?>
        <a href="clientes.php">Cancelar</a>
    <?php endif; ?>
</form>

<hr>

<h2>Lista de Clientes</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $fila['id']; ?></td>
                    <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                    <td>
                        <a href="clientes.php?editar=<?php echo $fila['id']; ?>">Editar</a> |
                        <a href="eliminar_cliente.php?id=<?php echo $fila['id']; ?>" onclick="return confirm('¿Eliminar este cliente?');">Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No hay clientes registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
require_once("pie.php");
?>