<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController
{
    private $userModel;
    private $postModel;
    
    public function __construct()
    {
        // Démarre la session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Vérifie l'authentification
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }
        
        // Initialise les modèles
        $this->userModel = new User();
        $this->postModel = new Post();
    }
    
    /**
     * Affiche la page de profil
     */
    public function index()
    {
        // Récupère les données de l'utilisateur
        $user = $this->userModel->findById($_SESSION['user_id']);
        
        if (!$user) {
            header("Location: index.php?page=login");
            exit;
        }
        
        // Récupère les posts de l'utilisateur
        $posts = $this->postModel->getPostsByUser($_SESSION['user_id']);
        
        // Récupère les statistiques de followers/following
        $following = $this->userModel->getFollowing($_SESSION['user_id']);
        $followers = $this->userModel->getFollowers($_SESSION['user_id']);
        
        // Compte les amis mutuels si la méthode existe
        $mutual = [];
        if (method_exists($this->userModel, 'getMutualFriends')) {
            $mutual = $this->userModel->getMutualFriends($_SESSION['user_id']);
        }
        
        // Compte les posts
        $postCount = $this->postModel->countByUser($_SESSION['user_id']);
        
        // Charge la vue
        require __DIR__ . '/../views/profile.php';
    }
    
    /**
     * Affiche le profil d'un autre utilisateur
     */
    public function show($userId)
    {
        // Récupère les données de l'utilisateur demandé
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            require __DIR__ . '/../views/404.php';
            exit;
        }
        
        // Récupère les posts
        $posts = $this->postModel->getPostsByUser($userId);
        
        // Récupère les statistiques
        $following = $this->userModel->getFollowing($userId);
        $followers = $this->userModel->getFollowers($userId);
        $postCount = $this->postModel->countByUser($userId);
        
        // Vérifie si l'utilisateur actuel suit ce profil
        $isFollowing = $this->userModel->isFollowing($_SESSION['user_id'], $userId);
        
        // Charge la vue
        require __DIR__ . '/../views/profile.php';
    }
    
    /**
     * Met à jour le pseudo
     */
    public function updatePseudo()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=profile");
            exit;
        }
        if (!csrf_verify()) {
            http_response_code(403);
            $_SESSION['error'] = "Jeton CSRF invalide.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        $newPseudo = trim($_POST['username'] ?? '');
        
        // Validation
        if (empty($newPseudo)) {
            $_SESSION['error'] = "Le pseudo ne peut pas être vide.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        if (strlen($newPseudo) < 3) {
            $_SESSION['error'] = "Le pseudo doit faire au moins 3 caractères.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Vérifie si le pseudo est déjà pris
        $existingUser = $this->userModel->findByUsername($newPseudo);
        if ($existingUser && $existingUser['id_user'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Ce pseudo est déjà pris.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Met à jour
        if ($this->userModel->updateUsername($_SESSION['user_id'], $newPseudo)) {
            $_SESSION['username'] = $newPseudo;
            if (isset($_SESSION['user'])) {
                $_SESSION['user']['username'] = $newPseudo;
            }
            $_SESSION['success'] = "Pseudo mis à jour avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour du pseudo.";
        }
        
        header("Location: index.php?page=profile");
        exit;
    }
    
    /**
     * Met à jour la bio
     */
    public function updateBio()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=profile");
            exit;
        }
        if (!csrf_verify()) {
            http_response_code(403);
            $_SESSION['error'] = "Jeton CSRF invalide.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        $newBio = trim($_POST['bio'] ?? '');
        
        // Validation (max 255 caractères selon le schéma DB)
        if (strlen($newBio) > 255) {
            $_SESSION['error'] = "La bio ne peut pas dépasser 255 caractères.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Met à jour
        if ($this->userModel->updateBio($_SESSION['user_id'], $newBio)) {
            $_SESSION['success'] = "Bio mise à jour avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour de la bio.";
        }
        
        header("Location: index.php?page=profile");
        exit;
    }
    
    /**
     * Met à jour la photo de profil
     */
    public function updateAvatar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=profile");
            exit;
        }
        if (!csrf_verify()) {
            http_response_code(403);
            $_SESSION['error'] = "Jeton CSRF invalide.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Vérifie si un fichier a été uploadé
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Erreur lors de l'upload du fichier.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        $file = $_FILES['avatar'];
        
        // Validation du type de fichier
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = "Format non autorisé. Utilisez JPG, PNG, WEBP ou GIF.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Validation de la taille (max 5MB)
        $maxSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = "Le fichier est trop volumineux (max 5MB).";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Crée le dossier si nécessaire
        $uploadDir = __DIR__ . '/../../public/assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Génère un nom de fichier unique basé sur l'id_user
        $filename = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
        $uploadPath = $uploadDir . $filename;
        
        // Déplace le fichier
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            // Met à jour la base de données
            if ($this->userModel->updatePhoto($_SESSION['user_id'], $filename)) {
                $_SESSION['success'] = "Photo de profil mise à jour avec succès !";
            } else {
                $_SESSION['error'] = "Erreur lors de la mise à jour en base de données.";
                // Supprime le fichier uploadé en cas d'erreur
                unlink($uploadPath);
            }
        } else {
            $_SESSION['error'] = "Erreur lors de l'enregistrement du fichier.";
        }
        
        header("Location: index.php?page=profile");
        exit;
    }
    
    /**
     * Supprime le compte utilisateur
     */
    public function deleteAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Vérifie le mot de passe pour confirmation
        if (!isset($_POST['password'])) {
            $_SESSION['error'] = "Veuillez confirmer votre mot de passe.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        
        // Vérifie le mot de passe
        if (!password_verify($_POST['password'], $user['password'])) {
            $_SESSION['error'] = "Mot de passe incorrect.";
            header("Location: index.php?page=profile");
            exit;
        }
        
        // Supprime le compte
        if ($this->userModel->delete($_SESSION['user_id'])) {
            // Détruit la session
            session_destroy();
            header("Location: index.php?page=login&message=account_deleted");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression du compte.";
            header("Location: index.php?page=profile");
            exit;
        }
    }
}