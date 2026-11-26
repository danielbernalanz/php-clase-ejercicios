<?php
require 'vendor/autoload.php';
use Stichoza\GoogleTranslate\GoogleTranslate;

// 1. Obtener el idioma de la URL (ej: index.php?lang=en). Por defecto 'es'
$idioma = $_GET['lang'] ?? 'es';

// Solo instanciamos el traductor si el idioma elegido no es español
$translation = ($idioma !== 'es') ? new GoogleTranslate($idioma, 'es') : null;

function validar(): array {
    $mensaje = [];
    if (($_POST['f1'] ?? '') == '') {
        $mensaje[] = 'El nombre no puede estar vacio';
    }
    if (($_POST['f2'] ?? '') == '') {
        $mensaje[] = 'El telefono no puede estar vacio';
    }
    if (($_POST['f2'] ?? '') != '' && !is_numeric($_POST['f2'])) {
        $mensaje[] = 'El telefono debe ser numerico';
    }
    return $mensaje;
}

$agenda = isset($_POST['f3']) ? unserialize($_POST['f3']) : [];
$errores = [];

if (isset($_POST['b1'])) {
    $errores = validar();
    if (empty($errores)) {
        $agenda[$_POST['f1']] = $_POST['f2'];
    }
} elseif (isset($_POST['b2'])) {
    $agenda = [];
}

$agenda_serializada = serialize($agenda);
?>
<!DOCTYPE HTML>
<html lang="<?php echo htmlspecialchars($idioma); ?>">
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <title>Agenda de contactos</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            min-height: 100vh;
            margin: 0;
            padding: 40px 20px;
            color: #334155;
        }
        header {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            color: #4338ca;
            margin-bottom: 30px;
        }
        fieldset {
            background: white;
            max-width: 550px;
            margin: auto;
            padding: 30px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.10);
        }
        legend {
            font-size: 22px;
            font-weight: bold;
            color: #4338ca;
            padding: 0 10px;
        }
        label {
            display: inline-block;
            margin: 12px 0 7px;
            font-weight: 600;
            color: #475569;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            margin-bottom: 10px;
            transition: 0.3s;
            box-sizing: border-box;
        }
        input[type="text"]:focus {
            border-color: #6366f1;
            box-shadow: 0 0 5px rgba(99, 102, 241, 0.3);
        }
        input[type="submit"] {
            padding: 12px 18px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background: #4f46e5;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #3730a3;
            transform: translateY(-2px);
        }
        input[name="b2"] {
            background: #ef4444;
        }
        input[name="b2"]:hover {
            background: #b91c1c;
        }
        input[type="submit"]:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
        }
        .c1 {
            margin-top: 25px;
            padding: 18px;
            background: #f8fafc;
            border-radius: 10px;
            border-left: 4px solid #6366f1;
            line-height: 2;
            overflow-wrap: anywhere;
        }
        hr {
            border: none;
            border-top: 1px solid #cbd5e1;
            margin-top: 30px;
        }
        @media (max-width: 600px) {
            body { padding: 25px 12px; }
            header { font-size: 23px; }
            fieldset { padding: 20px; }
            input[type="submit"] { width: 100%; }
        }
    </style>
</head>
<body>
<?php ob_start(); ?>
<header>
    Agenda de contactos: <?php echo count($agenda) . ' contactos'; ?>
</header>
<fieldset>
    <legend>Nuevo Contacto</legend>
    <!-- 2. Mantenemos el parámetro lang en el action del formulario -->
    <form action="index.php?lang=<?php echo urlencode($idioma); ?>" method="post">
        <br>
        <label for="f1">Nombre</label>
        <input type="text" id="f1" name="f1" size="15"/><br/>
        <label for="f2">Teléfono</label>
        <input type="text" id="f2" name="f2" size="15"/><br/>
        <input type="submit" value="Añadir contacto" name="b1">
        <?php if (empty($agenda)): ?>
            <input type="submit" value="Eliminar contactos" name="b2" disabled>
        <?php else: ?>
            <input type="submit" value="Eliminar contactos" name="b2">
        <?php endif; ?>
        <input type="hidden" name="f3" value='<?php echo htmlspecialchars($agenda_serializada, ENT_QUOTES); ?>'>
    </form>
    <div class="c1">
        <?php
        if (isset($_POST['b1'])) {
            foreach ($errores as $mensaje) {
                echo $mensaje . '<br>';
            }
        }
        ?>
        __X1__
    </div>
</fieldset>
<div style="clear:both"></div>
<hr/>
</body>
</html>
<?php
$contenido = ob_get_clean();

// 3. Traducir solo si el idioma es distinto a español
if ($translation !== null) {
    $contenido = $translation->translate($contenido);
}

// 4. Construir la lista real de contactos sin traducir
$lista_contactos = '';
foreach ($agenda as $nombre => $telefono) {
    $lista_contactos .= htmlspecialchars($nombre) . ': ' . htmlspecialchars($telefono) . '<br/>';
}

// 5. Reemplazar el marcador e imprimir el resultado final
echo str_replace('__X1__', $lista_contactos, $contenido);
?>
