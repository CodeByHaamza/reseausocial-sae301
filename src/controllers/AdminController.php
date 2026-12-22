<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';

class AdminController extends Controller
{
    private int $adminId;
    private Post $posts;

    public function __construct()
    {
        $this->adminId = (int) ($_SESSION['admin']['id_admin'] ?? 0);
        if ($this->adminId === 0) {
            $this->redirect('page=login');
        }
        $this->posts = new Post();
    }

    public function dashboard(): void
    {
        $this->render('admin', [
            'posts'        => $this->posts->getAllPosts(50),
            'blockedPosts' => $this->posts->getBlockedPosts(),
            'users'        => (new User())->getAllUsers(),
        ]);
    }

    public function blockPost(): void
    {
        $this->requirePost();
        $post = $this->posts->findById($this->id()) ?: $this->notFound();
        $this->posts->blockPost((int) $post['id_tweet'], $this->adminId, $this->text('reason') ?: 'Contenu modéré par administration');
        $this->redirect('page=admin');
    }

    public function unblockPost(): void
    {
        $this->requirePost();
        $this->posts->unblockPost($this->id());
        $this->redirect('page=admin');
    }
}
