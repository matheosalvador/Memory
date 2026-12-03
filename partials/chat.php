<?php
/* ---------------------------------------------------------
   TCHAT DU JEU (bouton flottant + fenêtre)
   À inclure dans une page de jeu, APRÈS getGameIdScript() :
       $currentGame = getCurrentGame();
       <?= getGameIdScript($currentGame) ?>
       <?php include __DIR__ . '/../../partials/chat.php'; ?>
   Et dans le <head> : assets/css/chat.css
--------------------------------------------------------- */
$chatGame     = $currentGame ?? null;
$chatLoggedIn = !empty($_SESSION['user_id']);

if ($chatGame): ?>
<div class="chatbox" id="chatbox">
    <div class="chat-header"><?= htmlspecialchars(trim(($chatGame['icon'] ?? '') . ' ' . $chatGame['game_name'])) ?></div>

    <?php if ($chatLoggedIn): ?>
        <div class="chat-body"></div>
        <form class="chat-input" autocomplete="off">
            <input type="text" name="message" placeholder="Your message..." minlength="3" maxlength="500" required>
        </form>
    <?php else: ?>
        <div class="chat-body chat-login">
            <p><a href="<?= getBaseUrl(); ?>/login.php">Log in</a> to chat with the other players.</p>
        </div>
    <?php endif; ?>
</div>

<button id="chat-toggle" type="button" title="Chat" aria-label="Open chat" aria-controls="chatbox" aria-pressed="false">
    &#9650;
</button>

<script>
    window.CHAT_USER_ID = <?= json_encode((int)($_SESSION['user_id'] ?? 0)) ?>;
    window.CHAT_URL = <?= json_encode(getBaseUrl() . '/actions/chat.php') ?>;
</script>
<script src="<?= getBaseUrl(); ?>/assets/js/chat.js"></script>
<?php endif; ?>
