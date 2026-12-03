<?php
/* ---------------------------------------------------------
   FORMULAIRE DE CONTACT
   Les messages sont enregistrés dans la table contact_message
   (pas d'envoi de mail : mail() ne marche pas sous MAMP).
--------------------------------------------------------- */
require_once __DIR__ . '/database.php';

const CONTACT_NAME_MAX    = 25;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 500;

/** Nettoie les champs reçus du formulaire. */
function getContactInput(array $post): array {
    return [
        'first_name' => trim($post['first_name'] ?? ''),
        'last_name'  => trim($post['last_name'] ?? ''),
        'email'      => trim($post['email'] ?? ''),
        'message'    => trim($post['message'] ?? ''),
    ];
}

/** Liste des erreurs (vide si tout est bon). */
function validateContact(array $data): array {
    $errors = [];

    foreach (['first_name' => 'First name', 'last_name' => 'Last name'] as $field => $label) {
        $length = mb_strlen($data[$field]);
        if ($length === 0) {
            $errors[] = "$label is required.";
        } elseif ($length > CONTACT_NAME_MAX) {
            $errors[] = "$label must be " . CONTACT_NAME_MAX . " characters max.";
        }
    }

    if ($data['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 255) {
        $errors[] = 'Email is not valid.';
    }

    $length = mb_strlen($data['message']);
    if ($length < CONTACT_MESSAGE_MIN || $length > CONTACT_MESSAGE_MAX) {
        $errors[] = 'Message must be between ' . CONTACT_MESSAGE_MIN . ' and ' . CONTACT_MESSAGE_MAX . ' characters.';
    }

    return $errors;
}

/** Enregistre le message. Retourne false en cas d'erreur base de données. */
function saveContactMessage(array $data, ?int $userId): bool {
    try {
        $stmt = getPDO()->prepare("
            INSERT INTO contact_message (user_id, first_name, last_name, email, message)
            VALUES (:user_id, :first_name, :last_name, :email, :message)
        ");
        return $stmt->execute([
            'user_id'    => $userId,
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'message'    => $data['message'],
        ]);
    } catch (PDOException $e) {
        error_log('Contact error: ' . $e->getMessage());
        return false;
    }
}

/** Email du joueur connecté, pour pré-remplir le formulaire. */
function getUserEmail(int $userId): string {
    $stmt = getPDO()->prepare("SELECT email FROM main_user WHERE id = ?");
    $stmt->execute([$userId]);
    return (string)($stmt->fetchColumn() ?: '');
}
