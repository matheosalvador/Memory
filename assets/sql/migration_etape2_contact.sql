-- =========================================================
-- ÉTAPE 2 : messages du formulaire de contact
-- À exécuter une seule fois dans phpMyAdmin sur la base projet_flash
-- Lire les messages : SELECT * FROM contact_message ORDER BY created_at DESC;
-- =========================================================

CREATE TABLE contact_message (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NULL,                  -- rempli si l'expéditeur était connecté
    first_name  VARCHAR(25)  NOT NULL,
    last_name   VARCHAR(25)  NOT NULL,
    email       VARCHAR(255) NOT NULL,
    message     TEXT         NOT NULL,
    is_read     TINYINT(1)   NOT NULL DEFAULT 0,    -- 1 quand le message a été traité
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_contact_created (created_at),
    CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES main_user(id) ON DELETE SET NULL
) ENGINE=InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
