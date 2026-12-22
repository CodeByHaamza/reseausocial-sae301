<div align="center">

<img src="assets/banner.svg" alt="SocialFlow : publier, suivre, discuter" width="100%">

<br>

<a href="https://iut.univ-cotedazur.fr/"><picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/logo-iut-dark.png">
  <img src="assets/logo-iut-light.png" alt="IUT Nice Côte d'Azur" height="56">
</picture></a>
&nbsp;&nbsp;&nbsp;&nbsp;
<a href="https://univ-cotedazur.fr/"><picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/logo-uca-dark.png">
  <img src="assets/logo-uca-light.png" alt="Université Côte d'Azur" height="42">
</picture></a>

<sub>SAÉ S3.01, <b>BUT 2 Informatique</b>, IUT Nice Côte d'Azur</sub>

<a href="https://github.com/CodeByHaamza/reseausocial-sae301/actions/workflows/ci.yml"><img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/reseausocial-sae301/ci.yml?branch=main&style=for-the-badge&label=CI&labelColor=15202b&color=4cc26b" alt="État de la CI"></a>
<img src="https://img.shields.io/badge/PHP_8.3-sans_framework-1da1f2?style=for-the-badge&labelColor=15202b&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB_11.4-données-4f7cff?style=for-the-badge&labelColor=15202b&logo=mariadb&logoColor=white" alt="MariaDB 11.4">
<img src="https://img.shields.io/badge/JavaScript-sans_bibliothèque-f0476b?style=for-the-badge&labelColor=15202b&logo=javascript&logoColor=white" alt="JavaScript">
<img src="https://img.shields.io/badge/Docker-une_commande-0d8cd5?style=for-the-badge&labelColor=15202b&logo=docker&logoColor=white" alt="Docker">

**[Essayer](#essayer)** · **[Le site](#le-site)** · **[Sous le capot](#sous-le-capot)** · **[Tests](#tests)** · **[L'équipe](#léquipe)**

</div>

Un réseau social complet écrit en PHP, sans framework : des publications avec image, des likes, des commentaires, des
abonnements, une messagerie qui se met à jour seule et un tableau de bord pour modérer.

<div align="center">
<img src="assets/captures/conversation.webp" alt="Deux navigateurs côte à côte : Alice et Bob s'écrivent, chaque message apparaît chez l'autre" width="820">
<br>
<sub>Deux navigateurs, deux comptes, une conversation.</sub>
</div>

## Essayer

Il faut [Docker](https://docs.docker.com/get-docker/).

```bash
git clone https://github.com/CodeByHaamza/reseausocial-sae301.git && cd reseausocial-sae301
cp .env.example .env
docker compose up --build      # puis http://localhost:8082
```

| Compte | Rôle | Mot de passe |
|---|---|---|
| `alice@example.com`, `bob@example.com` | membres | `password` |
| `admin@reseau.local` | administration | `password` |

Pour voir la messagerie en direct, connectez Alice dans une fenêtre et Bob dans une fenêtre privée.

<details>
<summary>Sans Docker, avec PHP 8.3 et MariaDB</summary>

```bash
mysql -u root -p -e "CREATE DATABASE reseausocial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p reseausocial < sql/init.sql
DB_HOST=127.0.0.1 DB_USER=root DB_PASS=... php -S localhost:8082
```

</details>

## Le site

<table>
<tr>
<td width="50%"><img src="assets/captures/fil.webp" alt="Le fil des publications"></td>
<td width="50%"><img src="assets/captures/post.webp" alt="Une publication et ses commentaires"></td>
</tr>
<tr>
<td><b>Le fil.</b> 280 caractères et une image. Sans photo de profil, chacun reçoit son initiale et sa couleur.</td>
<td><b>Les réactions.</b> Un like par personne, des commentaires, et la suppression réservée à l'auteur.</td>
</tr>
<tr>
<td width="50%"><img src="assets/captures/profil.webp" alt="La page de profil"></td>
<td width="50%"><img src="assets/captures/admin.webp" alt="Le tableau de bord d'administration"></td>
</tr>
<tr>
<td><b>Le profil.</b> Bio, photo, publications, abonnés, abonnements et amis (ceux qui se suivent l'un l'autre).</td>
<td><b>La modération.</b> Une publication bloquée disparaît partout, même de son lien direct.</td>
</tr>
</table>

Le [manuel](docs/manuel_utilisateur.md) décrit chaque écran.

## Sous le capot

```mermaid
flowchart LR
    N["Navigateur"] --> I["index.php<br/>routes.php"] --> C["Contrôleurs<br/>droits, saisies"] --> M["Modèles<br/>requêtes préparées"] --> B[("MariaDB")]
    C --> V["Vues<br/>texte échappé"] --> N
```

- **Une table de routes.** Chaque adresse dit quel contrôleur répond ; tout le reste est une page 404.
- **Rien ne change par un simple lien.** Chaque modification est un `POST` avec un jeton CSRF.
- **Les images sont vérifiées par leur contenu**, pas par leur nom, et renommées au hasard.
- **La messagerie se repose.** Elle interroge le serveur toutes les 2,5 s, et s'arrête quand l'onglet est caché.

Le détail est dans le [cahier technique](docs/cahier_technique.md), et l'historique dans les [changements](CHANGELOG.md).

## Tests

```bash
python3 tests/test_http.py http://localhost:8082
```

16 parcours jouent le site comme un visiteur, contre une vraie base : inscription, droits, CSRF, images piégées, messages,
suppression de compte. La CI les relance à chaque push, puis installe le site avec Docker.

## L'équipe

**Hamza Karrouchi** ([@CodeByHaamza](https://github.com/CodeByHaamza)), **Nathan Lassaunière** et **Damien Le Dain**.

<sub>Code sous [licence MIT](LICENSE). Les logos appartiennent à leurs établissements.</sub>
