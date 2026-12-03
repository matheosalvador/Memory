<?php
require_once __DIR__ . '/env.php'; // affichage des erreurs (dev / prod)
require_once 'database.php';
require_once 'records.php';
require_once __DIR__ . '/security.php';
$pdo = getPDO();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------------------------------------------------------
   ENREGISTREMENT D'UN SCORE (POST JSON)
   Ajout du champ "data" pour les jeux non-Memory
--------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    requireCsrfJson(); // en-tête X-CSRF-Token envoyé par le JS du jeu

    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        echo json_encode(['status' => 'ERROR', 'message' => 'Invalid JSON']);
        exit;
    }

    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        echo json_encode(['status' => 'ERROR', 'message' => 'User not logged in']);
        exit;
    }

    $game_id    = (int)($input['game_id'] ?? 0);
    $difficulty = $input['difficulty'] ?? null;
    $time       = (int)($input['time'] ?? 0);
    $data       = $input['data'] ?? null; // JSON spécifique aux jeux

    if ($game_id <= 0) {
        echo json_encode(['status' => 'ERROR', 'message' => 'Missing game_id']);
        exit;
    }

    if ($difficulty === null) {
        echo json_encode(['status' => 'ERROR', 'message' => 'Missing difficulty']);
        exit;
    }

    $difficulty = (string)$difficulty;
    if (!in_array($difficulty, ['1', '2', '3'], true)) {
        echo json_encode(['status' => 'ERROR', 'message' => 'Invalid difficulty']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO score (user_id, game_id, difficulty, time, data, created_at)
            VALUES (:user_id, :game_id, :difficulty, :time, :data, NOW())
        ");

        $stmt->execute([
            ':user_id'    => $user_id,
            ':game_id'    => $game_id,
            ':difficulty' => $difficulty,
            ':time'       => $time,
            ':data'       => $data ? json_encode($data) : null
        ]);

        $scoreId = $pdo->lastInsertId();

        // Jeu chronométré : nouveau record ?
        $newRecord = updateRecord($pdo, $game_id, $difficulty, $time, (int)$user_id);

        $pdo->commit();

        echo json_encode(['status' => 'OK', 'message' => 'Score saved', 'id' => $scoreId, 'new_record' => $newRecord]);
    } 
    catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['status' => 'ERROR', 'message' => 'DB error: ' . $e->getMessage()]);
    }

    exit;
}

/* ---------------------------------------------------------
   RÉCUPÉRATION DES SCORES (LISTE)
   Ajout filtres par pseudo et par jeu
--------------------------------------------------------- */
function getScores($game_id = null, $pseudo = '') {
    global $pdo;

    $baseQuery = "
        SELECT 
            s.id,
            s.user_id,
            s.game_id,
            s.difficulty,
            s.time,
            s.data,
            s.created_at,
            u.pseudo AS player_name,
            g.game_name
        FROM score s
        INNER JOIN main_user u ON s.user_id = u.id
        INNER JOIN game g ON s.game_id = g.id
    ";

    $conditions = [];
    $params = [];

    if ($game_id) {
        $conditions[] = "s.game_id = :game_id";
        $params['game_id'] = $game_id;
    }

    if ($pseudo) {
        $conditions[] = "u.pseudo LIKE :pseudo";
        $params['pseudo'] = "%$pseudo%";
    }

    if ($conditions) {
        $baseQuery .= " WHERE " . implode(" AND ", $conditions);
    }

    $baseQuery .= " ORDER BY s.created_at DESC";

    $stmt = $pdo->prepare($baseQuery);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ---------------------------------------------------------
   FORMATTAGE DES DIFFICULTÉS
--------------------------------------------------------- */
function getDifficultyLabel($difficulty) {
    return match($difficulty) {
        '1' => 'Easy',
        '2' => 'Medium',
        '3' => 'Hard',
        default => '-',
    };
}

/* ---------------------------------------------------------
   FORMATTAGE DU TEMPS POUR MEMORY
--------------------------------------------------------- */
function parseScore($score) {
    $timeSec = (int)$score;
    if ($timeSec <= 0) return "-";

    $minutes = floor($timeSec / 60);
    $seconds = $timeSec % 60;

    return sprintf("%02d:%02d", $minutes, $seconds);
}

/* ---------------------------------------------------------
   FORMATAGE DATE
--------------------------------------------------------- */
function parseDate($date) {
    if (!$date) return "-";
    return date("d/m/Y H:i", strtotime($date));
}

/* ---------------------------------------------------------
   AFFICHAGE DU SCORE (générique, pour tous les jeux)
   - "time" > 0  → temps mm:ss (ex : Memory)
   - sinon "data" (JSON) → "Clé: valeur — Clé: valeur"
     ex : {"winner":"red","turns":12} → Winner: red — Turns: 12
   Le résultat est déjà échappé (htmlspecialchars).
--------------------------------------------------------- */
function parseScoreDisplay(array $score) {

    if (!empty($score['time']) && (int)$score['time'] > 0) {
        return parseScore($score['time']);
    }

    if (!empty($score['data'])) {
        $data = json_decode($score['data'], true);

        if (is_array($data)) {
            $parts = [];
            foreach ($data as $key => $value) {
                if (is_scalar($value)) {
                    $parts[] = ucfirst(str_replace('_', ' ', $key)) . ': ' . $value;
                }
            }
            if ($parts) {
                return htmlspecialchars(implode(' — ', $parts));
            }
        }
    }

    return "-";
}

/* ---------------------------------------------------------
   FONCTION DE FORMATAGE UTILISÉE DANS LA PAGE
--------------------------------------------------------- */
function formatScoreValue($gameName, array $score) {
    return parseScoreDisplay($score);
}
