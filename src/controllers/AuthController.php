<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Admin.php';

class AuthController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register()
    {
        require __DIR__ . '/../views/auth/register.php';
    }

    public function registerPost()
    {
        if (!csrf_verify()) {
            http_response_code(403);
            $error = 'Jeton CSRF invalide. Veuillez réessayer.';
            require __DIR__ . '/../views/auth/register.php';
            return;
        }
        $email    = trim($_POST['email'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $userModel = new User();

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email invalide.';
        } elseif ($userModel->findByEmail($email)) {
            $error = 'Cet email est déjà utilisé.';
        } elseif ($userModel->findByUsername($username)) {
            $error = "Nom d'utilisateur déjà pris.";
        } elseif (strlen($password) < 6) {
            $error = 'Mot de passe trop court (min. 6 caractères).';
        }

        if (isset($error)) {
            require __DIR__ . '/../views/auth/register.php';
            return;
        }

        $userModel->createUser($email, $username, $password);
        $user = $userModel->findByEmail($email);

        $this->hydrateUserSession($user);
        header('Location: index.php?page=home');
        exit;
    }

    public function login()
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function loginPost()
    {
        if (!csrf_verify()) {
            http_response_code(403);
            $error = 'Jeton CSRF invalide. Veuillez réessayer.';
            require __DIR__ . '/../views/auth/login.php';
            return;
        }
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $adminModel = new Admin();
        $admin = $adminModel->verifyLogin($email, $password);
        if ($admin) {
            session_regenerate_id(true);
            $_SESSION['admin'] = [
                'id_admin' => (int) $admin['id_admin'],
                'email'    => $admin['email'],
            ];
            header('Location: index.php?page=admin&action=dashboard');
            exit;
        }

        $userModel = new User();
        $user = $userModel->verifyLogin($email, $password);

        if (!$user) {
            $error = 'Identifiants incorrects.';
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $this->hydrateUserSession($user);
        header('Location: index.php?page=home');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }

    private function hydrateUserSession(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user']     = [
            'id_user'  => (int) $user['id_user'],
            'username' => $user['username'],
            'email'    => $user['email'],
        ];
    }
}
