<?php
require_once __DIR__ . '/database.php';

function getGamesPlayed() {
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM score");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? (int)$result['total'] : 0;
}

// Records : voir utils/records.php

function getTotalPlayers() {
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM main_user");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? (int)$result['total'] : 0;
}

function getPlayersOnline() {
    $pdo = getPDO();
    $stmt = $pdo->query("
        SELECT COUNT(*) AS online 
        FROM main_user 
        WHERE last_activity >= NOW() - INTERVAL 15 MINUTE
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? (int)$result['online'] : 0;
}
