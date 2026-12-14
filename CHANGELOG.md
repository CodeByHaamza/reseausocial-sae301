# Changelog

## [1.1.0] - 2026-12-14
### Ajouté
- Protection CSRF (`csrf_token`, `csrf_field`, `csrf_verify`) sur connexion, inscription, posts, commentaires, profil et modération admin.
- Endpoint `/health.php` + healthcheck Docker Compose sur le service `app`.
- Polling AJAX adaptatif dans `public/assets/js/messages.js` (pause automatique si l'onglet est caché).
- Smoke test HTTP authentifié de bout en bout (login CSRF → profil → messagerie) dans la CI GitHub Actions.
- Cartouche académique **IUT Nice Côte d'Azur · Université Côte d'Azur** (BUT 2) et aperçu UI animé (`assets/ui-preview.svg`).

## [1.0.0] - 2026-12-14
### Remise au propre depuis l'archive SAÉ S3.01 (BUT 2)
- Correction des clés de session (`$_SESSION['user']` / `$_SESSION['user_id']`), routes profil, formulaire de post, `findById()` messagerie et colonne `date_follow`.
- Implémentation complète du panneau d'administration (`Admin.php`, `AdminController.php`, `admin.php`) et rédaction des documentations `docs/`.
- Configuration BDD par variables d'environnement, migration transparente vers `bcrypt`, Docker Compose et CI.
