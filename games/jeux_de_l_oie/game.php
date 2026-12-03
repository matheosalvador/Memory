<?php
session_start();
require_once __DIR__ . '/../../utils/helper.php';
require_once __DIR__ . '/../../utils/games.php';

$currentGame = getCurrentGame();

// --- Récupération des paramètres POST ---
$players = isset($_POST['playerCount']) ? intval($_POST['playerCount']) : 2;
$mode = isset($_POST['mode']) && $_POST['mode'] === "pvai" ? "pvai" : "pvp";

// Sécurisation du nombre de joueurs
if ($players < 2 || $players > 4) $players = 2;

// --- Récupération des noms de joueurs ---
$playerNames = isset($_POST['playerName']) && is_array($_POST['playerName']) ? $_POST['playerName'] : [];
for ($i = 0; $i < $players; $i++) {
    if (!isset($playerNames[$i]) || empty(trim($playerNames[$i]))) {
        $playerNames[$i] = "Player " . ($i + 1);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game of the Goose</title>
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/chat.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
</head>

<body class="game-page">

<?php include "../../partials/header.php"; ?>

<div class="game-container">

    <h1>🎲 Game of the Goose</h1>

    <p>
        <strong>Players:</strong> <?= $players ?>  
        | <strong>Mode:</strong> <?= strtoupper($mode) ?>
    </p>

    <!-- Plateau -->
    <div class="board" id="board"></div>

    <!-- Actions -->
    <div class="actions">
        <button id="rollDiceBtn">Roll the dice</button>
        <p id="diceResult">Result: -</p>
        <p id="turnInfo">Player 1's turn</p>
        <p id="caseInfo">Next square: -</p>
    </div>

</div>

<!-- Injection des variables JS -->
<script>
    window.PLAYER_COUNT = <?= $players ?>;
    window.GAME_MODE = "<?= $mode ?>";
    window.PLAYER_NAMES = <?= json_encode($playerNames, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<?= getGameIdScript($currentGame) ?>
<?php include __DIR__ . '/../../partials/chat.php'; ?>
<script src="<?= getBaseUrl(); ?>/assets/js/game.js"></script>

</body>
</html>
