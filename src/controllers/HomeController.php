<?php
require_once __DIR__ . '/../models/Post.php';

class HomeController
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $recentPosts = [];
        $userId = current_user_id();
        if ($userId !== null) {
            $postModel = new Post();
            $recentPosts = $postModel->getFeed($userId, 20);
            if (empty($recentPosts)) {
                $recentPosts = $postModel->getAllPosts(20, 0);
            }
        }

        require __DIR__ . '/../views/home.php';
    }
}
