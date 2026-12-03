-- =========================================================
-- PROJET MEMORY : création complète de la base
--
-- Installation (phpMyAdmin) :
--   1. Créer une base vide « projet_flash », interclassement utf8mb4_general_ci
--   2. La sélectionner, onglet Importer, choisir ce fichier
--
-- Ce script crée toutes les tables d'un coup (plus besoin des anciens ALTER)
-- et ajoute des données de test.
-- Il échoue si les tables existent déjà : il n'écrase jamais une base remplie.
--
-- Comptes de test (mot de passe identique pour les 3) : Memory2026!
--   admin@memory.test   → Admin
--   player1@memory.test → Player1
--   player2@memory.test → Player2
--
-- Une base déjà installée se met à jour avec les fichiers migration_*.sql.
-- =========================================================

SET NAMES utf8mb4;


-- ---------------------------------------------------------
-- Joueurs
-- ---------------------------------------------------------
CREATE TABLE main_user (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email         VARCHAR(255) NOT NULL,
    mdp           VARCHAR(255) NOT NULL,          -- hash password_hash()
    pseudo        VARCHAR(255) NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_activity DATETIME     NULL,              -- compteur « joueurs en ligne »
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_email (email),
    UNIQUE KEY uq_user_pseudo (pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------
-- Jeux : la liste officielle des jeux du site
-- slug = nom du dossier games/<slug>/
-- ---------------------------------------------------------
CREATE TABLE game (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    game_name   VARCHAR(100) NOT NULL,
    slug        VARCHAR(64)  NOT NULL,
    icon        VARCHAR(16)  NULL,                -- emoji affiché dans les menus
    description TEXT         NULL,
    image       VARCHAR(255) NULL,                -- chemin depuis assets/images/
    audio       VARCHAR(255) NULL,                -- chemin depuis assets/audio/
    sort_order  INT          NOT NULL DEFAULT 0,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_game_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------
-- Scores : time en secondes (jeux chronométrés), sinon data en JSON
-- ---------------------------------------------------------
CREATE TABLE score (
    id         INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED       NOT NULL,
    game_id    INT UNSIGNED       NOT NULL,
    difficulty ENUM('1','2','3')  NOT NULL,
    time       INT                NOT NULL DEFAULT 0,
    data       JSON               NULL,
    created_at DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_score_user (user_id),
    KEY idx_score_game (game_id, difficulty),
    CONSTRAINT fk_score_user FOREIGN KEY (user_id) REFERENCES main_user(id),
    CONSTRAINT fk_score_game FOREIGN KEY (game_id) REFERENCES game(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------
-- Records : le meilleur temps par (jeu, difficulté)
-- ---------------------------------------------------------
CREATE TABLE records (
    id           INT               NOT NULL AUTO_INCREMENT,
    game_id      INT UNSIGNED      NOT NULL,
    difficulty   ENUM('1','2','3') NOT NULL,
    record_time  INT               NOT NULL,
    player_id    INT UNSIGNED      NULL,
    record_count INT UNSIGNED      NOT NULL DEFAULT 0,   -- nombre de fois où le record a été battu
    updated_at   TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_records_game_difficulty (game_id, difficulty),
    KEY idx_records_player (player_id),
    CONSTRAINT fk_records_game   FOREIGN KEY (game_id)   REFERENCES game(id),
    CONSTRAINT fk_records_player FOREIGN KEY (player_id) REFERENCES main_user(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Une ligne chaque fois qu'un record est battu (« records battus aujourd'hui »)
CREATE TABLE record_history (
    id          INT               NOT NULL AUTO_INCREMENT,
    game_id     INT UNSIGNED      NOT NULL,
    difficulty  ENUM('1','2','3') NOT NULL,
    record_time INT               NOT NULL,
    player_id   INT UNSIGNED      NULL,
    beaten_at   DATE              NOT NULL,
    PRIMARY KEY (id),
    KEY idx_history_date (beaten_at),
    KEY idx_history_player (player_id),
    CONSTRAINT fk_history_game   FOREIGN KEY (game_id)   REFERENCES game(id),
    CONSTRAINT fk_history_player FOREIGN KEY (player_id) REFERENCES main_user(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------
-- Tchat : un tchat par jeu (messages des dernières 24 h affichés)
-- ---------------------------------------------------------
CREATE TABLE message (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    game_id    INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NOT NULL,
    message    TEXT         NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_message_game_date (game_id, created_at),
    KEY idx_message_user (user_id),
    CONSTRAINT fk_message_game FOREIGN KEY (game_id) REFERENCES game(id),
    CONSTRAINT fk_message_user FOREIGN KEY (user_id) REFERENCES main_user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Messagerie privée (prévue, pas encore utilisée par le site)
CREATE TABLE messagerie_privee (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_sender_id   INT UNSIGNED NOT NULL,
    user_receiver_id INT UNSIGNED NOT NULL,
    msg              TEXT         NOT NULL,
    is_read          TINYINT(1)   NOT NULL DEFAULT 0,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    read_at          DATETIME     NULL,
    PRIMARY KEY (id),
    KEY idx_private_receiver (user_receiver_id, is_read),
    CONSTRAINT fk_private_sender   FOREIGN KEY (user_sender_id)   REFERENCES main_user(id) ON DELETE CASCADE,
    CONSTRAINT fk_private_receiver FOREIGN KEY (user_receiver_id) REFERENCES main_user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------
-- Formulaire de contact
-- ---------------------------------------------------------
CREATE TABLE contact_message (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NULL,                 -- rempli si l'expéditeur était connecté
    first_name VARCHAR(25)  NOT NULL,
    last_name  VARCHAR(25)  NOT NULL,
    email      VARCHAR(255) NOT NULL,
    message    TEXT         NOT NULL,
    is_read    TINYINT(1)   NOT NULL DEFAULT 0,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_contact_created (created_at),
    CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES main_user(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- DONNÉES DE TEST
-- =========================================================

-- Les 3 jeux du site
INSERT INTO game (id, game_name, slug, icon, description, image, audio, sort_order) VALUES
(1, 'Power Of Memory', 'memory',        '🧠', 'Challenge your memory by flipping cards: simple, fast and addictive!',               'memory.jpg', 'accueil/memorygame.mp3', 1),
(2, 'Connect 4',       'puissance_4',   '⭕', 'Face a friend or the AI in this timeless strategy classic. Align four tokens to win!', 'game3.jpg',  'accueil/puissance4.mp3', 2),
(3, 'Game of the Goose', 'jeux_de_l_oie', '🎲', 'Roll the dice and race up to 4 players to the end of the goose board!',              'game2.jpg',  'accueil/doctorwho.mp3',  3);

-- Comptes de test, mot de passe : Memory2026!
INSERT INTO main_user (id, email, mdp, pseudo) VALUES
(1, 'admin@memory.test',   '$2y$10$AsiGzIa.nLjcQCWtKYj3DO44aCPjl.pDOYoLI7a.01w6FW8.njJ8W', 'Admin'),
(2, 'player1@memory.test', '$2y$10$AsiGzIa.nLjcQCWtKYj3DO44aCPjl.pDOYoLI7a.01w6FW8.njJ8W', 'Player1'),
(3, 'player2@memory.test', '$2y$10$AsiGzIa.nLjcQCWtKYj3DO44aCPjl.pDOYoLI7a.01w6FW8.njJ8W', 'Player2');

-- Quelques parties
INSERT INTO score (user_id, game_id, difficulty, time, data, created_at) VALUES
(1, 1, '1',  52, NULL, NOW() - INTERVAL 3 DAY),
(2, 1, '1',  47, NULL, NOW() - INTERVAL 2 DAY),
(3, 1, '1',  61, NULL, NOW() - INTERVAL 1 DAY),
(2, 1, '2', 128, NULL, NOW() - INTERVAL 2 DAY),
(1, 1, '3', 305, NULL, NOW() - INTERVAL 1 DAY),
(1, 2, '3',   0, '{"winner": "yellow", "turns": 16}',                    NOW() - INTERVAL 2 DAY),
(2, 2, '1',   0, '{"winner": "red", "turns": 11}',                       NOW() - INTERVAL 1 DAY),
(3, 3, '1',   0, '{"player": "Player2", "position": 63, "turns": 21}',   NOW() - INTERVAL 1 DAY);

-- Records déduits des scores chronométrés (meilleur temps par jeu et difficulté)
INSERT INTO records (game_id, difficulty, record_time, player_id, record_count)
SELECT s.game_id, s.difficulty, s.time, s.user_id, 1
FROM score s
WHERE s.time > 0
  AND s.id = (
      SELECT s2.id FROM score s2
      WHERE s2.game_id = s.game_id AND s2.difficulty = s.difficulty AND s2.time > 0
      ORDER BY s2.time ASC, s2.created_at ASC, s2.id ASC
      LIMIT 1
  );

-- Un message dans chaque tchat
INSERT INTO message (game_id, user_id, message) VALUES
(1, 1, 'Welcome to the Memory chat! 🧠'),
(2, 2, 'Who wants a rematch? ⭕'),
(3, 3, 'I always land on the well... 🎲');
