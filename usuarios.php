<?php
require_once("encabezado.php");
require_once("conexion.php");

$mensaje = "";
$error = "";
$usuarioEditar = null;

if (isset($_GET["editar"])) {
    $idEditar = intval($_GET["editar"]);
    $stmt = $conexion->prepare("SELECT id_usuario, nombre, usuario, rol, estado FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $idEditar);
    $stmt->execute();
    $resEdit = $stmt->get_result();
    $usuarioEditar = $resEdit->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);
    $rol = trim($_POST["rol"]);
    $estado = trim($_POST["estado"]);

    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, usuario, password, rol, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $usuario, $password, $rol, $estado);
    
    try {
        if ($stmt->execute()) {
            $mensaje = "Usuario registrado correctamente.";
        }
    } catch (Exception $e) {
        $error = "Error: El nombre de usuario ya existe.";
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "actualizar") {
    $id_usuario = intval($_POST["id_usuario"]);
    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);
    $rol = trim($_POST["rol"]);
    $estado = trim($_POST["estado"]);

    try {
        if ($password !== "") {
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, usuario = ?, password = ?, rol = ?, estado = ? WHERE id_usuario = ?");
            $stmt->bind_param("sssssi", $nombre, $usuario, $password, $rol, $estado, $id_usuario);
        } else {
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, usuario = ?, rol = ?, estado = ? WHERE id_usuario = ?");
            $stmt->bind_param("ssssi", $nombre, $usuario, $rol, $estado, $id_usuario);
        }

        if ($stmt->execute()) {
            $mensaje = "Usuario actualizado correctamente.";
            if ($id_usuario === intval($_SESSION["id_usuario"])) {
                $_SESSION["user"] = $usuario;
                $_SESSION["rol"] = $rol;
            }
        }
        $stmt->close();
    } catch (Exception $e) {
        $error = "Error: El nombre de usuario ya está en uso por otra cuenta.";
    }
}

$resultado = $conexion->query("SELECT id_usuario, nombre, usuario, rol, estado FROM usuarios ORDER BY id_usuario DESC");
?>

<h2>Gestión de Usuarios</h2>

<?php if ($mensaje !== ""): ?>
    <p style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; font-weight: bold;">
        <?php echo $mensaje; ?>
    </p>
<?php endif; ?>

<?php if ($error !== ""): ?>
    <p style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; font-weight: bold;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>

<form action="usuarios.php" method="post">
    <h3><?php echo $usuarioEditar ? "Editar Usuario" : "Nuevo Usuario"; ?></h3>
    <input type="hidden" name="accion" value="<?php echo $usuarioEditar ? "actualizar" : "agregar"; ?>">
    
    <?php if ($usuarioEditar): ?>
        <input type="hidden" name="id_usuario" value="<?php echo $usuarioEditar["id_usuario"]; ?>">
    <?php endif; ?>
    
    <label for="nombre">Nombre completo:</label>
    <input type="text" id="nombre" name="nombre" value="<?php echo $usuarioEditar ? htmlspecialchars($usuarioEditar["nombre"]) : ""; ?>" required>
    
    <label for="usuario">Usuario (para iniciar sesión):</label>
    <input type="text" id="usuario" name="usuario" value="<?php echo $usuarioEditar ? htmlspecialchars($usuarioEditar["usuario"]) : ""; ?>" required>
    
    <label for="password">Contraseña <?php echo $usuarioEditar ? "(dejar en blanco para mantener la actual):" : ":"; ?></label>
    <input type="password" id="password" name="password" <?php echo $usuarioEditar ? "" : "required"; ?>>
    
    <label for="rol">Rol:</label>
    <select id="rol" name="rol">
        <option value="ADMIN" <?php echo ($usuarioEditar && $usuarioEditar["rol"] === "ADMIN") ? "selected" : ""; ?>>ADMIN</option>
        <option value="EMPLEADO" <?php echo ($usuarioEditar && $usuarioEditar["rol"] === "EMPLEADO") ? "selected" : ""; ?>>EMPLEADO</option>
    </select>
    
    <label for="estado">Estado:</label>
    <select id="estado" name="estado">
        <option value="ACTIVO" <?php echo ($usuarioEditar && $usuarioEditar["estado"] === "ACTIVO") ? "selected" : ""; ?>>ACTIVO</option>
        <option value="INACTIVO" <?php echo ($usuarioEditar && $usuarioEditar["estado"] === "INACTIVO") ? "selected" : ""; ?>>INACTIVO</option>
    </select>
    
    <button type="submit"><?php echo $usuarioEditar ? "Actualizar Usuario" : "Guardar Usuario"; ?></button>
    <?php if ($usuarioEditar): ?>
        <a href="usuarios.php" style="display: inline-block; margin-top: 10px; margin-left: 10px; color: #663300; text-decoration: none; font-weight: bold;">Cancelar</a>
    <?php endif; ?>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_usuario"]; ?></td>
                <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                <td><?php echo htmlspecialchars($fila["usuario"]); ?></td>
                <td><?php echo htmlspecialchars($fila["rol"]); ?></td>
                <td><?php echo htmlspecialchars($fila["estado"]); ?></td>
                <td style="white-space: nowrap;">
                    <a href="usuarios.php?editar=<?php echo $fila["id_usuario"]; ?>" 
                       style="display: inline-block; background-color: #d35400; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 2px;">
                        Editar
                    </a>
                    <?php if ($fila["id_usuario"] != $_SESSION["id_usuario"]): ?>
                        <a href="ElimiUsuario.php?id=<?php echo $fila["id_usuario"]; ?>" 
                           onclick="return confirm('¿Seguro que deseas eliminar este usuario?');"
                           style="display: inline-block; background-color: #c0392b; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 2px;">
                            Eliminar
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
require_once("pie.php");
?>