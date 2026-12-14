<?php

require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/User.php';

class MessageController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** 🔥 Page principale de messagerie */
    public function index()
    {
        // Vérification connexion
        if (!isset($_SESSION['user']['id_user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $messageModel = new Message();
        $userModel = new User();

        $currentUser = $_SESSION['user']['id_user'];
        $target = $_GET['to'] ?? null;

        // 📌 Liste des discussions
        $conversationList = $messageModel->getConversationsList($currentUser);

        $messages = [];
        $targetUser = null;

        if ($target) {

            // 📌 Récupération des messages
            $messages = $messageModel->getConversation($currentUser, $target);

            // 📌 Récupération informations du contact (correction : findById)
            $targetUser = $userModel->findById($target);
        }

        // 📌 Vue
        require __DIR__ . '/../views/message.php';
    }

    /** ✉️ Envoi d’un message via AJAX */
    public function send()
    {
        if (!isset($_SESSION['user']['id_user'])) {
            http_response_code(403);
            exit;
        }

        $from = $_SESSION['user']['id_user'];
        $to = $_POST['to'] ?? null;
        $content = trim($_POST['content'] ?? "");

        if ($to && $content !== "") {
            $messageModel = new Message();
            $messageModel->sendMessage($from, $to, $content);
        }

        echo "OK";
    }

    /** 🔄 Récupération AJAX des messages */
    public function fetch()
    {
        if (!isset($_SESSION['user']['id_user'])) {
            http_response_code(403);
            exit;
        }

        $from = $_SESSION['user']['id_user'];
        $to = $_GET['to'] ?? null;

        if ($to) {
            $messageModel = new Message();
            header('Content-Type: application/json');
            echo json_encode($messageModel->getConversation($from, $to));
        }
    }
}
