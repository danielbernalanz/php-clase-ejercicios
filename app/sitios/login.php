<?php
session_start();
$nombre = $_SESSION['nombre'] ?? '';
$usuario = $_POST['usuario'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<h1>Ha sido conectado correctamente a la web</h1>
<?php
if ($usuario === '') {
    echo '<p style="color: red">Error en el ingreso</p';
} else {
    echo ' <h1>Ha sido conectado correctamente a la web</h1>';
}
?>
</body>
</html>
