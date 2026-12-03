-- =========================================================
-- ÉTAPE 2 : records par jeu et par difficulté
-- À exécuter une seule fois dans phpMyAdmin sur la base projet_flash
-- Un record = le meilleur temps (le plus petit) d'un jeu chronométré.
-- =========================================================

-- 1. records : un record par (jeu, difficulté) au lieu d'un par difficulté
ALTER TABLE records ADD COLUMN game_id INT UNSIGNED NULL AFTER id;
UPDATE records SET game_id = (SELECT id FROM game WHERE slug = 'memory'); -- anciens records = Memory
ALTER TABLE records
    MODIFY game_id INT UNSIGNED NOT NULL,
    DROP INDEX unique_difficulty,
    ADD UNIQUE KEY unique_game_difficulty (game_id, difficulty),
    ADD CONSTRAINT fk_records_game FOREIGN KEY (game_id) REFERENCES game(id);

-- 2. record_history : on garde aussi le jeu dans l'historique
ALTER TABLE record_history ADD COLUMN game_id INT UNSIGNED NULL AFTER id;
UPDATE record_history SET game_id = (SELECT id FROM game WHERE slug = 'memory');
ALTER TABLE record_history
    MODIFY game_id INT UNSIGNED NOT NULL,
    ADD KEY idx_history_date (beaten_at),
    ADD CONSTRAINT fk_history_game FOREIGN KEY (game_id) REFERENCES game(id);

-- 3. Remplir les records à partir des scores déjà enregistrés (meilleur temps, le plus ancien en cas d'égalité)
INSERT INTO records (game_id, difficulty, record_time, player_id, record_count)
SELECT s.game_id, s.difficulty, s.time, s.user_id, 1
FROM score s
WHERE s.time > 0
  AND s.id = (
      SELECT s2.id FROM score s2
      WHERE s2.game_id = s.game_id AND s2.difficulty = s.difficulty AND s2.time > 0
      ORDER BY s2.time ASC, s2.created_at ASC, s2.id ASC
      LIMIT 1
  )
ON DUPLICATE KEY UPDATE
    record_time = IF(VALUES(record_time) < record_time, VALUES(record_time), record_time),
    player_id   = IF(VALUES(record_time) < record_time, VALUES(player_id), player_id);
