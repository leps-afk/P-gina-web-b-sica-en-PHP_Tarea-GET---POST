<?php
//RECIBIR DATOS CON GET
$seccion = $_GET["seccion"] ?? "No definida";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibir GET</title>
</head>
<body>

    <h1>DATOS RECIBIDOS CON GET</h1>

    <p>Sección seleccionada:</p>

    <strong><?php echo $seccion; ?></strong>

    <br><br>

    <a href="index.php">Volver</a>

</body>
</html>