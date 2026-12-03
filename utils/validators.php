<?php
/* ---------------------------------------------------------
   RÈGLES DE VALIDATION COMMUNES
   Utilisées par l'inscription (register_action.php)
   et Mon compte (account_action.php).
--------------------------------------------------------- */

const PSEUDO_MIN_LENGTH = 4;
const PSEUDO_MAX_LENGTH = 25;
const EMAIL_MAX_LENGTH  = 255;

const PASSWORD_RULE_MESSAGE = 'The password must contain at least 8 characters, one uppercase letter, one number, and one special character.';

function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        && mb_strlen($email) <= EMAIL_MAX_LENGTH;
}

function isValidPseudo(string $pseudo): bool {
    $length = mb_strlen($pseudo);
    return $length >= PSEUDO_MIN_LENGTH && $length <= PSEUDO_MAX_LENGTH;
}

/** 8 caractères minimum, une majuscule, un chiffre, un caractère spécial. */
function isStrongPassword(string $password): bool {
    return (bool)preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W]).{8,}$/', $password);
}
