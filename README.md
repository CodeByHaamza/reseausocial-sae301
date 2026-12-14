<div align="center">

<img src="assets/banner.svg" alt="SocialFlow — Réseau social MVC PHP 8.3 et MariaDB (SAÉ S3.01)" width="100%">

<br><br>

<a href="https://univ-cotedazur.fr" target="_blank">
  <img src="assets/logo-UCA.webp" alt="Université Côte d'Azur" height="48">
</a>
&nbsp;&nbsp;&nbsp;&nbsp;
<a href="https://iut.univ-cotedazur.fr" target="_blank">
  <img src="assets/IUT.webp" alt="IUT Nice Côte d'Azur" height="48">
</a>

<br>

<sub><i>Projet d'année de <b>BUT 2 Informatique</b> (SAÉ S3.01) — IUT Nice Côte d'Azur · Université Côte d'Azur</i></sub>

<br><br>

<a href="https://github.com/CodeByHaamza/reseausocial-sae301/actions/workflows/ci.yml">
  <img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/reseausocial-sae301/ci.yml?branch=main&style=for-the-badge&label=CI%20%2B%20E2E&labelColor=0f172a&color=22c55e" alt="CI">
</a>
<img src="https://img.shields.io/badge/PHP-8.3%20MVC-777BB4?style=for-the-badge&labelColor=0f172a&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB-11.4-4479A1?style=for-the-badge&labelColor=0f172a&logo=mariadb&logoColor=white" alt="MariaDB">
<img src="https://img.shields.io/badge/CSRF-Protected-10b981?style=for-the-badge&labelColor=0f172a" alt="CSRF">
<img src="https://img.shields.io/badge/Docker-Compose-0ea5e9?style=for-the-badge&labelColor=0f172a&logo=docker&logoColor=white" alt="Docker">
<img src="https://img.shields.io/badge/Licence-MIT-a78bfa?style=for-the-badge&labelColor=0f172a" alt="MIT">

<br><br>

<table>
  <tr>
    <td align="center"><b>8</b><br><sub>contrôleurs MVC</sub></td>
    <td align="center"><b>7</b><br><sub>modèles PDO</sub></td>
    <td align="center"><b>8</b><br><sub>tables relationnelles</sub></td>
    <td align="center"><b>AJAX</b><br><sub>chat + recherche</sub></td>
    <td align="center"><b>CSRF + Bcrypt</b><br><sub>sécurité active</sub></td>
  </tr>
</table>

</div>

---

## Aperçus animés & Architecture

<div align="center">
  <img src="assets/ui-preview.svg" alt="Aperçu animé du fil d'actualité et de la messagerie SocialFlow" width="100%">
  <br><br>
  <img src="assets/architecture.svg" alt="Architecture MVC SocialFlow" width="100%">
</div>

---

## Fonctionnalités

- **Authentification & Profils** : inscription/connexion sécurisées (`bcrypt`), protection **CSRF**, modification du pseudo, de la biographie et upload d'avatar.
- **Fil d'actualité & Publications** : posts texte (280 caractères max.) et image, likes, commentaires et suppression.
- **Abonnements & Recherche AJAX** : autocomplétion temps réel des membres, suivi/désabonnement (`follows`), onglet amis mutuels / abonnés.
- **Messagerie privée en direct** : fil de conversations avec polling AJAX intelligent (mise en pause automatique quand l'onglet est inactif).
- **Administration & Modération** : espace administrateur pour bloquer/débloquer des publications et inspecter les comptes inscrits.

---

## Démarrage rapide

### Avec Docker Compose (recommandé)

```bash
cp .env.example .env
docker compose up --build
```

Accédez à **http://localhost:8082** (healthcheck sur `/health.php`).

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

## Contexte académique & Équipe

Ce projet a été réalisé durant ma **2ᵉ année de BUT Informatique** (SAÉ S3.01) à l'**IUT Nice Côte d'Azur** :
- **Hamza Karrouchi**, **Nathan Lassaunière**, **Damien Le Dain** — BUT 2 Informatique, Université Côte d'Azur
- Documentation complémentaire : [cahier_technique.md](docs/cahier_technique.md) · [manuel_utilisateur.md](docs/manuel_utilisateur.md)
