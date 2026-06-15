<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>página web básica en PHP con GET-POST</title>
</head>
<body>

    <h1>Unidad Educativa Fiscal "Durán"</h1>

    <hr>

    <h2>Navegación con GET</h2>
    <p>Haz clic en un enlace:</p>

    <a href="recibir_get.php?seccion=Inicio">Inicio</a><br>
    <a href="recibir_get.php?seccion=Unidades">Unidades</a><br>
    <a href="recibir_get.php?seccion=Contacto">Contacto</a>

    <hr>

    <h2>Formulario de Contacto (POST)</h2>

    <form method="POST" action="recibir_post.php">

        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo electrónico:</label><br>
        <input type="email" name="correo"><br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>