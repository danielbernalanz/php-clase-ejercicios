<?php
function get_invoice(array $productos): void
{
    $totalFactura = 0;

    foreach ($productos as $producto => $detalles) {
        $precio = $detalles['precio'];
        $unidades = $detalles['unidades'];
        $total = $precio * $unidades;
        $totalFactura += $total;

        echo "Nombre: " . ucfirst($producto) . "<br>";
        echo "Precio: " . number_format($precio, 2, ',', '.') . " €<br>";
        echo "Cantidad: " . $unidades . "<br>";
        echo "Total: " . number_format($total, 2, ',', '.') . " €<br><br>";
    }

    echo "<strong>Total factura: " . number_format($totalFactura, 2, ',', '.') . " €</strong><br>";
}

function get_report(array $productos): void
{
    foreach ($productos as $producto => $detalles) {
        $unidades = $detalles['unidades'];
        $texto = $unidades === 1 ? 'queda 1 unidad' : "quedan $unidades unidades";

        echo ucfirst($producto) . ": $texto<br>";
    }
}

function get_form(array $productos, array $cantidades = []): void
{
    foreach ($productos as $nombre => $producto) {
        $valor = max(0, (int) ($cantidades[$nombre] ?? 0));

        echo '<div class="producto">';
        echo '<div class="producto-info">';
        echo '<strong>' . ucfirst($nombre) . '</strong>';
        echo '<span>' . number_format($producto['precio'], 2, ',', '.') . ' € · ';
        echo $producto['unidades'] . ' disponibles</span>';
        echo '</div>';
        echo '<input type="number" name="cantidades[' . htmlspecialchars($nombre) . ']" ';
        echo 'min="0" max="' . $producto['unidades'] . '" value="' . $valor . '" ';
        echo 'aria-label="Cantidad de ' . htmlspecialchars($nombre) . '">';
        echo '</div>';
    }
}
