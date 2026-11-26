<?php
require('funciones.php');

$productos = [
        'lechuga' => ['unidades' => 200, 'precio' => 0.90],
        'tomates' => ['unidades' => 2000, 'precio' => 2.15],
        'cebollas' => ['unidades' => 3200, 'precio' => 0.49],
        'fresas' => ['unidades' => 4800, 'precio' => 4.50],
        'manzanas' => ['unidades' => 2500, 'precio' => 2.10],
];

$error = '';
$compra = [];
$cantidadesForm = [];

if (($_POST['enviar'] ?? '') === 'Comprar') {
    $cantidades = $_POST['cantidades'] ?? [];
    $cantidades = is_array($cantidades) ? $cantidades : [];

    foreach ($productos as $nombre => $detalles) {
        $valor = $cantidades[$nombre] ?? 0;

        if (!is_scalar($valor)) {
            $error = 'Cantidad no válida para ' . $nombre . '.';
            break;
        }

        $cantidadesForm[$nombre] = $valor;
        $valor = $valor === '' ? 0 : $valor;

        $cantidad = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0],
        ]);

        if ($cantidad === false) {
            $error = 'Cantidad no válida para ' . $nombre . '.';
            break;
        }

        if ($cantidad === 0) {
            continue;
        }

        if ($cantidad > $detalles['unidades']) {
            $error = 'No hay suficientes unidades de ' . $nombre . '.';
            break;
        }

        $compra[$nombre] = [
            'precio' => $detalles['precio'],
            'unidades' => $cantidad,
        ];
    }

    if ($error === '' && $compra === []) {
        $error = 'Selecciona al menos un producto.';
    }

    if ($error !== '') {
        $compra = [];
    } else {
        foreach ($compra as $nombre => $detalles) {
            $productos[$nombre]['unidades'] -= $detalles['unidades'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de productos</title>
    <style>
        .tienda {
            max-width: 550px;
            margin: 30px auto;
            padding: 25px;
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 12px;
            font-family: Verdana, sans-serif;
            color: #14532d;
        }

        .tienda h2 {
            text-align: center;
            color: #166534;
        }

        .tienda form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .tienda label {
            font-weight: bold;
        }

        .tienda input, .tienda select {
            padding: 10px;
            border: 1px solid #86efac;
            border-radius: 6px;
            font-size: 1rem;
            background: white;
            color: #222;
        }

        .producto {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dcfce7;
        }

        .producto-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .producto-info span {
            color: #166534;
            font-size: 0.9rem;
        }

        .producto input {
            width: 100px;
        }

        .tienda button {
            padding: 12px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .tienda button:hover {
            background: #15803d;
        }

        .factura {
            max-width: 550px;
            margin: 20px auto;
            padding: 15px;
            background: white;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            color: #222;
            font-family: Verdana, sans-serif;
        }

        .error {
            color: #b91c1c;
            border-color: #fca5a5;
            background: #fef2f2;
        }

        .exito {
            color: #15803d;
            border-color: #bbf7d0;
            background: #f0fdf4;
        }
    </style>
</head>
<body>

<?php if ($compra): ?>

    <div class="factura exito">
        <h2>Factura</h2>
        <?php get_invoice($compra); ?>
    </div>

    <div class="factura">
        <h2>Stock restante</h2>
        <?php get_report($productos); ?>
    </div>

    <p style="text-align: center;">
        <a href="tienda.php">Volver a la tienda</a>
    </p>

<?php else: ?>

    <?php if ($error !== ''): ?>
        <div class="factura error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif ?>

    <div class="tienda">
        <h2>Tienda de productos</h2>
        <form action="tienda.php" method="post">

            <p>Indica cuántas unidades quieres de cada producto:</p>

            <?php get_form($productos, $cantidadesForm); ?>

            <button type="submit" name="enviar" value="Comprar">Comprar</button>
        </form>
    </div>

<?php endif ?>


</body>
</html>
