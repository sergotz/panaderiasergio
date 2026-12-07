<?php
$servername = "localhost";
$dbname = "panaderia";
$username = "root";
$password = "";

try {
    $conexion = new mysqli($servername, $username, $password, $dbname, 3306);
    if ($conexion->connect_error) {
        die("Fallo la conexion a causa: " . $conexion->connect_error);
    }
} catch (Exception $e) {
    die("No fue posible conectar con la base de datos: " . $e->getMessage());
}
?>