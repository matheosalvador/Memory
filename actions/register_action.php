<?php
// Chemin vers tes fonctions helper et la base
require_once(__DIR__ . '/../utils/helper.php');
require_once(__DIR__ . '/../utils/database.php');
require_once(__DIR__ . '/../utils/validators.php');

session_start();

$errors = [];
$success = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('../register.php');

    $email = trim($_POST['email'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation email
    if (!isValidEmail($email)) {
        $errors[] = "Invalid email.";
    }

    // Validation pseudo
    if (!isValidPseudo($pseudo)) {
        $errors[] = "The pseudo must be between " . PSEUDO_MIN_LENGTH . " and " . PSEUDO_MAX_LENGTH . " characters long.";
    }

    // Validation mot de passe
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    if (!isStrongPassword($password)) {
        $errors[] = PASSWORD_RULE_MESSAGE;
    }

    // Vérification existence email ou pseudo
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM main_user WHERE email = :email OR pseudo = :pseudo");
    $stmt->execute(['email' => $email, 'pseudo' => $pseudo]);
    if ($stmt->fetch()) {
        $errors[] = "Email or pseudo already in use.";
    }

    // Si pas d'erreurs, insertion
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO main_user (email, mdp, pseudo) VALUES (:email, :mdp, :pseudo)");
        $stmt->execute([
            'email' => $email,
            'mdp' => $hashed,
            'pseudo' => $pseudo
        ]);
        $success = "Registration successful! You can now log in.";
    
        $_SESSION['success'] = $success;
        header("Location: ../login.php");
        exit;
    } else {
        // Stockage des messages pour affichage
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['email' => $email, 'pseudo' => $pseudo];
        header("Location: ../register.php");
        exit;
    }
}