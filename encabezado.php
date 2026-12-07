<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - Panadería Dulce Tentación</title>
    <link rel="stylesheet" href="css/estiloAplicacion.css">
    <link rel="stylesheet" href="css/estiloPanaderia.css">
</head>
<body>
    <div class="contenedor">
        <aside class="sidebar">
            <h2>Dulce Tentación</h2>
            <nav>
                <a href="panel.php">Inicio</a>
                <a href="productos.php">Productos</a>
                <a href="usuarios.php">Usuarios</a>
                <a href="clientes.php">Clientes</a>
            </nav>
        </aside>
        <div class="contenido">
            <header class="barra-superior">
                <h2>Panel de Administración</h2>
                <div class="usuario">
                    Bienvenido, <?php echo htmlspecialchars($_SESSION["user"]); ?> (<?php echo htmlspecialchars($_SESSION["rol"]); ?>)
                    <a href="cerrarSesion.php" class="cerrar" style="margin-left: 15px; text-decoration: none;">Cerrar sesión</a>
                </div>
            </header>
            <main class="principal">