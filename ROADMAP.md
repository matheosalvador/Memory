# Roadmap – Projet Memory

> Roadmap de Lucas.
> Cocher les cases au fur et à mesure : `- [x]`.

---

## Étape 1 – Pouvoir ajouter autant de jeux qu'on veut

Objectif : ajouter un nouveau jeu sans toucher à 10 fichiers différents.

- [x] Liste des jeux tirée de la table `game` (nom, dossier, icône, description) au lieu de liens écrits en dur dans `index.php`
- [x] Ne plus écrire les `game_id` en dur dans le JS (1 = Memory, 2 = Puissance 4, 3 = Oie) : la page du jeu transmet son id
- [x] Une structure commune pour chaque jeu : `games/<nom_du_jeu>/index.php` + son CSS + son JS
- [x] Un même système de scores pour tous les jeux (`utils/fct-scores.php` + colonne `data` en JSON)
- [x] Page Scores avec un filtre par jeu qui s'adapte tout seul aux nouveaux jeux
- [x] Page « More games » : remplacer les liens d'exemple par de vrais jeux, créer `more_games.css`
- [x] Petit guide « Ajouter un jeu » dans le README

## Étape 2 – Toutes les fonctionnalités actuelles qui marchent

- [x] **Tchat** : un tchat par jeu (aujourd'hui tout est bloqué sur `game_id = 1`), vérifier l'envoi et l'affichage
- [x] **Contact** : vraiment envoyer le message (`utils/send_contact.php` est incomplet et pas utilisé) → enregistré dans la table `contact_message`
- [x] **Records** : mettre à jour les tables `records` / `record_history` quand un record est battu (l'accueil affiche toujours 120 s)
- [x] **Mon compte** : pouvoir changer l'email sans être obligé de changer le mot de passe
- [x] **Photo de profil** : vérifier la taille (2 Mo) et le type (images seulement), supprimer le dossier `userfiles/$id`
- [x] **Connexion Google** : la brancher ou retirer le bouton → bouton retiré
- [x] **Base de données** : un script SQL propre qui crée tout d'un coup (sans la pile d'`ALTER`), avec des comptes de test qui peuvent se connecter (mots de passe hashés)
- [x] Lien « More games » cassé et page qui plantait
- [x] Compteur de joueurs en ligne

## Étape 3 – Peaufiner les détails

- [x] Supprimer ou remplir les fichiers vides (`disconnect.php`, `common.php`, `security.php`, `validators.php`, `utils/userConnexion.php`, `setup_game.php`)
- [x] Cacher les erreurs PHP à l'écran (`display_errors`) en dehors du développement → `APP_ENV` dans `config.php`, réglé dans `utils/env.php`
- [ ] Protection CSRF sur les formulaires
- [ ] Chemins avec `/` partout (pas de `\`), noms de fichiers sans accents (`header-terminé.php`…)
- [ ] Une seule langue sur le site (aujourd'hui mélange français / anglais) et `lang` correct dans le HTML
- [ ] README complet : installation MAMP, import de la base, configuration de `config.php`

## Étape 4 – Revoir le style et les sons

- [ ] Harmoniser le design entre toutes les pages (couleurs, polices, boutons, header / footer)
- [ ] Responsive : vérifier chaque page sur téléphone
- [ ] Sons : ajouter un son sur les textes et les actions (clics, survols, victoire, défaite…) de façon cohérente sur tout le site
- [ ] Bouton pour couper / remettre le son, mémorisé d'une page à l'autre
- [ ] Alléger les médias (`assets/audio` ≈ 32 Mo, `assets/images` ≈ 13 Mo, vidéo ≈ 7 Mo)

---

## Idées en vrac

_(à ajouter ici)_
