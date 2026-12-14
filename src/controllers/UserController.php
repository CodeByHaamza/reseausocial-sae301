<?php
require_once __DIR__ . '/../models/User.php';

class UserController
{
    public function __construct()
    {
        // Démarre la session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Recherche d'utilisateurs pour l'autocomplétion (AJAX)
     * URL : ?page=searchUsers&q=...
     */
    public function searchUsers(): void
    {
        // On renvoie toujours du JSON
        header('Content-Type: application/json; charset=utf-8');

        // Vérifie que l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['error' => 'Non authentifié']);
            return;
        }

        // Récupère la requête
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';

        // Si la requête est vide, retourne un tableau vide
        if ($query === '' || strlen($query) < 2) {
            echo json_encode([]);
            return;
        }

        try {
            $userModel = new User();
            $currentUserId = (int) $_SESSION['user_id'];

            // Recherche les utilisateurs (exclut l'utilisateur courant)
            $results = $userModel->searchUsers($query, $currentUserId);

            // Retourne les résultats en JSON
            echo json_encode($results);
        } catch (Exception $e) {
            // En cas d'erreur, log et retourne une erreur JSON
            error_log("Erreur recherche utilisateurs : " . $e->getMessage());
            echo json_encode(['error' => 'Erreur serveur']);
        }
    }
}