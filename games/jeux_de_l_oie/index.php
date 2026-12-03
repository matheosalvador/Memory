<?php
session_start();
require_once __DIR__ . '/../../utils/helper.php';
require_once __DIR__ . '/../../utils/games.php';

$currentGame = getCurrentGame();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game of the Goose – Setup</title>

    <!-- Feuilles de style -->
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/chat.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
</head>

<body class="config-page">

<?php include "../../partials/header.php"; ?>

<div class="config-container">
    <h1>⚙ Game of the Goose – Setup</h1>

    <form action="game.php" method="POST" class="config-form">

        <!-- Choix du nombre de joueurs -->
        <label for="playerCount">Number of players:</label>
        <select name="playerCount" id="playerCount" required>
            <option value="2">2 players</option>
            <option value="3">3 players</option>
            <option value="4">4 players</option>
        </select>

        <hr>

        <!-- Choix du mode de jeu -->
        <label for="mode">Game mode:</label>
        <select name="mode" id="mode">
            <option value="pvp">Player vs Player</option>
            <option value="pvai">Player vs AI</option>
        </select>

        <hr>

        <!-- Champs des noms de joueurs générés via JS -->
        <div id="playersConfig"></div>

        <hr>

        <!-- Lancer la partie -->
        <button type="submit" class="btn-start">🚀 Start the game</button>
    </form>
</div>

<script>
    // Génération dynamique des champs joueurs
    const playerCountSelect = document.getElementById('playerCount');
    const playersConfigDiv = document.getElementById('playersConfig');

    function renderPlayerFields(count) {
        playersConfigDiv.innerHTML = '';
        for (let i = 1; i <= count; i++) {
            const div = document.createElement('div');
            div.className = 'player-block';
            div.innerHTML = `
                <h3>Player ${i}</h3>
                <label>Name:</label>
                <input type="text" name="playerName[]" placeholder="Player ${i} name" maxlength="20" required>
            `;
            playersConfigDiv.appendChild(div);
        }
    }

    renderPlayerFields(playerCountSelect.value);

    playerCountSelect.addEventListener('change', (e) => {
        renderPlayerFields(e.target.value);
    });
</script>

<?= getGameIdScript($currentGame) ?>
<?php include __DIR__ . '/../../partials/chat.php'; ?>

</body>
</html>
