<?php
//RECIBIR DATOS CON POST
$nombre = $_POST["nombre"] ?? "";
$correo = $_POST["correo"] ?? "";

?>

<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos POST</title>
</head>
<body>

    <h1>DATOS RECIBIDOS CON POST</h1>

    <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>

    <p><strong>Correo:</strong> <?php echo $correo; ?></p>

    <br>

    <a href="index.php">Volver</a>

</body>
</html>