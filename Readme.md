# Memory

Site de jeux en PHP / MySQL : **Power Of Memory**, **Connect 4** et **Game of the Goose**.
Comptes joueurs, photo de profil, scores, records chronométrés, tchat par jeu et formulaire de contact.
Le site est en anglais.

## Prérequis

- [MAMP](https://www.mamp.info/) (ou XAMPP / WAMP) avec :
  - PHP 8.0 ou plus (testé avec PHP 8.3), extension **GD** activée (photos de profil)
  - MySQL 5.7 ou plus
  - Apache avec le listing des dossiers activé (`Options Indexes`) : le Memory lit la liste
    des images d'un thème dans `assets/images/themes/<thème>/`. C'est le réglage par défaut de MAMP.

## Installation avec MAMP

1. **Récupérer le projet** dans le dossier web de MAMP :
   ```powershell
   cd C:\MAMP\htdocs
   git clone https://github.com/matheosalvador/Memory.git
   ```
   (Mac : `/Applications/MAMP/htdocs`.) Le nom du dossier peut être changé : les liens s'adaptent.
2. **Démarrer MAMP** (Start Servers).
3. **Créer la base** : voir [Installer la base de données](#installer-la-base-de-données) ci-dessous.
4. **Créer la configuration** : copier `utils/config.example.php` en `utils/config.php`, puis le remplir :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'projet_flash');
   define('DB_USER', 'root');
   define('DB_PASS', 'root');   // MAMP : root · XAMPP / WAMP : '' (vide)
   define('DB_CHARSET', 'utf8mb4');
   define('APP_ENV', 'dev');    // 'dev' : erreurs affichées · 'prod' : erreurs cachées
   ```
   `utils/config.php` contient le mot de passe de la base : il est dans le `.gitignore` et ne part jamais sur GitHub.
   S'il manque, le site affiche « Missing utils/config.php ».
5. **Ouvrir le site** : http://localhost/Memory/
   (Mac : MAMP utilise souvent le port 8888, donc http://localhost:8888/Memory/.)
6. Se connecter avec un compte de test (ci-dessous) ou créer un compte.

## Installer la base de données

1. Dans phpMyAdmin, créer une base vide `projet_flash` (interclassement `utf8mb4_general_ci`).
2. La sélectionner, onglet **Importer**, choisir `assets/sql/projet_flash.sql`.
   Le script crée toutes les tables et ajoute des données de test. Il refuse de tourner si les tables existent déjà.

Comptes de test (mot de passe `Memory2026!` pour les trois) :

| Email | Pseudo |
|---|---|
| admin@memory.test | Admin |
| player1@memory.test | Player1 |
| player2@memory.test | Player2 |

**Base déjà installée ?** Exécuter dans l'ordre les fichiers `assets/sql/migration_*.sql` qui n'ont pas encore été appliqués :
`migration_etape1_jeux.sql`, `migration_etape2_tchat.sql`, `migration_etape2_contact.sql`, `migration_etape2_records.sql`,
`migration_etape3_anglais.sql`.

## En ligne (production)

- Mettre `APP_ENV` à `'prod'` dans `utils/config.php` : les erreurs PHP ne s'affichent plus, elles vont dans le journal PHP.
  Sans `APP_ENV`, le site se met en `prod` par défaut.
- Utiliser un compte MySQL dédié avec un vrai mot de passe, pas `root`.
- Le dossier `userfiles/` doit être accessible en écriture par PHP (photos de profil).

## Organisation du projet

| Dossier | Contenu |
|---|---|
| `index.php`, `login.php`, `register.php`, `myAccount.php`, `contact.php` | Pages principales |
| `games/<slug>/` | Un dossier par jeu (`memory`, `puissance_4`, `jeux_de_l_oie`) + `more_games` |
| `actions/` | Traitement des formulaires et des appels JavaScript (connexion, compte, tchat…) |
| `partials/` | En-tête, pied de page et tchat, inclus dans les pages |
| `utils/` | Configuration, connexion à la base, sécurité (CSRF), scores, records, validation |
| `assets/` | CSS, JS, images, sons et scripts SQL (`assets/sql/`) |
| `userfiles/<id>/` | Photos de profil envoyées par les joueurs |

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
       headers: {
           'Content-Type': 'application/json',
           'X-CSRF-Token': window.CSRF_TOKEN   // protection CSRF, donné par getGameIdScript()
       },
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
   VALUES ('My game', 'mon_jeu', '🃏', 'Game description', 'mon_jeu.jpg', NULL, 4);
   ```
   `image` : chemin depuis `assets/images/` · `audio` : chemin depuis `assets/audio/` (facultatif)
   Pour cacher un jeu sans le supprimer : `UPDATE game SET is_active = 0 WHERE slug = 'mon_jeu';`
   Le site est en anglais : écrire les textes du jeu en anglais.

## Dépannage

| Problème | Solution |
|---|---|
| « Missing utils/config.php » | Copier `utils/config.example.php` en `utils/config.php` (étape 4) |
| « Database connection error. » | MAMP démarré ? Base `projet_flash` créée ? Identifiants de `config.php` corrects ? |
| Le Memory n'affiche pas de cartes | Activer `Options Indexes` dans la configuration Apache |
| La photo de profil ne s'enregistre pas | Extension GD activée ? `userfiles/` accessible en écriture ? |
| Page blanche | Mettre `APP_ENV` à `'dev'` pour voir l'erreur |
