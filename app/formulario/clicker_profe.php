<?php
if (isset($_POST['submit'])) {
    $nombre_nuevo = $_POST['nombre'];
    $accesos = $_POST['accesos'];
    $accesos = unserialize($accesos);
    $accesos[$nombre_nuevo] = isset($accesos[$nombre_nuevo]) ? $accesos[$nombre_nuevo] + 1 : 1;

    $msj ="";
    foreach ($accesos as $nombre => $clicks) {
        $plural = $clicks === 1 ? "" : "s";
        $msj .= "<h1> $nombre ha realizado $clicks clcik$plural</h1>";
    }
}else
    $accesos = [];
$accesos = serialize($accesos);
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<fieldset style="background-color: bisque;padding: 10px;margin-left: 30%;width: 60%">
    <legend>Datos de acceso</legend>
    <?= $msj ??"" ?>
    <form action="accesos.php" method="POST">
        <input type="text" name="nombre"><br/>
        <input type="hidden" name="accesos" value='<?=$accesos?>'>
        <input type="submit" value="Acceder" name="submit">

    </form>
</fieldset>

</body>
</html>