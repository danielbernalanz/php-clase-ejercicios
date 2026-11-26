<?php
    if (isset($_POST['submit'])) {
        $nombre = $_POST['nombre'];
        $password = $_POST['password'];
        if ($nombre == '' || $password == '') {
            $_SESSION['nombre'] = $nombre;
            header('location: index.php');
            exit();
        } else {
            $mensaje = "<span style='color: red'> Error en el ingreso </span>";
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>

<form action="sitios/login.php" method="POST">
    <label for="usuario">Usuario:</label><br>
    <input type="text" id="usuario" name="usuario" required><br><br>

    <label for="password">Contraseña:</label><br>
    <input type="password" id="password" name="password" required><br><br>

    <button type="submit">Entrar</button>
</form>

</body>
</html>

