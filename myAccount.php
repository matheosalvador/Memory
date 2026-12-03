<?php
session_start();

require('utils/helper.php');
require('utils/database.php');
require('actions/login_action.php');
require_once 'utils/update_last_activity.php';


// Connexion à la base
$pdo = getPDO();



$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'],$_SESSION['success']);

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    // Redirige vers la page de connexion si non connecté
    header("Location: login.php");
    exit();
}

// Récupérer les infos utilisateur à partir de l'id stocké dans la session
$stmt = $pdo->prepare("SELECT id, pseudo, email, mdp FROM main_user WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
// Si l'utilisateur n'existe pas (cas rare)
if (!$user) {
    echo "<p class='title-acc'>Utilisateur introuvable.</p>";
    exit();
}

// Photo de profil (image par défaut si le joueur n'en a pas encore)
$defaultPicture = getBaseUrl() . '/assets/images/default-picture.png';
$picturePath    = __DIR__ . '/userfiles/' . (int)$user['id'] . '/Account-Logo.png';
$pictureUrl     = is_file($picturePath)
    ? getBaseUrl() . '/userfiles/' . (int)$user['id'] . '/Account-Logo.png?v=' . filemtime($picturePath) // ?v= : nouvelle photo visible tout de suite
    : $defaultPicture;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/myaccount.css">
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>/assets/css/main.css">
    <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
    <title>My Account</title>
</head>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
include 'partials/header-terminé.php';
?>
<body>
    <div class="account-wrapper">
        <div class="account-box">
            <div class="flex-acc">
                <img class="img"
                    src="<?= htmlspecialchars($pictureUrl) ?>"
                    alt="profile-picture"
                    onerror="this.onerror=null; this.src='<?= htmlspecialchars($defaultPicture) ?>'">
            </div>
            
            <form action="actions/profile_action.php" method="post" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="title-acc">
                    <input type="file" class="hidden-input" id="file" name="picture_change" required
                        accept="image/png,image/jpeg,image/gif,image/webp">
                    <label for="file" class="button">Uploader un fichier</label>
                </div>
                <p class="title-acc picture-hint">PNG, JPG, GIF or WebP · 2 MB max</p>
                <div class="title-acc">
                    <button type="submit" class="button">
                        <span id="txt-button">Save changes</span>
                    </button>
                </div>
            </form>
            
            <div>
                <span class="title-acc fs-35" data-audio="assets/audio/footer-contact-puissance4/profil.mp3">Profil</span>
            </div>
            
            <hr class="line-acc">

            <div class="w-5">
                <p class="title-acc">Your pseudo: <strong><?= htmlspecialchars($user['pseudo']); ?></strong></p>
            </div>
            <div>
                <p class="title-acc">Your email: <strong><?= htmlspecialchars($user['email']); ?></strong></p>
            </div>
            
            <!-- Affichage des erreurs / succès -->
                    <?php if(!empty($errors)): ?>
                        <div class="errors" style="color: red;">
                            <ul>
                                <?php foreach($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php elseif($success): ?>
                        <div class="success" style="color: green;"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
            
            <form action="actions/account_action.php" method="post">
                <?= csrfField() ?>
                <div class="title-acc account-fields">
                    <label for="acc-email">Email</label>
                    <input class="input" id="acc-email" name="email" type="email" value="<?= htmlspecialchars($user['email']); ?>" required maxlength="256" autocomplete="email">

                    <label for="acc-new-password">New password <small>(leave empty to keep the current one)</small></label>
                    <input class="input" id="acc-new-password" name="new_password" type="password" placeholder="Minimum 8 characters" minlength="8" autocomplete="new-password">
                    <input class="input" name="confirm_password" type="password" placeholder="Confirm the new password" minlength="8" autocomplete="new-password">

                    <label for="acc-current-password">Current password <small>(required to save)</small></label>
                    <input class="input" id="acc-current-password" name="current_password" type="password" required autocomplete="current-password">
                </div>
                <div class="title-acc">
                    <button type="submit" class="button">
                        <span id="txt-button">Save changes</span>
                    </button>
                </div>
            </form>
            <a href="actions\logout_action.php">Disconnect</a>
        </div>
    </div>
    <script src="<?= getBaseUrl(); ?>/assets/js/burger.js"></script>
    <?php include 'partials/footer-terminé.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Sélectionne tous les éléments qui possèdent l'attribut data-audio
    const audioElements = document.querySelectorAll('[data-audio]');

    audioElements.forEach(el => {
        el.addEventListener('click', () => {
            const audioSrc = el.getAttribute('data-audio');
            const audio = new Audio(audioSrc);
            audio.play().catch(err => console.error("Erreur audio :", err));
        });
    });
});
</script>

</body>
</html>
