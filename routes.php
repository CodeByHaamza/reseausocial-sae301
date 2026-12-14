<?php

// Récupère la page demandée
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Démarre la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Routage des pages
try {
    switch ($page) {
        
        // === AUTHENTIFICATION ===
        case 'login':
            require_once __DIR__ . '/src/controllers/AuthController.php';
            $controller = new AuthController();
            if ($action === 'submit') {
                // Traitement du formulaire de connexion
                $controller->loginPost();
            } else {
                // Affichage du formulaire
                $controller->login();
            }
            break;
            
        case 'register':
            require_once __DIR__ . '/src/controllers/AuthController.php';
            $controller = new AuthController();
            if ($action === 'submit') {
                // Traitement du formulaire d'inscription
                $controller->registerPost();
            } else {
                // Affichage du formulaire
                $controller->register();
            }
            break;
            
        case 'logout':
            require_once __DIR__ . '/src/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->logout();
            break;
        
        // === PAGE D'ACCUEIL / FEED ===
        case 'home':
            require_once __DIR__ . '/src/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
            break;
        
        // === PROFIL ===
        case 'profile':
            require_once __DIR__ . '/src/controllers/ProfileController.php';
            $controller = new ProfileController();
            
            switch ($action) {
                case 'show':
                    $userId = $_GET['id'] ?? null;
                    if ($userId) {
                        $controller->show($userId);
                    } else {
                        $controller->index();
                    }
                    break;
                    
                case 'updatePseudo':
    require_once __DIR__ . '/src/controllers/ProfileController.php';
    (new ProfileController())->updatePseudo();
    break;

case 'updateBio':
    require_once __DIR__ . '/src/controllers/ProfileController.php';
    (new ProfileController())->updateBio();
    break;

case 'updateAvatar':
    require_once __DIR__ . '/src/controllers/ProfileController.php';
    (new ProfileController())->updateAvatar();
    break;
                    
                case 'delete-account':
                    $controller->deleteAccount();
                    break;
                    
                default:
                    $controller->index();
                    break;
            }
            break;
        
        // === POSTS / TWEETS ===
        case 'post':
            require_once __DIR__ . '/src/controllers/PostController.php';
            $controller = new PostController();
            
            switch ($action) {
                case 'create':
                    $controller->create();
                    break;
                    
                case 'delete':
                    $postId = $_GET['id'] ?? null;
                    $controller->delete($postId);
                    break;
                    
                case 'like':
                    $postId = $_GET['id'] ?? null;
                    $controller->like($postId);
                    break;
                    
                case 'unlike':
                    $postId = $_GET['id'] ?? null;
                    $controller->unlike($postId);
                    break;
                    
                case 'comment':
                    $postId = $_GET['id'] ?? null;
                    $controller->addComment($postId);
                    break;
                    
                case 'show':
                    $postId = $_GET['id'] ?? null;
                    $controller->show($postId);
                    break;
                    
                default:
                    header("Location: index.php?page=home");
                    exit;
            }
            break;
        
        // === AMIS / FOLLOWS ===
        case 'friend':
            require_once __DIR__ . '/src/controllers/FriendController.php';
            $controller = new FriendController();
            
            switch ($action) {
                case 'follow':
                    $userId = $_GET['id'] ?? null;
                    $controller->follow($userId);
                    break;
                    
                case 'unfollow':
                    $userId = $_GET['id'] ?? null;
                    $controller->unfollow($userId);
                    break;
                    
                case 'followers':
                    $controller->showFollowers();
                    break;
                    
                case 'following':
                    $controller->showFollowing();
                    break;
                    
                default:
                    header("Location: index.php?page=home");
                    exit;
            }
            break;
        
        // === ADMIN ===
        case 'admin':
            require_once __DIR__ . '/src/controllers/AdminController.php';
            $controller = new AdminController();
            
            switch ($action) {
                case 'dashboard':
                    $controller->dashboard();
                    break;
                    
                case 'login':
                    require_once __DIR__ . '/src/controllers/AuthController.php';
                    $controller = new AuthController();
                    $controller->login();
                    break;
                    
                case 'block-post':
                    $postId = $_GET['id'] ?? null;
                    $controller->blockPost($postId);
                    break;
                    
                case 'unblock-post':
                    $postId = $_GET['id'] ?? null;
                    $controller->unblockPost($postId);
                    break;
                    
                case 'users':
                    $controller->listUsers();
                    break;
                    
                default:
                    $controller->dashboard();
                    break;
            }
            break;
        
        // === RECHERCHE ===
        case 'searchUsers':
    require_once __DIR__ . '/src/controllers/UserController.php';
    (new UserController())->searchUsers();
    break;

case 'addFriend':
    require_once __DIR__ . '/src/controllers/FriendController.php';
    (new FriendController())->addFriend();
    break;

        // --- MESSAGERIE ---
        case 'messages':
            require_once __DIR__ . '/src/controllers/MessageController.php'; // <--- Cette ligne manquait
            (new MessageController())->index();
            break;

        case 'sendMessage':
            require_once __DIR__ . '/src/controllers/MessageController.php'; // <--- Ici aussi
            (new MessageController())->send();
            break;

        case 'fetchMessages':
            require_once __DIR__ . '/src/controllers/MessageController.php'; // <--- Et ici
            (new MessageController())->fetch();
            break;
        
        // === PAGE 404 ===
        default:
            http_response_code(404);
            require_once __DIR__ . '/src/views/404.php';
            break;
    }
    
} catch (Exception $e) {
    // En production, logger l'erreur et afficher une page d'erreur générique
    if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
        echo "<h1>Erreur</h1>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        http_response_code(500);
        echo "<h1>Erreur serveur</h1>";
        echo "<p>Une erreur est survenue. Veuillez réessayer plus tard.</p>";
    }
}