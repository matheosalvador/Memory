-- =========================================================
-- ÉTAPE 3 : site entièrement en anglais
-- À exécuter une seule fois dans phpMyAdmin sur la base projet_flash
-- Seuls les noms affichés changent : les slugs (dossiers) restent les mêmes.
-- =========================================================

UPDATE game SET game_name = 'Connect 4'         WHERE slug = 'puissance_4';
UPDATE game SET game_name = 'Game of the Goose' WHERE slug = 'jeux_de_l_oie';
