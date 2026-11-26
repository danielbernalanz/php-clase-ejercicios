<?php
require 'Racional.php';

try {
    $r1 = new Racional(6, 2);
    $r2 = new Racional(6, 0);
    echo $r1;
    echo '<br>';
    echo $r2;
} catch (Exception $e) {
    echo $e->getMessage();
}