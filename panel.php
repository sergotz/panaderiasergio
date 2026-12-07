<?php
require_once("encabezado.php");
require_once("conexion.php");

$resProd = $conexion->query("SELECT COUNT(*) AS total FROM productos");
$totalProductos = $resProd->fetch_assoc()["total"];

$resUser = $conexion->query("SELECT COUNT(*) AS total FROM usuarios");
$totalUsuarios = $resUser->fetch_assoc()["total"];

$resCli = $conexion->query("SELECT COUNT(*) AS total FROM clientes");
$totalClientes = $resCli->fetch_assoc()["total"];
?>

<div class="tarjetas">
    <div class="tarjeta">
        <h3>Productos registrados</h3>
        <p style="font-size: 28px; font-weight: bold; color: #663300;"><?php echo $totalProductos; ?></p>
    </div>
    <div class="tarjeta">
        <h3>Usuarios del sistema</h3>
        <p style="font-size: 28px; font-weight: bold; color: #663300;"><?php echo $totalUsuarios; ?></p>
    </div>
    <div class="tarjeta">
        <h3>Clientes registrados</h3>
        <p style="font-size: 28px; font-weight: bold; color: #663300;"><?php echo $totalClientes; ?></p>
    </div>
</div>

<?php
require_once("pie.php");
?>