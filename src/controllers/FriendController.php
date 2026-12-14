<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/FriendRequest.php';

class FriendController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function addFriend(): void
    {
        $currentUserId = current_user_id();
        if ($currentUserId === null) {
            http_response_code(401);
            echo 'Vous devez être connecté.';
            return;
        }

        if (empty($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            http_response_code(400);
            echo 'Utilisateur invalide.';
            return;
        }

        $targetId = (int) $_GET['id'];
        if ($currentUserId === $targetId) {
            echo 'Vous ne pouvez pas vous ajouter vous-même.';
            return;
        }

        $userModel = new User();
        if ($userModel->follow($currentUserId, $targetId)) {
            echo 'Utilisateur suivi avec succès !';
        } else {
            echo 'Vous suivez déjà cet utilisateur.';
        }
    }

    public function follow($userId): void
    {
        $currentUserId = current_user_id();
        if ($currentUserId === null) {
            header('Location: index.php?page=login');
            exit;
        }

        $targetId = (int) $userId;
        if ($targetId > 0 && $targetId !== $currentUserId) {
            (new User())->follow($currentUserId, $targetId);
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? "index.php?page=profile&action=show&id=$targetId"));
        exit;
    }

    public function unfollow($userId): void
    {
        $currentUserId = current_user_id();
        if ($currentUserId === null) {
            header('Location: index.php?page=login');
            exit;
        }

        $targetId = (int) $userId;
        if ($targetId > 0) {
            (new User())->unfollow($currentUserId, $targetId);
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? "index.php?page=profile&action=show&id=$targetId"));
        exit;
    }

    public function showFollowers(): void
    {
        header('Location: index.php?page=profile');
        exit;
    }

    public function showFollowing(): void
    {
        header('Location: index.php?page=profile');
        exit;
    }
}
