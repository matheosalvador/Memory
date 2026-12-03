<?php
/* ---------------------------------------------------------
   CONNEXION À LA BASE (PDO)
   Les identifiants sont dans utils/config.php (jamais sur GitHub).
   Ce fichier-ci ne contient aucun secret : il est versionné.
--------------------------------------------------------- */
require_once __DIR__ . '/env.php'; // config.php + affichage des erreurs (dev / prod)

function getPDO(): PDO {
    static $pdo = null; // une seule connexion par page
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('PDO error: ' . $e->getMessage());
            http_response_code(500);
            die('Database connection error.');
        }
    }
    return $pdo;
}
