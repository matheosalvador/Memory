<?php
/* ---------------------------------------------------------
   MODIFICATION DU COMPTE (utilisé par account_action.php)
--------------------------------------------------------- */

/** L'email est-il déjà pris par un autre compte ? */
function checkEmailExists(string $email, int $id): bool {
    $stmt = getPDO()->prepare("SELECT 1 FROM main_user WHERE email = :email AND id != :id");
    $stmt->execute([':email' => $email, ':id' => $id]);
    return $stmt->fetch() !== false;
}

/** Vérifie le mot de passe actuel du joueur. */
function checkUserPassword(int $id, string $password): bool {
    $stmt = getPDO()->prepare("SELECT mdp FROM main_user WHERE id = ?");
    $stmt->execute([$id]);
    $hash = $stmt->fetchColumn();
    return $hash !== false && password_verify($password, $hash);
}

/** Même règle qu'à l'inscription : 8 caractères, une majuscule, un chiffre, un caractère spécial. */
function isStrongPassword(string $password): bool {
    return (bool)preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W]).{8,}$/', $password);
}

/**
 * Met à jour l'email et/ou le mot de passe.
 * $newPassword = null → le mot de passe ne change pas.
 */
function updateUser(int $id, string $email, ?string $newPassword): bool {
    if ($newPassword === null) {
        $stmt = getPDO()->prepare("UPDATE main_user SET email = ? WHERE id = ?");
        return $stmt->execute([$email, $id]);
    }

    $stmt = getPDO()->prepare("UPDATE main_user SET email = ?, mdp = ? WHERE id = ?");
    return $stmt->execute([$email, password_hash($newPassword, PASSWORD_DEFAULT), $id]);
}
