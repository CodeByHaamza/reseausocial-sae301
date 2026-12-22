<div align="center">

<img src="assets/banner.svg" alt="SocialFlow — Réseau social MVC PHP 8.3 et MariaDB (SAÉ S3.01)" width="100%">

<br><br>

<a href="https://iut.univ-cotedazur.fr/" target="_blank">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="assets/logo-iut-dark.png">
    <source media="(prefers-color-scheme: light)" srcset="assets/logo-iut-light.png">
    <img src="assets/logo-iut-light.png" alt="IUT Nice Côte d'Azur" height="58">
  </picture>
</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="https://univ-cotedazur.fr/" target="_blank">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="assets/logo-uca-dark.png">
    <source media="(prefers-color-scheme: light)" srcset="assets/logo-uca-light.png">
    <img src="assets/logo-uca-light.png" alt="Université Côte d'Azur" height="44">
  </picture>
</a>

<br>

<sub><i>Projet d'année de <b>BUT 2 Informatique</b> (SAÉ S3.01 — Application Réseau Social MVC) · IUT Nice Côte d'Azur</i></sub>

<br><br>

<a href="https://github.com/CodeByHaamza/reseausocial-sae301/actions/workflows/ci.yml">
  <img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/reseausocial-sae301/ci.yml?branch=main&style=for-the-badge&label=CI%20%2B%20E2E&labelColor=0c1a35&color=38bdf8" alt="CI">
</a>
<img src="https://img.shields.io/badge/PHP-8.3%20MVC-60a5fa?style=for-the-badge&labelColor=0c1a35&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB-11.4-38bdf8?style=for-the-badge&labelColor=0c1a35&logo=mariadb&logoColor=white" alt="MariaDB">
<img src="https://img.shields.io/badge/Polling%20AJAX-Smart%20Chat-f472b6?style=for-the-badge&labelColor=0c1a35" alt="AJAX Chat">
<img src="https://img.shields.io/badge/CSRF-Protected-10b981?style=for-the-badge&labelColor=0c1a35" alt="CSRF">
<img src="https://img.shields.io/badge/Docker-Compose-0ea5e9?style=for-the-badge&labelColor=0c1a35&logo=docker&logoColor=white" alt="Docker">

</div>

---

## Expérience Produit — Fil d'Actualité & Chat Live

<div align="center">
  <img src="assets/ui-preview.svg" alt="Aperçu animé du fil SocialFlow et de la messagerie privée" width="100%">
  <br><br>
  <img src="assets/architecture.svg" alt="Architecture MVC SocialFlow" width="100%">
</div>

---

## Fonctionnalités de la Plateforme

| Domaine | Contrôleurs & Modèles | Expérience & Sécurité |
|---|---|---|
| **Fil & Interactions** | `HomeController` · `PostController` | Publications texte (`≤ 280` caractères) + images, mentions J'aime, commentaires et suppression sécurisée par auteur |
| **Messagerie Temps Réel** | `MessageController` · `messages.js` | Conversations 1-à-1 avec **polling AJAX intelligent** *(mise en pause automatique quand l'onglet est en arrière-plan)* |
| **Graphe Social & Recherche** | `FriendController` · `SearchController` | Abonnements (`follows` avec horodatage), amis mutuels et autocomplétion temps réel des profils |
| **Profils & Authentification** | `AuthController` · `ProfilController` | Inscription/connexion `bcrypt`, avatar personnalisé, bio, protection **CSRF** globale (`src/config/helpers.php`) |
| **Modération Admin** | `AdminController` · `Admin` | Tableau de bord dédié pour inspecter les comptes et bloquer/débloquer les publications signalées |

---

## Lancer SocialFlow en 30 secondes

### Via Docker Compose

```bash
cp .env.example .env
docker compose up --build
```

Application servie sur **http://localhost:8082** *(healthcheck `/health.php`)*.

### En local *(PHP 8.3 + MariaDB)*

```bash
mysql -u root -p -e "CREATE DATABASE reseausocial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p reseausocial < sql/init.sql
php -S localhost:8082
python3 tests/test_http.py http://localhost:8082   # 15 tests, dans un autre terminal
```

### Comptes de démonstration prêts à l'emploi

| Rôle | Adresse e-mail | Mot de passe |
|---|---|---|
| **Administrateur** | `admin@reseau.local` | `password` |
| **Membre** | `alice@example.com` | `password` |
| **Membre** | `bob@example.com` | `password` |
| **Membre** | `hamza@example.com` | `password` |

---

## Contexte Académique — SAÉ S3.01 (BUT 2 Informatique)

Ce réseau social a été conçu et réalisé en équipe durant notre **2ᵉ année de BUT Informatique** à l'**IUT Nice Côte d'Azur** *(Université Côte d'Azur)* :
- **Hamza Karrouchi**, **Nathan Lassaunière**, **Damien Le Dain** — Conception MVC, SQL relationnel, JavaScript & Interface
- Documentation technique et guide utilisateur : [cahier_technique.md](docs/cahier_technique.md) · [manuel_utilisateur.md](docs/manuel_utilisateur.md)
