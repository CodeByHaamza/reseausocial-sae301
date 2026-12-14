<div align="center">

<img src="assets/banner.svg" alt="SocialFlow — Réseau social MVC PHP 8.3 et MariaDB (SAÉ S3.01)" width="100%">

<br><br>

<a href="https://github.com/CodeByHaamza/reseausocial-sae301/actions/workflows/ci.yml">
  <img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/reseausocial-sae301/ci.yml?branch=main&style=for-the-badge&label=CI&labelColor=0f172a&color=22c55e" alt="CI">
</a>
<img src="https://img.shields.io/badge/PHP-8.3%20MVC-777BB4?style=for-the-badge&labelColor=0f172a&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB-11.4-4479A1?style=for-the-badge&labelColor=0f172a&logo=mariadb&logoColor=white" alt="MariaDB">
<img src="https://img.shields.io/badge/Docker-Compose-0ea5e9?style=for-the-badge&labelColor=0f172a&logo=docker&logoColor=white" alt="Docker">
<img src="https://img.shields.io/badge/Licence-MIT-a78bfa?style=for-the-badge&labelColor=0f172a" alt="MIT">

### Réseau social **SocialFlow** réalisé dans le cadre de la **SAÉ S3.01** (BUT 2 Informatique — Université Côte d'Azur), remis au propre avec correction des routes/sessions, panneau admin complet, Docker et CI/CD.

</div>

---

## Architecture & Fonctionnalités

<div align="center">
  <img src="assets/architecture.svg" alt="Architecture MVC SocialFlow" width="100%">
</div>

- **Authentification & Profils** : inscription/connexion sécurisées (`bcrypt`), modification du pseudo, de la biographie et upload d'avatar.
- **Fil d'actualité & Publications** : posts texte (280 caractères max.) et image, likes, commentaires et suppression.
- **Abonnements & Recherche AJAX** : autocomplétion temps réel des membres, suivi/désabonnement (`follows`), onglet amis mutuels / abonnés.
- **Messagerie privée en direct** : fil de conversations et rafraîchissement AJAX automatique.
- **Administration & Modération** : espace administrateur pour bloquer/débloquer des publications et inspecter les comptes inscrits.

---

## Démarrage rapide

### Avec Docker Compose (recommandé)

```bash
cp .env.example .env
docker compose up --build
```

Accédez à l'application sur **http://localhost:8082** (base `sql/init.sql` chargée automatiquement).

### En local (PHP + MariaDB / MySQL)

```bash
mysql -u root -p -e "CREATE DATABASE reseausocial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p reseausocial < sql/init.sql
php tests/smoke.php
php -S localhost:8082
```

---

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@reseau.local` | `password` |
| Membre | `alice@example.com` | `password` |
| Membre | `bob@example.com` | `password` |
| Membre | `hamza@example.com` | `password` |

---

## Structure du dépôt

```text
reseausocial-sae301/
├── .github/workflows/ci.yml   # Lint PHP, import MariaDB, smoke tests & build Docker
├── assets/                    # Bannières et schémas SVG animés
├── docs/                      # Cahier technique & manuel utilisateur
├── public/assets/             # CSS, JS (recherche & messagerie), images & uploads
├── sql/init.sql               # Schéma MariaDB/MySQL complet + données démo
├── src/
│   ├── config/                # Connexion PDO par variables d'env & helpers de vues
│   ├── controllers/           # Contrôleurs MVC (Auth, Home, Post, Profile, Friend, Message, Admin)
│   ├── models/                # Modèles PDO
│   └── views/                 # Vues PHP échappées XSS
├── tests/smoke.php            # Tests d'intégration auth + feed + admin
├── Dockerfile
├── docker-compose.yml
└── .env.example
```

---

## Équipe & Contexte

- **Hamza Karrouchi**, **Nathan Lassaunière**, **Damien Le Dain** — BUT 2 Informatique, IUT Nice Côte d'Azur (SAÉ S3.01)
