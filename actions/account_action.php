<?php
require_once __DIR__ . '/../utils/env.php'; // affichage des erreurs (dev / prod)
/* ---------------------------------------------------------
   MON COMPTE : changer l'email et/ou le mot de passe
   - le mot de passe actuel est toujours demandé
   - nouveau mot de passe vide = on garde l'ancien
--------------------------------------------------------- */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../utils/database.php';
require_once __DIR__ . '/../utils/validators.php';
require_once __DIR__ . '/userUpdate.php';
require_once __DIR__ . '/../utils/security.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../myAccount.php');
    exit;
}

requireCsrf('../myAccount.php');

$id              = (int)$_SESSION['user_id'];
$email           = trim($_POST['email'] ?? '');
$currentPassword = $_POST['current_password'] ?? '';
$newPassword     = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$errors          = [];
$success         = '';

// Mot de passe actuel
if ($currentPassword === '' || !checkUserPassword($id, $currentPassword)) {
    $errors[] = 'Current password is incorrect.';
}

// Email
if (!isValidEmail($email)) {
    $errors[] = 'Invalid email.';
} elseif (checkEmailExists($email, $id)) {
    $errors[] = 'Email already in use.';
}

// Nouveau mot de passe (facultatif)
if ($newPassword !== '') {
    if (!isStrongPassword($newPassword)) {
        $errors[] = 'New password: ' . PASSWORD_RULE_MESSAGE;
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = 'The two new passwords do not match.';
    }
}

if (!$errors) {
    $passwordChanged = $newPassword !== '';
    $stmt = getPDO()->prepare("SELECT email FROM main_user WHERE id = ?");
    $stmt->execute([$id]);
    $emailChanged    = $email !== $stmt->fetchColumn();

    if (updateUser($id, $email, $passwordChanged ? $newPassword : null)) {
        $_SESSION['email'] = $email;

        if ($emailChanged && $passwordChanged) {
            $success = 'Email and password updated!';
        } elseif ($passwordChanged) {
            $success = 'Password updated!';
        } elseif ($emailChanged) {
            $success = 'Email updated!';
        } else {
            $success = 'Nothing to change.';
        }
    } else {
        $errors[] = 'Save failed, please try again.';
    }
}

// Messages affichés par myAccount.php
$_SESSION['errors']  = $errors;
$_SESSION['success'] = $success;

header('Location: ../myAccount.php');
exit;
