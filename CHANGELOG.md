# Changelog

## [1.2.1] - 2026-12-22
### Corrigé
- Les heures affichées avaient une ou deux heures de retard : la base est maintenant à l'heure de Paris.
- Un mot très long élargissait la page d'administration au-delà de l'écran.
- « 1 commentaires ».

### Modifié
- Sans photo de profil, chacun reçoit son initiale et sa couleur au lieu d'une silhouette grise.
- Le fil est une grille lisible d'un coup d'œil, et non plus un carrousel à faire défiler.
- README illustré par le vrai site.

## [1.2.0] - 2026-12-22
### Sécurité
- Supprimer, aimer, suivre, débloquer, envoyer un message, se déconnecter et supprimer son compte passent par un POST avec un jeton CSRF. C'était jusqu'ici possible par un simple lien ; bloquer une publication en GET contournait aussi la vérification.
- Les adresses e-mail des membres ne sortent plus dans la recherche ni dans les listes d'amis.
- Une publication bloquée disparaît aussi de son lien direct et du profil de son auteur.
- L'extension d'une image envoyée vient de son contenu, et son nom ne se devine plus. Cookies de session `HttpOnly` et `SameSite=Lax`.

### Corrigé
- Le profil d'un autre membre n'affiche plus « Mes publications » ni ses réglages, et permet enfin de le suivre ou de lui écrire.
- Les limites de longueur comptent des caractères, et non des octets : un texte accentué n'est plus refusé trop tôt.
- Un compte qui a écrit des messages peut être supprimé, depuis les paramètres du profil.
- Un identifiant absurde donne une page 404 et non une erreur du serveur.
- Les photos s'affichent dans la recherche et les listes d'amis.

### Modifié
- Routes en tableau, base commune aux contrôleurs et aux modèles, code et table inutilisés retirés.
- 15 tests jouent le site par HTTP contre une vraie base.

Base déjà installée : `ALTER TABLE messages DROP FOREIGN KEY messages_ibfk_1, DROP FOREIGN KEY messages_ibfk_2;` puis
`ALTER TABLE messages ADD FOREIGN KEY (sender_id) REFERENCES users (id_user) ON DELETE CASCADE, ADD FOREIGN KEY (receiver_id) REFERENCES users (id_user) ON DELETE CASCADE;`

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
