<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/User.php';

class MessageController extends Controller
{
    private const MAX_LENGTH = 1000;

    public function index(): void
    {
        $userId = $this->userId();
        $this->render('message', [
            'conversations' => (new Message())->getConversationsList($userId),
            'targetUser'    => isset($_GET['to']) ? $this->contact($userId, $_GET) : null,
        ]);
    }

    /** Appelée par messages.js. */
    public function send(): void
    {
        $userId = $this->userId();
        $this->requirePost();
        $target = $this->contact($userId, $_POST);
        $content = $this->text('content');
        if ($content === '' || mb_strlen($content) > self::MAX_LENGTH) {
            throw new HttpError(422, 'Un message fait de 1 à ' . self::MAX_LENGTH . ' caractères.');
        }
        (new Message())->sendMessage($userId, (int) $target['id_user'], $content);
        $this->json(['ok' => true]);
    }

    /** Appelée par messages.js. */
    public function fetch(): void
    {
        $userId = $this->userId();
        $target = $this->contact($userId, $_GET);
        $this->json((new Message())->getConversation($userId, (int) $target['id_user']));
    }

    private function contact(int $userId, array $source): array
    {
        $id = $this->id('to', $source);
        return ($id === $userId ? null : (new User())->findById($id)) ?: $this->notFound();
    }
}
