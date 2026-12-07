<?php
session_start();
require_once("construye_URL.php");

$_SESSION = [];
session_destroy();

$url = $protocolo . $dominio . $carpeta . "/login.php";
header("Location: " . $url);
exit();
?>