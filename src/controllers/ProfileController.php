<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController extends Controller
{
    private const BIO_MAX = 255;

    private int $userId;
    private User $users;

    public function __construct()
    {
        $this->userId = $this->userId();
        $this->users = new User();
    }

    public function index(): void
    {
        $this->showProfile($this->userId);
    }

    public function show(): void
    {
        $this->showProfile($this->id());
    }

    public function updatePseudo(): void
    {
        $this->requirePost();
        $username = $this->text('username');
        $this->refuse($this->users->usernameError($username, $this->userId));
        $this->users->updateUsername($this->userId, $username);
        $_SESSION['user']['username'] = $username;
        $this->flash('success', 'Pseudo mis à jour avec succès !', 'page=profile');
    }

    public function updateBio(): void
    {
        $this->requirePost();
        $bio = $this->text('bio');
        $this->refuse(mb_strlen($bio) > self::BIO_MAX ? 'La bio ne peut pas dépasser ' . self::BIO_MAX . ' caractères.' : null);
        $this->users->updateBio($this->userId, $bio);
        $this->flash('success', 'Bio mise à jour avec succès !', 'page=profile');
    }

    public function updateAvatar(): void
    {
        $this->requirePost();
        $previous = $this->users->findById($this->userId)['photo'] ?? null;
        try {
            $this->users->updatePhoto($this->userId, store_image($_FILES['avatar'] ?? [], 'user'));
        } catch (InvalidArgumentException $error) {
            $this->refuse($error->getMessage());
        }
        if (upload_url($previous) !== null) {
            unlink(UPLOAD_DIR . basename($previous));
        }
        $this->flash('success', 'Photo de profil mise à jour avec succès !', 'page=profile');
    }

    public function deleteAccount(): void
    {
        $this->requirePost();
        $user = $this->users->findById($this->userId);
        $this->refuse($user && password_verify($this->text('password'), $user['password']) ? null : 'Mot de passe incorrect.');
        $this->users->delete($this->userId);
        $_SESSION = [];
        session_destroy();
        $this->redirect('page=login');
    }

    private function showProfile(int $id): void
    {
        $user = $this->users->findById($id) ?: $this->notFound();
        $this->render('profile', [
            'user'        => $user,
            'isOwner'     => $id === $this->userId,
            'isFollowing' => $this->users->isFollowing($this->userId, $id),
            'posts'       => (new Post())->getPostsByUser($id),
            'circles'     => [
                'Amis mutuels'  => $this->users->getMutualFriends($id),
                'Abonnements'   => $this->users->getFollowing($id),
                'Abonnés'       => $this->users->getFollowers($id),
            ],
        ]);
    }

    private function refuse(?string $error): void
    {
        if ($error !== null) {
            $this->flash('error', $error, 'page=profile');
        }
    }
}
