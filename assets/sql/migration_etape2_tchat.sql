-- =========================================================
-- ÉTAPE 2 : tchat par jeu
-- À exécuter une seule fois dans phpMyAdmin sur la base projet_flash
-- =========================================================

-- utf8mb4 obligatoire pour accepter les emojis dans les messages
ALTER TABLE message CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Accélère le chargement du tchat d'un jeu (messages des dernières 24 h)
ALTER TABLE message ADD INDEX idx_message_game_date (game_id, created_at);
