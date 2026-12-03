<?php
require_once __DIR__ . '/../utils/env.php'; // affichage des erreurs (dev / prod)
session_start();

$_SESSION = [];

session_destroy();

header("Location: ../login.php");
exit();