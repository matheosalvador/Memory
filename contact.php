<?php
session_start();
require('utils/helper.php');
require_once 'utils/update_last_activity.php';
require_once 'utils/contact.php';

$userId  = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$errors  = [];
$success = isset($_GET['sent']);
$form    = [
    'first_name' => '',
    'last_name'  => '',
    'email'      => $userId ? getUserEmail($userId) : '', // pré-rempli si connecté
    'message'    => '',
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form = getContactInput($_POST);

    // Jeton CSRF : le formulaire doit venir de cette page
    if (!isCsrfValid()) {
        $errors[] = CSRF_ERROR;
    }

    // Champ piège invisible : seul un robot le remplit, on fait comme si tout allait bien
    if (!empty($_POST['website'])) {
        header('Location: contact.php?sent=1#followc');
        exit;
    }

    $errors = array_merge($errors, validateContact($form));

    if (!$errors && !saveContactMessage($form, $userId)) {
        $errors[] = 'Your message could not be sent, please try again later.';
    }

    if (!$errors) {
        // Redirection : actualiser la page ne renvoie pas le message
        header('Location: contact.php?sent=1#followc');
        exit;
    }
}

$e = fn(string $field): string => htmlspecialchars($form[$field]);
?>

<!DOCTYPE html>
<html lang="en"> <!-- language define to english-->
    <head>
        <meta charset="utf-8"> <!-- every character set here-->
        <link rel="stylesheet" href="<?= getBaseUrl(); ?>\assets\css\contact-scores.css">
        <link rel="stylesheet" href="<?= getBaseUrl(); ?>\assets\css\main.css">
        <link rel="icon" type="image/png" href="<?= getBaseUrl(); ?>/assets/images/favicon.ico">
        <title>Contact us</title>
    </head>

    <?php
    $currentPage = basename($_SERVER['PHP_SELF']);
    include __DIR__ . '/partials/header-terminé.php'; ?>


    <body>
        <section class="titlesec">
            <span id="titlef">Our geographical locations and our headquarters</span>
            <span id="titlec">Our main location is currently in France.</span>
            <p id="titled"><img src="assets\images\perfect_map.png" alt="logo"></p>
        </section>

        <div class="contactb">

            <!-- Réseaux sociaux -->
            <div class="contacts">
                <span class="bodyh">Follow us:</span>
                    <div class="socials">
                        <a href="https://www.facebook.com/profile.php?id=61581419054379"><img src="assets\images\facebook_logo.png" alt="Facebook" class="linka"></a>
                        <a href="https://x.com/MemoryContact"><img src="assets\images\twitter_logo.png" alt="Twitter" class="linka"></a>
                        <a href="https://www.instagram.com/contact.memory.games/"><img src="assets\images\instagram_logo.png" alt="Instagram" class="linka"></a>
                        <a href="https://www.linkedin.com/in/memory-games-168488388/"><img src="assets\images\linkedin_logo.png" alt="linkdin" class="linka"></a>
                    </div>
                </div>

                <div class="bar"></div>

                
                <div class="contactst">
                    <img class="logotel" src="assets\images\tel_logo.png" alt="tel_logo">
                    <span class="bodyh">+33 6 01 02 03 04</span>
                </div>

                <div class="bar"></div>

                <!-- Adresse -->
                <div class="contactst">
                    <img class="logotel"src="assets\images\position_logo.png" alt="position_logo">
                    <span class="bodyh">23 street of Paris<br>75002 Paris</span>
                </div>
            </div>  
        </div>

        <hr id="linec">

        <h1 id="followc" data-audio="assets/audio/footer-contact-puissance4/nouscontacter.mp3">Contact us!</h1>


        <?php if ($errors): ?>
            <?php foreach ($errors as $error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        <?php elseif ($success): ?>
            <p class="success">Message sent! We will get back to you soon.</p>
        <?php endif; ?>


        <form method="post" action="contact.php">
            <?= csrfField() ?>

            <p id="subfolc">If you have any questions or even if you want to be part of our team, just let us know!</p>
            <br />
            <div class="tabl">
                <div><span class="whitee">Your first name:</span><br />
                    <input class="inputbox1" type="text" name="first_name" maxlength="25" required value="<?= $e('first_name') ?>"/>
                </div>
                <div><span class="whitee">Your last name:</span><br/>
                    <input class="inputbox1" type="text" name="last_name" maxlength="25" required value="<?= $e('last_name') ?>"/>
                </div>
            </div>
            <br />
            <div class="tablz">
                <div><span class="whitee">Your email:</span><br />
                    <input class="inputbox2" type="email" name="email" maxlength="255" required value="<?= $e('email') ?>"/>
                </div>
            </div>
            <br />
            <div class="tablz">
                <div><span class="whitee">Your message:</span><br />
                    <textarea class="inputbox3" name="message" minlength="10" maxlength="500" required><?= $e('message') ?></textarea>
                </div>
            </div>
            <br />
            <div class="tablzz">
                <input class="verify" type="submit" name="submit" value="Send" />
            </div>

            <!-- Champ piège anti-robots (caché aux humains) -->
            <div style="position:absolute; left:-9999px;" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
        </form>
        <script src="<?= getBaseUrl(); ?>/assets/js/burger.js"></script>

        <?php include 'partials\footer-terminé.php' ?>
        <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll("[data-audio]").forEach(item => {
                item.style.cursor = "pointer";

                item.addEventListener("mouseenter", () => {
                const soundPath = item.getAttribute("data-audio");
                if (soundPath) {
                    new Audio(soundPath).play();
                }
            });
        });
    });
    </script>

    </body>
</html>
