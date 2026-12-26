# FootManager – Application de gestion d'un club de football

## Présentation
FootManager est une application web dynamique développée en PHP et MySQL dans le cadre d'un projet universitaire. Elle permet de gérer les joueurs et de consulter les équipes et les matchs.

## Technologies utilisées
- PHP 8+
- MySQL / MariaDB
- HTML et CSS
- PDO
- Git et GitHub
- XAMPP

## Installation
1. Copier le dossier `FootManager` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL avec XAMPP.
3. Ouvrir `http://localhost/phpmyadmin`.
4. Importer le fichier `sql/base.sql`.
5. Vérifier la configuration dans `config/database.php`.
6. Ouvrir `http://localhost/FootManager/`.

## Fonctionnalités
- Inscription et connexion des utilisateurs.
- Déconnexion.
- Gestion des sessions.
- Gestion des rôles Admin et User.
- Protection des pages réservées à l'administration.
- Gestion CRUD des joueurs : ajout, affichage, modification et suppression.
- Pagination de la liste des joueurs.
- Affichage des équipes et des informations disponibles sur les matchs.
- Validation des formulaires côté serveur.
- Protection CSRF des formulaires POST.
- Connexion à la base de données avec PDO et requêtes préparées.

## Base de données
La base de données contient quatre tables :
- `users`
- `teams`
- `players`
- `matches`

Elle utilise des clés étrangères pour assurer les relations entre les tables.

Le fichier `sql/base.sql` contient la structure et les données de test, notamment plus de 10 joueurs et un compte administrateur de test.

## Compte administrateur de test
- Email : `admin@footmanager.local`
- Mot de passe : `ChangeMe-FM-2026!`

Ce compte est réservé aux tests du projet.

## Utilisation de l'IA
L'intelligence artificielle a été utilisée comme outil d'assistance pour comprendre certaines notions, corriger des erreurs, améliorer la sécurité et accompagner le développement. Les modifications ont été testées par les membres du groupe.

Le détail des utilisations est disponible dans `JOURNAL-IA.md`.

## Groupe
**CodeXI**

Membres :
- Abdelali Sbiaa
- Mouhsin Mohammed

## Dépôt GitHub
https://github.com/asbiaa-tech/FootManager