# ChallengeHub

> Projet d'équipe réalisé par **Tasnim Oueslati** et **Maram Antar** (ESSECT, Licence Business Computing).

Plateforme web où les utilisateurs publient des **défis** (développement web, mobile, IA, design…), y **participent** avec un projet (image + lien), **votent** pour leurs participations préférées et laissent des **commentaires**. Un classement Top 3 est calculé pour chaque défi.

## Fonctionnalités
- Inscription / connexion (mots de passe hachés avec `password_hash`)
- Création, modification et suppression de ses propres défis (image, catégorie, date limite)
- Participation à un défi (une seule par défi), modification et suppression
- Votes (un vote par participation et par utilisateur) et Top 3 par défi
- Commentaires sur les participations
- Recherche par mot-clé, filtre par catégorie, tri (plus récents, plus anciens, plus populaires)
- Profil utilisateur avec ses défis et ses participations

## Technologies
PHP (programmation orientée objet, architecture MVC), MySQL (PDO), HTML, CSS, JavaScript.

## Sécurité
Requêtes préparées (PDO) contre l'injection SQL, échappement des sorties contre le XSS, vérification du propriétaire avant toute modification ou suppression, suppressions en POST, et téléversement limité aux vraies images (jpg, png, gif, webp) avec des noms de fichiers aléatoires.

## Installation (XAMPP)
1. Copiez le dossier dans `C:\xampp\htdocs\` et **nommez-le `challengehub`** (les liens du projet utilisent `/challengehub/`).
2. Démarrez **Apache** et **MySQL** dans XAMPP.
3. Dans phpMyAdmin, importez le fichier **`database.sql`** (il crée la base `challengehub` et les tables).
4. Ouvrez http://localhost/challengehub/index.php et créez un compte.

La connexion à la base (utilisateur `root`, sans mot de passe, comme dans XAMPP) se règle dans `config/database.php`.

## Structure
```
index.php            page d'accueil (liste des défis)
config/              connexion à la base
app/models/          accès aux données (User, Defi, Participation, Vote, Comment)
app/controllers/     logique et actions des formulaires
app/views/           pages (connexion, profil, ajout de défi…)
public/              CSS, JavaScript, images
database.sql         schéma de la base de données
```
