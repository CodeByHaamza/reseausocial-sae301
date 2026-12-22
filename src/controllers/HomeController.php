<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Post.php';

class HomeController extends Controller
{
    private const FEED_SIZE = 20;

    public function index(): void
    {
        $userId = current_user_id();
        $posts = new Post();
        // Sans abonnement, le fil serait vide : on montre alors les derniers posts.
        $this->render('home', [
            'recentPosts' => $userId === null ? [] : ($posts->getFeed($userId, self::FEED_SIZE) ?: $posts->getAllPosts(self::FEED_SIZE)),
        ]);
    }
}
