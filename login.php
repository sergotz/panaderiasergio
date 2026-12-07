<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Panadería</title>
    <link rel="stylesheet" href="css/estiloAplicacion.css">
    <link rel="stylesheet" href="css/estiloPanaderia.css">
</head>
<body>
    <section>
        <form action="autenticar.php" method="post" enctype="multipart/form-data">
            <h2 class="tituloPanel">Panadería El Trigo</h2>
            <p class="centrado">Acceso al sistema</p>
            <p>
                <span id="mensajeError1" style="display: none; color: red; font-weight: bold">
                    Error: Usuario o contraseña incorrectos.
                </span>
            </p>
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="user" placeholder="Ingresa tu usuario" required>
            
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
            
            <button type="submit">Iniciar sesión</button>
        </form>
    </section>

    <script>
        const parametros = new URLSearchParams(window.location.search);
        const error = parametros.get("error");
        if (error == "1") {
            document.getElementById("mensajeError1").style.display = "block";
        }
    </script>
</body>
</html>