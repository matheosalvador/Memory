-- =========================================================
-- ÉTAPE 1 : la table `game` devient la liste officielle des jeux
-- À exécuter une seule fois dans phpMyAdmin sur la base projet_flash
-- =========================================================

-- utf8mb4 obligatoire pour stocker les emojis de la colonne icon
ALTER TABLE game CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

ALTER TABLE game
    ADD COLUMN slug        VARCHAR(64)  NULL UNIQUE AFTER game_name, -- nom du dossier dans games/
    ADD COLUMN icon        VARCHAR(16)  NULL AFTER slug,             -- emoji affiché dans les menus
    ADD COLUMN description TEXT         NULL AFTER icon,
    ADD COLUMN image       VARCHAR(255) NULL AFTER description,      -- chemin depuis assets/images/
    ADD COLUMN audio       VARCHAR(255) NULL AFTER image,            -- chemin depuis assets/audio/
    ADD COLUMN sort_order  INT          NOT NULL DEFAULT 0 AFTER audio,
    ADD COLUMN is_active   TINYINT(1)   NOT NULL DEFAULT 1 AFTER sort_order;

-- Jeux existants (on se base sur le nom, pas sur l'id)
UPDATE game SET slug = 'memory', icon = '🧠', sort_order = 1,
    image = 'memory.jpg', audio = 'accueil/memorygame.mp3',
    description = 'Challenge your memory by flipping cards: simple, fast and addictive!'
WHERE game_name = 'Power Of Memory';

UPDATE game SET slug = 'puissance_4', icon = '⭕', sort_order = 2,
    image = 'game3.jpg', audio = 'accueil/puissance4.mp3',
    description = 'Face a friend or the AI in this timeless strategy classic. Align four tokens to win!'
WHERE game_name = 'Puissance 4';

UPDATE game SET slug = 'jeux_de_l_oie', icon = '🎲', sort_order = 3,
    image = 'game2.jpg', audio = 'accueil/doctorwho.mp3',
    description = 'Roll the dice and race up to 4 players to the end of the goose board!'
WHERE game_name = 'Jeu de l\'oie';

-- Exemple pour ajouter un nouveau jeu (dossier games/mon_jeu/) :
-- INSERT INTO game (game_name, slug, icon, description, image, sort_order)
-- VALUES ('Mon jeu', 'mon_jeu', '🃏', 'Description du jeu', 'mon_jeu.jpg', 4);
