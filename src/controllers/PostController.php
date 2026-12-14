<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Like.php';
require_once __DIR__ . '/../models/Comment.php';

class PostController
{
    private $postModel;
    
    public function __construct()
    {
        // Démarre la session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Vérifie l'authentification
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }
        
        $this->postModel = new Post();
    }
    
    /**
     * Crée un nouveau post
     */
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=home");
            exit;
        }
        if (!csrf_verify()) {
            http_response_code(403);
            $_SESSION['error'] = "Jeton CSRF invalide.";
            header("Location: index.php?page=home");
            exit;
        }
        
        $content = trim($_POST['content'] ?? '');
        $imageUrl = null;
        
        // Validation
        if (empty($content)) {
            $_SESSION['error'] = "Le contenu ne peut pas être vide.";
            header("Location: index.php?page=home");
            exit;
        }
        
        if (strlen($content) > 280) {
            $_SESSION['error'] = "Le message est trop long (max 280 caractères).";
            header("Location: index.php?page=home");
            exit;
        }
        
        // Gestion de l'upload d'image (optionnel)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageUrl = $this->uploadImage($_FILES['image']);
        }
        
        // Création du post
        $postId = $this->postModel->create($_SESSION['user_id'], $content, $imageUrl);
        
        if ($postId) {
            $_SESSION['success'] = "Post publié avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la publication.";
        }
        
        header("Location: index.php?page=home");
        exit;
    }
    
    /**
     * Affiche un post spécifique
     */
    public function show($postId)
    {
        if (!$postId) {
            header("Location: index.php?page=home");
            exit;
        }
        
        $post = $this->postModel->findById($postId);
        
        if (!$post) {
            require __DIR__ . '/../views/404.php';
            exit;
        }
        
        // Récupère les commentaires
        $comments = $this->postModel->getComments($postId);
        
        // Vérifie si l'utilisateur a liké
        $hasLiked = $this->postModel->hasLiked($postId, $_SESSION['user_id']);
        
        // Charge la vue
        require __DIR__ . '/../views/post-detail.php';
    }
    
    /**
     * Supprime un post
     */
    public function delete($postId)
    {
        if (!$postId) {
            header("Location: index.php?page=home");
            exit;
        }
        
        // Vérifie que le post appartient à l'utilisateur
        $post = $this->postModel->findById($postId);
        
        if (!$post || $post['id_user'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Vous ne pouvez pas supprimer ce post.";
            header("Location: index.php?page=home");
            exit;
        }
        
        // Suppression
        if ($this->postModel->delete($postId, $_SESSION['user_id'])) {
            $_SESSION['success'] = "Post supprimé avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression.";
        }
        
        header("Location: index.php?page=profile");
        exit;
    }
    
    /**
     * Like un post
     */
    public function like($postId)
    {
        if (!$postId) {
            header("Location: index.php?page=home");
            exit;
        }
        
        $this->postModel->like($postId, $_SESSION['user_id']);
        
        // Redirection vers la page précédente
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php?page=home';
        header("Location: $referer");
        exit;
    }
    
    /**
     * Unlike un post
     */
    public function unlike($postId)
    {
        if (!$postId) {
            header("Location: index.php?page=home");
            exit;
        }
        
        $this->postModel->unlike($postId, $_SESSION['user_id']);
        
        // Redirection vers la page précédente
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php?page=home';
        header("Location: $referer");
        exit;
    }
    
    /**
     * Ajoute un commentaire
     */
    public function addComment($postId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=home");
            exit;
        }
        if (!csrf_verify()) {
            http_response_code(403);
            $_SESSION['error'] = "Jeton CSRF invalide.";
            header("Location: index.php?page=post&action=show&id=$postId");
            exit;
        }
        
        if (!$postId) {
            header("Location: index.php?page=home");
            exit;
        }
        
        $content = trim($_POST['comment'] ?? '');
        
        // Validation
        if (empty($content)) {
            $_SESSION['error'] = "Le commentaire ne peut pas être vide.";
            header("Location: index.php?page=post&action=show&id=$postId");
            exit;
        }
        
        if (strlen($content) > 500) {
            $_SESSION['error'] = "Le commentaire est trop long (max 500 caractères).";
            header("Location: index.php?page=post&action=show&id=$postId");
            exit;
        }
        
        // Ajout du commentaire
        if ($this->postModel->addComment($postId, $_SESSION['user_id'], $content)) {
            $_SESSION['success'] = "Commentaire ajouté !";
        } else {
            $_SESSION['error'] = "Erreur lors de l'ajout du commentaire.";
        }
        
        header("Location: index.php?page=post&action=show&id=$postId");
        exit;
    }
    
    /**
     * Upload une image
     */
    private function uploadImage($file)
    {
        // Validation du type
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            return null;
        }
        
        // Validation de la taille (max 5MB)
        $maxSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            return null;
        }
        
        // Crée le dossier si nécessaire
        $uploadDir = __DIR__ . '/../../public/assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Génère un nom unique
        $filename = 'post_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
        $uploadPath = $uploadDir . $filename;
        
        // Déplace le fichier
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return $filename;
        }
        
        return null;
    }
}