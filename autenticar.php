<?php
session_start();
require_once("conexion.php");
require_once("construye_URL.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["user"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $sql = "SELECT id_usuario, nombre, usuario, password, rol 
            FROM usuarios 
            WHERE usuario = ? AND password = ? AND estado = 'ACTIVO'";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $user, $password);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $registro = $resultado->fetch_assoc();
    $stmt->close();

    if ($registro) {
        session_regenerate_id(true);
        $_SESSION["id_usuario"] = $registro["id_usuario"];
        $_SESSION["user"] = $registro["usuario"];
        $_SESSION["rol"] = $registro["rol"];

        $url = $protocolo . $dominio . $carpeta . "/panel.php";
    } else {
        $url = $protocolo . $dominio . $carpeta . "/login.php?error=1";
    }

    header("Location: " . $url);
    exit();
}
?>