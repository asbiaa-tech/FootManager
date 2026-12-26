# AUDIT – FootManager

## 1. Sécurité

| Élément | État |
|---|---|
| Authentification Login/Register | Testé |
| Gestion des sessions | Testé |
| Protection des pages Admin | Testé |
| Vérification des rôles Admin/User | Testé |
| Protection CSRF | À vérifier |
| Requêtes préparées PDO | À vérifier |
| Validation côté serveur | À vérifier |
| Échappement des données avec htmlspecialchars | À vérifier |

## 2. Fonctionnalités

| Fonctionnalité | État |
|---|---|
| Affichage des joueurs | Testé |
| Ajout des joueurs | À vérifier |
| Modification des joueurs | À vérifier |
| Suppression des joueurs par POST | À vérifier |
| Pagination des joueurs | Testé |
| Affichage des équipes | À vérifier |
| Affichage des matchs | À vérifier |

## 3. Base de données
- Quatre tables : users, teams, players et matches.
- Présence de clés étrangères.
- Données de test disponibles.
- Plus de 10 joueurs dans la base de données.

## 4. Tests réalisés
- Connexion avec un compte Admin.
- Vérification de l'affichage des actions Admin.
- Connexion avec un compte User.
- Vérification de la dissimulation des actions Admin pour User.
- Tentative d'accès direct à une page réservée à Admin.
- Vérification de la pagination.

## 5. Améliorations possibles
- Renforcer les validations des formulaires.
- Ajouter des tests supplémentaires.
- Améliorer l'interface utilisateur.
- Étendre la gestion des équipes et des matchs.