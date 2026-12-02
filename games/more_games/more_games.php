<?php
// Page proposant plein d'autres jeux
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../../utils/helper.php';
require_once __DIR__ . '/../../utils/update_last_activity.php';

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>More Games</title>
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/more_games.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
</head>
<body class="more-games-page">

<?php include __DIR__ . '/../../partials/header-terminé.php'; ?>

    <div class="more-games-container">
        <h1>🎮 More Games</h1>
        <p>Discover more exciting games to play!</p>
        <div class="game-list">
            <a href="https://www.examplegame1.com" class="game-option">Game 1</a>
            <a href="https://www.examplegame2.com" class="game-option">Game 2</a>
            <a href="https://www.examplegame3.com" class="game-option">Game 3</a>
        </div>
    </div>
</body>
</html>
