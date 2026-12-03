# Readme.md
Premier projet d'un site avec 3 jeux dessu. 

## Ajouter un jeu

La liste des jeux vient de la table `game`. Le menu de l'accueil, la section « Our games », la page More games et le filtre des scores se mettent à jour tout seuls.

1. **Créer le dossier** `games/<slug>/` avec un `index.php` (ex. `games/mon_jeu/index.php`).
   Le nom du dossier (`slug`) doit être identique à celui enregistré en base.
2. **Dans `index.php` du jeu**, après `helper.php` :
   ```php
   require_once '../../utils/games.php';
   ```
   puis `$currentGame = getCurrentGame();`, et juste avant le script du jeu :
   ```php
   <?= getGameIdScript($currentGame) ?>
   <?php include __DIR__ . '/../../partials/chat.php'; ?>
   <script src="<?= getBaseUrl(); ?>/assets/js/mon_jeu.js"></script>
   ```
   Le tchat du jeu a besoin de `assets/css/chat.css` dans le `<head>`.
3. **Enregistrer un score** depuis le JS :
   ```js
   fetch('../../utils/fct-scores.php', {
       method: 'POST',
       headers: { 'Content-Type': 'application/json' },
       body: JSON.stringify({
           game_id: window.GAME_ID,
           difficulty: '1',          // '1', '2' ou '3'
           time: 0,                  // en secondes si le jeu est chronométré
           data: { points: 120 }     // sinon, ce que tu veux afficher
       })
   });
   ```
   Page Scores : `time` > 0 s'affiche en `mm:ss`, sinon `data` s'affiche en `Points: 120`.
4. **Ajouter la ligne en base** (phpMyAdmin) :
   ```sql
   INSERT INTO game (game_name, slug, icon, description, image, audio, sort_order)
   VALUES ('Mon jeu', 'mon_jeu', '🃏', 'Description du jeu', 'mon_jeu.jpg', NULL, 4);
   ```
   `image` : chemin depuis `assets/images/` · `audio` : chemin depuis `assets/audio/` (facultatif)
   Pour cacher un jeu sans le supprimer : `UPDATE game SET is_active = 0 WHERE slug = 'mon_jeu';`

> Première installation : exécuter `assets/sql/migration_etape1_jeux.sql` une fois pour ajouter ces colonnes à la table `game`.
