<?php
/* ---------------------------------------------------------
   GESTION DES JEUX
   La table `game` est la seule liste des jeux du site.
   Ajouter un jeu = créer games/<slug>/index.php + une ligne dans `game`.
   À inclure APRÈS utils/helper.php.
--------------------------------------------------------- */
require_once __DIR__ . '/database.php';

if (!function_exists('getBaseUrl')) {
    require_once __DIR__ . '/helper.php';
}

/** Liste des jeux (actifs par défaut), triés pour l'affichage. */
function getGames(bool $onlyActive = true): array {
    $sql = "SELECT id, game_name, slug, icon, description, image, audio, sort_order, is_active
            FROM game";
    if ($onlyActive) {
        $sql .= " WHERE is_active = 1 AND slug IS NOT NULL";
    }
    $sql .= " ORDER BY sort_order ASC, game_name ASC";
    return getPDO()->query($sql)->fetchAll();
}

/** Un jeu à partir du nom de son dossier. */
function getGameBySlug(string $slug): ?array {
    $stmt = getPDO()->prepare("SELECT * FROM game WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);
    $game = $stmt->fetch();
    return $game ?: null;
}

/** Le jeu de la page en cours : déduit du dossier games/<slug>/. */
function getCurrentGame(): ?array {
    $slug = basename(dirname(realpath($_SERVER['SCRIPT_FILENAME'])));
    return getGameBySlug($slug);
}

function getGameUrl(array $game): string {
    return getBaseUrl() . '/games/' . rawurlencode($game['slug']) . '/index.php';
}

function getGameImageUrl(array $game): string {
    return getBaseUrl() . '/assets/images/' . ($game['image'] ?: 'manette.png');
}

function getGameAudioUrl(array $game): ?string {
    return $game['audio'] ? getBaseUrl() . '/assets/audio/' . $game['audio'] : null;
}

/** Balises <script> qui donnent au JavaScript l'id du jeu (window.GAME_ID) et le jeton CSRF (window.CSRF_TOKEN). */
function getGameIdScript(?array $game): string {
    $id = $game ? (int)$game['id'] : 'null';
    return "<script>window.GAME_ID = $id;</script>" . csrfScript();
}
