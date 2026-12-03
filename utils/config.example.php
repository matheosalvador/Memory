<?php
/* ---------------------------------------------------------
   MODÈLE DE CONFIGURATION
   Copier ce fichier en utils/config.php puis le remplir.
   config.php n'est jamais envoyé sur GitHub (.gitignore) :
   il contient le mot de passe de la base.
--------------------------------------------------------- */

// Base de données (MAMP : root / root, XAMPP et WAMP : root / mot de passe vide)
define('DB_HOST', 'localhost');
define('DB_NAME', 'projet_flash');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_CHARSET', 'utf8mb4');

// 'dev' sur ton PC (erreurs affichées), 'prod' en ligne (erreurs cachées)
define('APP_ENV', 'dev');
