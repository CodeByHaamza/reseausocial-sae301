<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class UserController extends Controller
{
    /** La recherche de l'en-tête, appelée par main.js : ?page=searchUsers&q=... */
    public function searchUsers(): void
    {
        $userId = $this->userId();
        $query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $found = mb_strlen($query) < 2 ? [] : (new User())->searchUsers($query, $userId);
        $this->json(array_map(fn (array $user): array => [
            'id_user'  => (int) $user['id_user'],
            'username' => $user['username'],
            'avatar'   => avatar_url($user['photo'], $user['username']),
        ], $found));
    }
}
