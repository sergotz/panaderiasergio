<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

require_once("conexion.php");

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    // Evitar que el usuario se elimine a sí mismo
    if ($id !== intval($_SESSION["id_usuario"])) {
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: usuarios.php");
exit();
?>