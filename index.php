<?php
// Detectar si estamos en desarrollo local o producción
if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1' || strpos($_SERVER['HTTP_HOST'], 'localhost:') !== false) {
    $rootUrl = "http://" . $_SERVER['HTTP_HOST'];
} else {
    $rootUrl = "https://molinosflorencia.com.ar";
}
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
session_start();
if (isset($_GET['lang'])) {
    $_SESSION['userLanguage'] = $_GET['lang'];
}

if (!isset($_SESSION['userLanguage'])) {
    $acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'];
    $languages = explode(',', $acceptLanguage);
    $userLanguage = strtolower(substr($languages[0], 0, 2));
    $defaultLanguage = 'es'; // Cambiamos el idioma predeterminado a español

    // Si no se encuentra el idioma aceptado o es distinto de los soportados, se asigna el predeterminado (español)
    if (!in_array($userLanguage, ['es', 'pt', 'en'])) {
        $userLanguage = $defaultLanguage;
    }
}

if (isset($_SESSION['userLanguage'])) {
    $userLanguage = $_SESSION['userLanguage'];
}

switch ($userLanguage) {
    case 'es':
        include "./data/data-es.php";
        break;
    case 'pt':
        include "./data/data-pt.php";
        break;
    case 'en':
        include "./data/data-en.php";
        break;
    default:
        include "./data/data-es.php"; // Cambia el default a español
        break;
}

function getFilterText($label, $categories)
{
    $classText = '';
    foreach ($categories as $filter) {
        if ($filter['label'] === $label) {
            $classText = $filter['classText'];
            break;
        }
    }
    return $classText;
}

function slugify($text)
{
    $text = str_replace(' ', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('/[^a-zA-Z0-9-]/', '', $text);
    $text = preg_replace('/-{2,}/', '-', $text);
    $text = trim($text, '-');
    return strtolower($text);
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "./layout/layout.php";

