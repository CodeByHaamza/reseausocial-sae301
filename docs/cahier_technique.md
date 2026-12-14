# Cahier Technique — SocialFlow (SAÉ S3.01)

## Architecture MVC

Le projet suit une architecture **Modèle-Vue-Contrôleur (MVC)** sans framework externe en PHP 8.3 :

- **Front Controller (`index.php` + `routes.php`)** : point d'entrée unique routant les paramètres `?page=` et `?action=` vers le contrôleur approprié.
- **Modèles (`src/models/`)** : encapsulation des requêtes préparées PDO (`User`, `Post`, `Comment`, `Like`, `Message`, `FriendRequest`, `Admin`).
- **Contrôleurs (`src/controllers/`)** : gestion de session unifiée, validation des entrées, upload d'images sécurisé et délégation aux vues.
- **Vues (`src/views/`)** : templates PHP avec échappement systématique `htmlspecialchars()` contre les failles XSS.

## Base de données & Sécurité

- **SGBD** : MariaDB 11 / MySQL 8 (`sql/init.sql`), jeu de caractères `utf8mb4_unicode_ci`.
- **Mots de passe** : hachage `bcrypt` (`password_hash` / `password_verify`) avec migration transparente des anciens empreintes SHA-256.
- **Configuration** : externalisée via variables d'environnement (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).
- **Conteneurisation** : `Dockerfile` PHP 8.3 Apache + `docker-compose.yml` MariaDB 11.
