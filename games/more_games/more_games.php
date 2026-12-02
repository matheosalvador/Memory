<?php
// Catalogue de tous les jeux (table `game`)
session_start();
require_once __DIR__ . '/../../utils/helper.php';
require_once __DIR__ . '/../../utils/games.php';
require_once __DIR__ . '/../../utils/update_last_activity.php';

$games = getGames();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>More Games</title>
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/more_games.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
</head>
<body class="more-games-page">

<?php include __DIR__ . '/../../partials/header-terminé.php'; ?>

<main class="more-games-container">
    <h1>🎮 All our games</h1>
    <p>Pick a game and have fun!</p>

    <?php if (empty($games)): ?>
        <p class="no-games">No game available for now.</p>
    <?php else: ?>
        <div class="game-list">
            <?php foreach ($games as $game): ?>
                <a href="<?= getGameUrl($game) ?>" class="game-card">
                    <img src="<?= getGameImageUrl($game) ?>" alt="<?= htmlspecialchars($game['game_name']) ?>">
                    <div class="game-card-body">
                        <h2><?= htmlspecialchars(trim(($game['icon'] ?? '') . ' ' . $game['game_name'])) ?></h2>
                        <p><?= htmlspecialchars($game['description'] ?? '') ?></p>
                        <span class="game-card-play">Play ▶</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script src="<?= getBaseUrl(); ?>/assets/js/burger.js"></script>
<?php include __DIR__ . '/../../partials/footer-terminé.php'; ?>
</body>
</html>
