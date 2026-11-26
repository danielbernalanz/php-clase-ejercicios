<?php
error_reporting(E_ALL & ~E_DEPRECATED);

require_once(__DIR__ . '/../vendor/autoload.php');

use Utilidades\A;
use Utilidades\B;
use Utilidades\Views\C;
use Utilidades\Controllers\D;
use Utilidades\Controllers\E;
use Utilidades\Controllers\F as F_control;
use Utilidades\Models\G;
use Utilidades\Models\F;
use Stichoza\GoogleTranslate\GoogleTranslate;

$lang = $lang ?? 'es';

$textos = [
    'es' => [
        'idioma' => 'Español',
        'frase' => 'Frase en castellano',
        'clase' => 'Estoy en la clase ',
        'traduccion' => 'Hola como estas',
        'no_disponible' => 'Traducción no disponible',
    ],
    'en' => [
        'idioma' => 'English',
        'frase' => 'Spanish sentence',
        'clase' => 'I am in the class ',
        'traduccion' => 'How are you',
        'no_disponible' => 'Translation unavailable',
    ],
    'fr' => [
        'idioma' => 'Français',
        'frase' => 'Phrase en espagnol',
        'clase' => 'Je suis dans la classe ',
        'traduccion' => 'Comment ça va',
        'no_disponible' => 'Traduction indisponible',
    ],
];

$texto = $textos[$lang] ?? $textos['es'];
$frase = 'Hola como estas';
$traduccion = $texto['traduccion'];

if ($lang !== 'es') {
    $translate = new GoogleTranslate($lang, 'es');

    try {
        $traduccion = $translate->translate($frase);
    } catch (\Throwable $e) {
        $traduccion = $texto['no_disponible'];
    }
}

echo '<nav><a href="/composer/es">Español</a> | <a href="/composer/en">English</a> | <a href="/composer/fr">Français</a></nav>';
echo "<p>{$texto['frase']}: $frase</p>";
echo "<h1>{$texto['idioma']}: $traduccion</h1>";

$a = new A();
$b = new B();
$c = new C();
$d = new D();
$e = new E();
$f = new F();
$g = new G();

foreach ([$a, $b, $c, $d, $e, $f, $g] as $objeto) {
    echo '<h1>' . str_replace('Estoy en la clase ', $texto['clase'], (string)$objeto) . '</h1>';
}
