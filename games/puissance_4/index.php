<?php
session_start();
require('../../utils/helper.php');
require_once '../../utils/games.php';
require_once '../../utils/update_last_activity.php';

$currentGame = getCurrentGame();
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/puissance4.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/chat.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
    <title>Connect 4</title>
</head>

<body>

<?php include "../../partials/header.php"; ?>

<!-- POPUP VICTOIRE -->
<div id="win-popup" class="popup hidden" role="dialog" aria-modal="true">
    <div class="popup-content">
        <h2 id="winner-title" 
            data-audio="<?= getBaseUrl(); ?>/assets/audio/footer-contact-puissance4/travailsup.mp3">
            Congratulations!
        </h2>
        <p id="winner-sub"><span id="winner-player"></span> wins.</p>
        <button class="restartbtn">Play again</button>
    </div>
</div>

<!-- POPUP DÉFAITE IA -->
<div id="lose-popup" 
     class="popup hidden" 
     role="dialog" 
     aria-modal="true"
     data-nightmare="<?= getBaseUrl(); ?>/assets/audio/footer-contact-puissance4/looseH.mp3"
     data-warning3="<?= getBaseUrl(); ?>/assets/audio/footer-contact-puissance4/warning3.mp3">
    <div class="popup-content lose">
        <h2 id="lose-title"
            data-audio="<?= getBaseUrl(); ?>/assets/audio/footer-contact-puissance4/sonloose1.mp3">
            Defeat…
        </h2>
        <p id="lose-sub">The AI beat you.</p>
        <button class="restartbtn">Try again</button>
    </div>
</div>

<section class="puissance4-game">
    <h1 class="wwline">Connect 4</h1>
    <p class="wwline">Click a column to drop a token. The first to line up 4 wins.</p>

    <div class="game-settings">
        <label for="mode">Game mode:</label>
        <select id="mode">
            <option value="ia" selected>Player vs AI</option>
            <option value="pvp">Player vs Player</option>
        </select>

        <label for="difficulty">Difficulty:</label>
        <select id="difficulty">
            <option value="easy">Easy</option>
            <option value="medium">Medium</option>
            <option value="hard">Hard</option>
        </select>
    </div>

    <div class="controls">
        <div class="current-player">Current player: <span id="currentPlayer">Red</span></div>
        <button id="resetBtn">New game</button>
    </div>

    <!-- IMPORTANT : data-warning ajouté ici pour que le JS puisse lire WARNING_SOUND -->
    <div id="board" class="board" role="grid"
         data-warning="<?= getBaseUrl(); ?>/assets/audio/footer-contact-puissance4/warning.mp3"></div>
</section>

<?= getGameIdScript($currentGame) ?>
<?php include __DIR__ . '/../../partials/chat.php'; ?>
<script src="<?= getBaseUrl(); ?>/assets/js/puissance4.js" defer></script>
<script src="<?= getBaseUrl(); ?>/assets/js/burger.js" defer></script>

<?php include "../../partials/footer.php"; ?>
<audio id="bgMusic" loop volume="0.6"></audio>
</body>
</html>
