<?php
/* ---------------------------------------------------------
   RECORDS (jeux chronométrés)
   Table records        : le meilleur temps par (jeu, difficulté)
   Table record_history : une ligne chaque fois qu'un record est battu
--------------------------------------------------------- */
require_once __DIR__ . '/database.php';

/**
 * Met à jour le record si $time le bat (temps plus petit).
 * À appeler dans la transaction qui enregistre le score.
 * Retourne true si c'est un nouveau record.
 */
function updateRecord(PDO $pdo, int $gameId, string $difficulty, int $time, int $userId): bool {
    if ($time <= 0) {
        return false; // jeu non chronométré
    }

    // FOR UPDATE : deux parties finies en même temps ne battent pas le record "à moitié"
    $stmt = $pdo->prepare("
        SELECT record_time FROM records
        WHERE game_id = ? AND difficulty = ?
        FOR UPDATE
    ");
    $stmt->execute([$gameId, $difficulty]);
    $current = $stmt->fetchColumn();

    if ($current !== false && $time >= (int)$current) {
        return false; // pas mieux que le record actuel
    }

    $pdo->prepare("
        INSERT INTO records (game_id, difficulty, record_time, player_id, record_count)
        VALUES (?, ?, ?, ?, 1)
        ON DUPLICATE KEY UPDATE
            record_time  = VALUES(record_time),
            player_id    = VALUES(player_id),
            record_count = record_count + 1
    ")->execute([$gameId, $difficulty, $time, $userId]);

    $pdo->prepare("
        INSERT INTO record_history (game_id, difficulty, record_time, player_id, beaten_at)
        VALUES (?, ?, ?, ?, CURDATE())
    ")->execute([$gameId, $difficulty, $time, $userId]);

    return true;
}

/** Record d'un jeu pour une difficulté (null s'il n'y en a pas encore). */
function getRecord(int $gameId, string $difficulty): ?array {
    $stmt = getPDO()->prepare("
        SELECT r.record_time, r.player_id, r.updated_at, u.pseudo
        FROM records r
        LEFT JOIN main_user u ON u.id = r.player_id
        WHERE r.game_id = ? AND r.difficulty = ?
    ");
    $stmt->execute([$gameId, $difficulty]);
    return $stmt->fetch() ?: null;
}

/** Nombre de records battus aujourd'hui (tous jeux, ou un seul jeu). */
function countRecordsBeatenToday(?int $gameId = null): int {
    $sql = "SELECT COUNT(*) FROM record_history WHERE beaten_at = CURDATE()";
    $params = [];
    if ($gameId !== null) {
        $sql .= " AND game_id = ?";
        $params[] = $gameId;
    }
    $stmt = getPDO()->prepare($sql);
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

/** Secondes → "01m25". */
function formatRecordTime(int $seconds): string {
    return sprintf('%02dm%02d', intdiv($seconds, 60), $seconds % 60);
}
