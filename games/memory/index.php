<?php
session_start();
require('../../utils/helper.php');
require_once '../../utils/games.php';
require_once '../../utils/update_last_activity.php';
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>\assets\css\indexgames.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>\assets\css\main.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
    <title>Games</title>
</head>

    <body>  

        <?php 
        include "../../partials/header-terminé.php";
        ?>

        <div id="endgame-popup" class="popup">
            <div class="popup-content">
                <h2>Félicitations !</h2>
                <p>Votre score est : <span id="score-value">0</span></p>
                <button id="restartbtn">Restart</button>
            </div>
        </div>

        <div class="audio-settings">
            <button id="soundToggle" class="gear-btn">⚙️</button> 
            <div id="sound-panel" class="sound-panel hidden">
                <label>Background music: <input id="bgVolume" type="range" min="0" max="1" step="0.01" value="0.5"></label>
                <label>SFX volume: <input id="sfxVolume" type="range" min="0" max="1" step="0.01" value="0.5"></label>
            </div>
        </div>

        <!-- memory.php -->
        <section class="memory-game">
            <h1 class="wwline">The Power Of Memory</h1>
            <p class="wwline">
            Match all the cards to win the game!<br>
            (Quick info : we've added sound! You can adjust the volume at the top of the page.)
            </p>

            <div class="controls">
                <div class="control">
                    <label for="gridsizes">GRID SIZE</label>
                    <select id="gridsizes">
                        <option value="4x4">4x4</option>
                        <option value="6x6">6x6</option>
                        <option value="8x8">8x8</option>
                    </select>
                </div>

                <div class="control">
                    <label for="themes">THEMES</label>
                    <select id="themes">
                        <option id="theme1" value="Hollow_knight">Hollow Knight</option>
                        <option id="theme2" value="Minecraft">Minecraft</option>
                        <option id="theme3" value="The_Legend_Of_Zelda">The Legend Of Zelda</option>
                    </select>
                </div>
                <button id="generatebtn">Generate grid</button>
                <button id="playbtn">Start</button>
                <!-- Bouton Indice (caché par défaut) -->
                <button id="hint-btn" style="display:none;">🔍 Clue</button>

                <div id="timer" class="timer">00:00</div>
            </div>

            <div class="grid">
            </div>
        </section>

    <!-- SECTION IMAGE + CHATBOX FINALE -->
    <section class="game-presentation">
        <div class="presentation-text">
            <h2>Doctor Who,<br>The Eternity Clock.</h2>
            
            <p style="font-weight: bold;">Time is in peril…</p>

            <p>
                When the gears of Eternity falter, the entire universe teeters on the brink of collapse.
                Alongside the Eleventh Doctor and River Song, embark on a race against time across ages and galaxies.
            </p>
            <p>
                From futuristic prisons to the streets of sixteenth‑century London, face the Cybermen, the Silurians, and the mysterious Silents.
                Every choice, every puzzle solved draws you closer—or pushes you further away—from the hidden truth behind the Eternity Clock.
            </p>
            <p style="font-weight: bold;">
                An epic journey where past, present, and future intertwine…
                and where the fate of time itself rests in your hands.
            </p>
            <button class="play-link">Play</button>
        </div>

        <div class="presentation-image">
            <img src="../../assets/images/game2.jpg" alt="doctorwho" class="game">

            <div class="chatbox">
                <div class="chat-header">Power Of Memory</div>
                <div class="chat-body"></div>
                <div class="chat-input">
                    <input type="text" placeholder="Your message...">
                </div>
            </div>

        </div>

    </section>

    <button id="chat-toggle" title="Chat" aria-label="Open chat">
        &#9650; <!-- arrow up -->
    </button>

    <?= getGameIdScript(getCurrentGame()) ?>
    <script src="<?= getBaseUrl(); ?>/assets/js/indexg.js"></script>
    <script src="<?= getBaseUrl(); ?>/assets/js/burger.js"></script>
    <?php include "../../partials/footer-terminé.php" ?>


    <script>
    // partie ez ez 
    const USER_ID = <?= json_encode($_SESSION['user_id'] ?? 0) ?>;
    const chatBody = document.querySelector('.chat-body');
    const chatInput = document.querySelector('.chat-input input');

    const chatToggle = document.getElementById('chat-toggle');
    const chatBox = document.querySelector('.chatbox');

    // partie chiante

    chatToggle.addEventListener('click', () => {
        chatBox.classList.toggle('visible');
        const open = chatBox.classList.contains('visible');
        chatToggle.setAttribute('aria-pressed', open ? 'true' : 'false');
    });

    document.addEventListener('click', (e) => {
        if (!chatBox.classList.contains('visible')) return;
        if (chatBox.contains(e.target) || chatToggle.contains(e.target)) return;
        chatBox.classList.remove('visible');
    });

    function loadMessages(callback = null) {
        fetch("../../actions/chat.php?action=load")
        .then(res => res.json())
        .then(messages => {
            chatBody.innerHTML = "";
            messages.forEach(msg => { // boucle
                const isMe = msg.user_id == USER_ID;
                const isImage = /\.(gif|png|jpg|jpeg)$/i.test(msg.message);
                const content = isImage
                    ? `<img src="${msg.message}" class="chat-gif">`
                    : msg.message;

                chatBody.innerHTML += `
                    <div class="message ${isMe ? "right" : "left"}">
                        <span class="sender">${isMe ? "You" : msg.pseudo}</span>
                        <div class="bubble ${isMe ? "red" : ""}">
                            ${content}
                        </div>
                        <span class="time">${msg.created_at}</span>
                    </div>
                `;
            });
            chatBody.scrollTop = chatBody.scrollHeight;
            
            // gif chat aléa
            const userGifs = Array.from(chatBody.querySelectorAll('.right .chat-gif'));
            if(userGifs.length) {
                const lastGif = userGifs[userGifs.length - 1];
                fetch('https://api.thecatapi.com/v1/images/search?mime_types=gif')
                    .then(res => res.json())
                    .then(data => {
                        if (data[0] && data[0].url) {
                            lastGif.src = data[0].url;
                        }
                    });
            }
        });
    }
    //send
    chatInput.addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            const msg = chatInput.value.trim();

            // Vérification côté navigateur
            if (msg.length < 3) {
                alert("Votre message doit contenir au moins 3 caractères.");
                return;
            }

            fetch("../../actions/chat.php?action=send", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "message=" + encodeURIComponent(msg)
            })
            .then(res => res.json())
            .then(data => {
                console.log("SEND RESPONSE:", data);

                if (data.status === "OK") {
                    chatInput.value = "";
                    loadMessages();
                } else {
                    console.error("Erreur send:", data);
                }
            });
        }
    });

    //message_privée

    // refresh
    setInterval(loadMessages, 10000);
    loadMessages();

    </script>
    <!-- debut konami -->
    <script>
        // Konami code : ↑ ↑ ↓ ↓ ← → ← → B A
        const konami = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65];
        let konamiPos = 0;

        // Récupère le bouton déjà existant dans le HTML
        const hintBtn = document.getElementById("hint-btn");

        // Détection Konami Code
        document.addEventListener("keydown", (e) => {
            if (e.keyCode === konami[konamiPos]) {
                konamiPos++;
                if (konamiPos === konami.length) {
                    hintBtn.style.display = "inline-block"; // rend visible le bouton
                    hintBtn.classList.add("found");         // animation pop
                    console.log("Konami code activé !");
                    konamiPos = 0;
                }
            } else {
                konamiPos = (e.keyCode === konami[0]) ? 1 : 0;
            }
        });

        // Gestion du bouton indice
        let hintUsed = false; // empêcher plusieurs utilisations
        hintBtn.addEventListener("click", () => {
            if (hintUsed) return; 
            hintUsed = true;

            const cards = [...document.querySelectorAll(".card:not(.matched)")];
            if (cards.length < 2) return;

            // Choix aléatoire d'une carte
            const card1 = cards[Math.floor(Math.random() * cards.length)];
            const cardId = card1.dataset.id;

            // Trouver la paire correspondante
            const card2 = cards.find(c => c !== card1 && c.dataset.id === cardId);
            if (!card2) return;

            // Ajout effet scintillant
            card1.classList.add("hint-glow");
            card2.classList.add("hint-glow");

            // Retirer l'effet après 2,5s
            setTimeout(() => {
                card1.classList.remove("hint-glow");
                card2.classList.remove("hint-glow");
            }, 2500);
        });
    </script>

    <!-- fin konami -->
    </body>
    
</html>
