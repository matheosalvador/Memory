<?php
/* ---------------------------------------------------------
   ENVIRONNEMENT ET AFFICHAGE DES ERREURS
   Réglé une seule fois ici, avec APP_ENV dans utils/config.php :
     'dev'  → erreurs affichées à l'écran (sur ton PC)
     'prod' → erreurs cachées, écrites seulement dans le journal PHP
   Sans APP_ENV, on considère que c'est la production (le plus sûr).
   Inclus par utils/helper.php et par les actions qui n'utilisent pas helper.php.
--------------------------------------------------------- */
if (!is_file(__DIR__ . '/config.php')) {
    http_response_code(500);
    die('Missing utils/config.php: copy utils/config.example.php to utils/config.php and fill it in.');
}
require_once __DIR__ . '/config.php';

if (!defined('APP_ENV')) {
    define('APP_ENV', 'prod');
}

function isDev(): bool {
    return APP_ENV === 'dev';
}

error_reporting(E_ALL);
ini_set('display_errors', isDev() ? '1' : '0');
ini_set('display_startup_errors', isDev() ? '1' : '0');
ini_set('log_errors', '1');
