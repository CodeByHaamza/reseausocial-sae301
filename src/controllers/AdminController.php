<?php
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';

class AdminController
{
    private Admin $adminModel;
    private Post $postModel;
    private User $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->adminModel = new Admin();
        $this->postModel  = new Post();
        $this->userModel  = new User();
    }

    private function requireAdmin(): void
    {
        if (empty($_SESSION['admin']['id_admin'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    public function dashboard(): void
    {
        $this->requireAdmin();
        $posts        = $this->postModel->getAllPosts(50, 0);
        $blockedPosts = $this->postModel->getBlockedPosts();
        $users        = $this->userModel->getAllUsers();
        require __DIR__ . '/../views/admin.php';
    }

    public function blockPost($postId): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
            http_response_code(403);
            die('Jeton CSRF invalide.');
        }
        $id = (int) $postId;
        if ($id > 0 && !$this->postModel->isBlocked($id)) {
            $reason = trim($_POST['reason'] ?? 'Contenu modéré par administration');
            $this->postModel->blockPost($id, (int) $_SESSION['admin']['id_admin'], $reason);
        }
        header('Location: index.php?page=admin&action=dashboard');
        exit;
    }

    public function unblockPost($postId): void
    {
        $this->requireAdmin();
        $id = (int) $postId;
        if ($id > 0) {
            $this->adminModel->unblockPost($id);
        }
        header('Location: index.php?page=admin&action=dashboard');
        exit;
    }

    public function listUsers(): void
    {
        $this->dashboard();
    }
}
