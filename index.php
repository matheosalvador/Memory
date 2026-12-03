<?php 
session_start();

require_once __DIR__ . '/utils/fonction_index_a.php';
require_once __DIR__ . '/utils/helper.php';
require_once __DIR__ . '/utils/games.php';
require_once __DIR__ . '/utils/records.php';
require_once __DIR__ . '/utils/update_last_activity.php';

// Définir des valeurs par défaut pour éviter les erreurs.
$gamesPlayed = getGamesPlayed();
$playersOnline = getPlayersOnline();
$totalPlayers = getTotalPlayers();

// Record affiché : Memory, difficulté facile
$memoryGame  = getGameBySlug('memory');
$record      = $memoryGame ? getRecord((int)$memoryGame['id'], '1') : null;
$recordTimeFormatted = $record ? formatRecordTime((int)$record['record_time']) : '--m--';
$recordLabel = 'Memory record (easy)' . (!empty($record['pseudo']) ? ' · ' . $record['pseudo'] : '');

// Records battus aujourd'hui, tous jeux confondus
$recordsBeatenToday = countRecordsBeatenToday();

// Liste des jeux (table `game`)
$games = getGames();
?>

<!DOCTYPE HTML>
<html lang="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/index.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
    <title>Home</title>
</head>

<body>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
include __DIR__ . '/partials/header-terminé.php'; 
?>

<section class="main">
    <div class="content">
        <h6>OUR ...</h6>
        <h4 class="wline">Come play our games!</h4>
        <p>To play click on start!</p>

        <!-- BOUTON START QUI OUVRE LE MENU -->
        <a href="#" id="openGameMenu" class="button">Start !</a>
    </div>
    <img src="assets/images/Image-dilustration.png" alt="Image d'illustration">
</section>

<!-- MENU DES JEUX  -->
<div id="gameMenu" class="game-menu hidden">
    <div class="game-menu-content">
        <h2>Select a game</h2>

        <?php foreach ($games as $game): ?>
            <a href="<?= getGameUrl($game) ?>" class="game-option">
                <?= htmlspecialchars(trim(($game['icon'] ?? '') . ' ' . $game['game_name'])) ?>
            </a>
        <?php endforeach; ?>
        <a href="games/more_games/more_games.php" class="game-option">🎮 More games</a>
        <button id="closeGameMenu">Close</button>
    </div>
</div>


<section class="games">
    <h3  class="wline" data-audio="assets/audio/accueil/nosjeux.mp3">Our games</h3>
    <div class="games-container">
        <?php foreach ($games as $game): ?>
            <figure>
                <a href="<?= getGameUrl($game) ?>">
                    <img src="<?= getGameImageUrl($game) ?>" alt="<?= htmlspecialchars($game['game_name']) ?>">
                </a>
                <figcaption<?php if ($audio = getGameAudioUrl($game)): ?> data-audio="<?= htmlspecialchars($audio) ?>"<?php endif; ?>>
                    <?= htmlspecialchars($game['game_name']) ?>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>

<section class="info">
    <h3 class="info-title">Our games are totally free and addictive 🙂</h3>

    <div class="info-content">
        <h3 class="info-title">Description of our games</h3>

        <div class="info-text">
            <p>
                <?php foreach ($games as $game): ?>
                    <?= htmlspecialchars($game['game_name']) ?>: <?= htmlspecialchars($game['description'] ?? '') ?><br>
                <?php endforeach; ?>
            </p>
        </div>

        <div class="info-image">
            <img src="assets/images/image_complementaire.jpg" alt="Image complémentaire">
            <div class="decor" style="top:10%; right:10%;"></div>
        </div>
    </div>
</section>

<section class="stats">
    <img src="assets/images/statsi.jpg" alt="Stats Background" class="stats-background">

    <div class="stats-content">
        <div class="stats-header">
            <h2>Our Game Statistics</h2>
            <p>Discover the current state of the game: number of players, records, and achievements.</p>
        </div>

        <div class="stats-cards">
            <div class="stat-container">
                <p class="stat-number"><?= $gamesPlayed ?></p>
                <p class="stat-label">Games played</p>
            </div>
            <div class="stat-container">
                <p class="stat-number"><?= $playersOnline ?></p>
                <p class="stat-label">Players online</p>
            </div>
            <div class="stat-container">
                <p class="stat-number"><?= $recordTimeFormatted ?></p>
                <p class="stat-label"><?= htmlspecialchars($recordLabel) ?></p>
            </div>
            <div class="stat-container">
                <p class="stat-number"><?= $totalPlayers ?></p>
                <p class="stat-label">Registered players</p>
            </div>
            <div class="stat-container">
                <p class="stat-number"><?= $recordsBeatenToday ?></p>
                <p class="stat-label">Records broken today</p>
            </div>
        </div>
    </div>
</section>

<section class="team">
    <h3 class="wline" data-audio="assets/audio/accueil/notreequipe.mp3">Our Team</h3>

    <div class="team-layout">
        <div class="members-right">
            <h3 class="main-team-title" data-audio="assets/audio/accueil/mainteam.mp3">Main Team</h3>

            <figure>
                <a href="https://31.media.tumblr.com/ee77592e071b02c0d7c4f13c716cb196/tumblr_mv2b7jklvs1qeafupo1_500.gif">
                    <img src="assets/images/member1.png" alt="Photo de Member #1">
                </a>
                <figcaption data-audio="assets/audio/accueil/francaist.mp3">Member #1</figcaption>
            </figure>

            <figure>
                <a href="https://paypal.me/LucasVeysset">
                    <img src="assets/images/member2.png" alt="Photo de Member #2">
                </a>
                <figcaption data-audio="assets/audio/accueil/francais.mp3">Member #2</figcaption>
            </figure>

            <figure>
                <a href="https://tenor.com/view/cummins-gif-12535975135255283466">
                    <img src="assets/images/member3.png" alt="Photo de Member #3">
                </a>
                <figcaption data-audio="assets/audio/accueil/chinois.mp3">Member #3</figcaption>
            </figure>
        </div>

        <div class="separator"></div>

        <div class="members-external">
            <h3 class="external-title" data-audio="assets/audio/accueil/external.mp3">External</h3>

            <figure>
                <a href="https://linktr.ee/tezc4t">
                    <img src="assets/images/directeur_DA.png" alt="Photo du DA">
                </a>
                <figcaption data-audio="assets/audio/accueil/vietnam.mp3">Interim Art Director</figcaption>
            </figure>

            <figure>
                <a href="https://miwa.lol/aomigo">
                    <img src="assets/images/volontaire.png" alt="Photo du volontaire">
                </a>
                <figcaption data-audio="assets/audio/accueil/gaulois.mp3">Volunteer</figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="newsletter">
    <div class="newsletter-toptext">
        <h3>Description of our team</h3>
        <p>At the start we started at 3 members.</p>
        <p>
            Today we are 5 people working hard to bring you the best gaming experience possible.
            Our team is made up of passionate individuals dedicated to creating fun and engaging games for all ages.
            We believe in the power of games to bring people together and create memorable experiences.
            we hope you enjoy playing our games as much as we enjoy creating them for you!
            hope to see you soon in one of our games!
        </p>
    </div>

    <div class="container">
        <div class="text">
            <h3>Don’t miss a single update!</h3>
            <p>Subscribe to our newsletter and receive directly in your inbox:</p>
            <ul>
                <li style="color: green;">Our latest news</li>
                <li style="color: green;">Exclusive tips</li>
                <li style="color: green;">Special offers reserved for our subscribers</li>
            </ul>
            <p>👉 To sign up, enter your email address in the field provided and click the “Validate” button.</p>
        </div>
        <div class="form">
            <input name="email" type="email" placeholder="Email address">
            <button type="submit">Validate</button>
        </div>
    </div>
</section>


<!-- JS audio -->
 <script>
document.addEventListener("DOMContentLoaded", () => {

    // Audio sur les titres H3 portant un data-audio
    document.querySelectorAll("h3[data-audio]").forEach(title => {
        title.style.cursor = "pointer";

        title.addEventListener("mouseenter", () => {
            const audio = new Audio(title.getAttribute("data-audio"));
            audio.play();
        });
    });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("figcaption[data-audio]").forEach(caption => {
        caption.style.cursor = "pointer";
        caption.addEventListener("click", () => {
            new Audio(caption.getAttribute("data-audio")).play();
        });
    });
});
</script>

<!-- JS MENU -->
<script>
const menu = document.getElementById("gameMenu");
const openBtn = document.getElementById("openGameMenu");
const closeBtn = document.getElementById("closeGameMenu");

openBtn.addEventListener("click", (e) => {
    e.preventDefault();
    menu.classList.remove("hidden");
});

// Bouton close
closeBtn.addEventListener("click", () => {
    menu.classList.add("hidden");
});

// Fermer en cliquant en dehors du panneau
menu.addEventListener("click", (e) => {
    if (e.target === menu) { 
        menu.classList.add("hidden");
    }
});
</script>


<script src="<?= getBaseUrl(); ?>/assets/js/burger.js"></script>

<?php include 'partials/footer-terminé.php'; ?>
</body>
</html>
