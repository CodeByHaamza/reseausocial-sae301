<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class FriendController extends Controller
{
    public function follow(): void
    {
        $this->change('follow');
    }

    public function unfollow(): void
    {
        $this->change('unfollow');
    }

    private function change(string $method): never
    {
        $userId = $this->userId();
        $this->requirePost();
        $targetId = $this->id();
        $users = new User();
        if ($targetId === $userId || !$users->findById($targetId)) {
            $this->notFound();
        }
        $users->$method($userId, $targetId);
        $this->redirect("page=profile&action=show&id=$targetId");
    }
}
