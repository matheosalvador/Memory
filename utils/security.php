<?php
/* ---------------------------------------------------------
   PROTECTION CSRF
   Un jeton secret, propre à la session, accompagne chaque envoi
   qui modifie quelque chose. Un autre site ne peut pas le connaître,
   donc il ne peut pas envoyer un formulaire à la place du joueur.

   Formulaire PHP :   <?= csrfField() ?>   puis   requireCsrf() dans l'action
   Appel JavaScript : en-tête 'X-CSRF-Token': window.CSRF_TOKEN
                      (window.CSRF_TOKEN est donné par csrfScript())
--------------------------------------------------------- */

const CSRF_SESSION_KEY = 'csrf_token';
const CSRF_FIELD_NAME  = 'csrf_token';
const CSRF_ERROR       = 'Your session has expired, please try again.';

function startSessionIfNeeded(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/** Le jeton de la session (créé au premier appel). */
function csrfToken(): string {
    startSessionIfNeeded();
    if (empty($_SESSION[CSRF_SESSION_KEY])) {
        $_SESSION[CSRF_SESSION_KEY] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_SESSION_KEY];
}

/** Champ caché à mettre dans chaque <form method="post">. */
function csrfField(): string {
    return '<input type="hidden" name="' . CSRF_FIELD_NAME . '" value="' . htmlspecialchars(csrfToken()) . '">';
}

/** Balise <script> qui donne le jeton au JavaScript (window.CSRF_TOKEN). */
function csrfScript(): string {
    return '<script>window.CSRF_TOKEN = ' . json_encode(csrfToken()) . ';</script>';
}

/** Le jeton envoyé (champ de formulaire ou en-tête X-CSRF-Token) est-il le bon ? */
function isCsrfValid(): bool {
    startSessionIfNeeded();
    $sent     = $_POST[CSRF_FIELD_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION[CSRF_SESSION_KEY] ?? '';
    return is_string($sent) && $expected !== '' && hash_equals($expected, $sent);
}

/**
 * Pour une action de formulaire : si le jeton est faux, message d'erreur
 * et retour à la page $redirectTo.
 */
function requireCsrf(string $redirectTo): void {
    if (isCsrfValid()) {
        return;
    }
    $_SESSION['errors'] = [CSRF_ERROR];
    header('Location: ' . $redirectTo);
    exit;
}

/** Pour un appel JavaScript (réponse JSON) : 403 si le jeton est faux. */
function requireCsrfJson(): void {
    if (isCsrfValid()) {
        return;
    }
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'error', 'message' => CSRF_ERROR]);
    exit;
}
