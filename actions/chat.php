<?php
require_once __DIR__ . '/../utils/env.php'; // affichage des erreurs (dev / prod)
/* ---------------------------------------------------------
   TCHAT PAR JEU
   GET  chat.php?action=load&game_id=2   → messages des dernières 24 h
   POST chat.php?action=send             → champs game_id + message
   Réponses en JSON.
--------------------------------------------------------- */
session_start();
require_once __DIR__ . '/../utils/database.php';
require_once __DIR__ . '/../utils/security.php';

header('Content-Type: application/json; charset=utf-8');

const CHAT_MIN_LENGTH = 3;
const CHAT_MAX_LENGTH = 500;

function chatReply(array $data, int $httpCode = 200): void {
    http_response_code($httpCode);
    echo json_encode($data);
    exit;
}

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    chatReply(['status' => 'error', 'message' => 'User not logged in'], 401);
}

$pdo    = getPDO();
$action = $_GET['action'] ?? null;
$gameId = (int)($_POST['game_id'] ?? $_GET['game_id'] ?? 0);

// Le jeu doit exister et être actif
$stmt = $pdo->prepare("SELECT id FROM game WHERE id = ? AND is_active = 1");
$stmt->execute([$gameId]);
if (!$stmt->fetch()) {
    chatReply(['status' => 'error', 'message' => 'Unknown game'], 400);
}

// LOAD : messages du jeu, dernières 24 h
if ($action === 'load') {
    $stmt = $pdo->prepare("
        SELECT m.id, m.message, m.user_id, m.created_at, u.pseudo
        FROM message m
        JOIN main_user u ON u.id = m.user_id
        WHERE m.game_id = ?
          AND m.created_at >= NOW() - INTERVAL 24 HOUR
        ORDER BY m.created_at ASC
    ");
    $stmt->execute([$gameId]);
    chatReply(['status' => 'OK', 'messages' => $stmt->fetchAll()]);
}

// SEND : nouveau message
if ($action === 'send') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        chatReply(['status' => 'error', 'message' => 'POST required'], 405);
    }
    requireCsrfJson();

    $msg    = trim($_POST['message'] ?? '');
    $length = mb_strlen($msg);

    if ($length < CHAT_MIN_LENGTH || $length > CHAT_MAX_LENGTH) {
        chatReply([
            'status'  => 'error',
            'message' => 'Message must be between ' . CHAT_MIN_LENGTH . ' and ' . CHAT_MAX_LENGTH . ' characters'
        ], 400);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO message (game_id, user_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$gameId, $userId, $msg]);
        chatReply(['status' => 'OK']);
    } catch (PDOException $e) {
        error_log('Chat error: ' . $e->getMessage());
        chatReply(['status' => 'error', 'message' => 'Database error'], 500);
    }
}

chatReply(['status' => 'error', 'message' => 'Unknown action'], 400);
