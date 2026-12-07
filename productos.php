<?php
require_once("encabezado.php");
require_once("conexion.php");

$mensaje = "";

// Guardar nuevo producto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio = floatval($_POST["precio"]);
    $cantidad = intval($_POST["cantidad"]);
    
    $nombreImagen = "default.jpg";
    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
        $nombreImagen = basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], "img/" . $nombreImagen);
    }

    $stmt = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, cantidad, imagen) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $cantidad, $nombreImagen);
    if ($stmt->execute()) {
        $mensaje = "Producto agregado correctamente.";
    }
    $stmt->close();
}

$resultado = $conexion->query("SELECT * FROM productos ORDER BY id_producto DESC");
?>

<h2>Gestión de Productos</h2>

<?php if ($mensaje !== ""): ?>
    <p style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; font-weight: bold;">
        <?php echo $mensaje; ?>
    </p>
<?php endif; ?>

<form action="productos.php" method="post" enctype="multipart/form-data">
    <h3>Nuevo Producto</h3>
    <input type="hidden" name="accion" value="agregar">
    
    <label for="nombre">Nombre del pan:</label>
    <input type="text" id="nombre" name="nombre" required>
    
    <label for="descripcion">Descripción:</label>
    <textarea id="descripcion" name="descripcion" required></textarea>
    
    <label for="precio">Precio ($):</label>
    <input type="number" id="precio" name="precio" step="0.01" min="0" required>
    
    <label for="cantidad">Existencias (cantidad):</label>
    <input type="number" id="cantidad" name="cantidad" min="0" required>
    
    <label for="imagen">Imagen del producto:</label>
    <input type="file" id="imagen" name="imagen" accept="image/*" required>
    
    <button type="submit">Guardar Producto</button>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_producto"]; ?></td>
                <td>
                    <img src="img/<?php echo htmlspecialchars($fila["imagen"]); ?>" alt="<?php echo htmlspecialchars($fila["nombre"]); ?>" style="width: 60px; height: 45px; object-fit: cover; border-radius: 5px;">
                </td>
                <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                <td><?php echo htmlspecialchars($fila["descripcion"]); ?></td>
                <td>$<?php echo number_format($fila["precio"], 2); ?></td>
                <td><?php echo $fila["cantidad"]; ?></td>
                <td>
                    <a href="ElimiProducto.php?id=<?php echo $fila["id_producto"]; ?>" 
                       onclick="return confirm('¿Seguro que deseas eliminar este producto?');"
                       style="background-color: #c0392b; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 13px;">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
require_once("pie.php");
?>