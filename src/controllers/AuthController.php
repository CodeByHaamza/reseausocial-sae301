<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Admin.php';

class AuthController extends Controller
{
    private const PASSWORD_MIN = 6;

    public function login(): void
    {
        $this->render('auth/login');
    }

    public function register(): void
    {
        $this->render('auth/register');
    }

    public function registerPost(): void
    {
        $this->requirePost();
        $users = new User();
        $email = $this->text('email');
        $username = $this->text('username');
        $password = $this->text('password');

        $error = match (true) {
            !filter_var($email, FILTER_VALIDATE_EMAIL) => 'Email invalide.',
            (bool) $users->findByEmail($email)         => 'Cet email est déjà utilisé.',
            strlen($password) < self::PASSWORD_MIN     => 'Mot de passe trop court (min. ' . self::PASSWORD_MIN . ' caractères).',
            default                                    => $users->usernameError($username),
        };
        if ($error !== null) {
            $this->render('auth/register', ['error' => $error]);
            return;
        }
        $users->createUser($email, $username, $password);
        $this->openSession($users->findByEmail($email));
    }

    public function loginPost(): void
    {
        $this->requirePost();
        $email = $this->text('email');
        $password = $this->text('password');

        $admin = (new Admin())->verifyLogin($email, $password);
        if ($admin) {
            session_regenerate_id(true);
            $_SESSION = ['admin' => ['id_admin' => (int) $admin['id_admin'], 'email' => $admin['email']]];
            $this->redirect('page=admin');
        }
        $user = (new User())->verifyLogin($email, $password);
        if (!$user) {
            $this->render('auth/login', ['error' => 'Identifiants incorrects.']);
            return;
        }
        $this->openSession($user);
    }

    public function logout(): void
    {
        $this->requirePost();
        $_SESSION = [];
        session_destroy();
        $this->redirect('page=login');
    }

    private function openSession(array $user): never
    {
        session_regenerate_id(true);
        $_SESSION = ['user' => ['id_user' => (int) $user['id_user'], 'username' => $user['username']]];
        $this->redirect('page=home');
    }
}
