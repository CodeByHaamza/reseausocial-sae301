<?php

declare(strict_types=1);

/** Une réponse d'erreur : son code HTTP et ce qu'on dit au visiteur. */
final class HttpError extends RuntimeException
{
    public function __construct(int $code, string $message)
    {
        parent::__construct($message, $code);
    }
}

/** Ce que partagent tous les contrôleurs : connexion, jeton CSRF, redirections. */
abstract class Controller
{
    /** Le membre connecté ; un visiteur est envoyé vers la connexion. */
    protected function userId(): int
    {
        return current_user_id() ?? $this->redirect('page=login');
    }

    /** À appeler en tête de toute action qui modifie quelque chose. */
    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new HttpError(405, 'Cette action passe par un bouton du site.');
        }
        if (!csrf_verify()) {
            throw new HttpError(403, 'Jeton de sécurité invalide ou expiré. Revenez en arrière et réessayez.');
        }
    }

    /** Un identifiant de la requête, ou une page 404. */
    protected function id(string $name = 'id', ?array $source = null): int
    {
        $id = filter_var(($source ?? $_GET)[$name] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false || $id === null ? $this->notFound() : $id;
    }

    protected function text(string $name): string
    {
        $value = $_POST[$name] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    protected function notFound(): never
    {
        throw new HttpError(404, 'Page introuvable.');
    }

    protected function redirect(string $query): never
    {
        header("Location: index.php?$query");
        exit;
    }

    /** Redirige avec un message à afficher une fois : « success » ou « error ». */
    protected function flash(string $kind, string $message, string $query): never
    {
        $_SESSION[$kind] = $message;
        $this->redirect($query);
    }

    protected function json(mixed $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . "/../views/$view.php";
    }
}
