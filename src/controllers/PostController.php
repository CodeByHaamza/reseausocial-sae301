<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Post.php';

class PostController extends Controller
{
    private const POST_MAX = 280;
    private const COMMENT_MAX = 500;

    private int $userId;
    private Post $posts;

    public function __construct()
    {
        $this->userId = $this->userId();
        $this->posts = new Post();
    }

    public function show(): void
    {
        $post = $this->find();
        $this->render('post-detail', [
            'post'     => $post,
            'comments' => $this->posts->getComments((int) $post['id_tweet']),
            'hasLiked' => $this->posts->hasLiked((int) $post['id_tweet'], $this->userId),
        ]);
    }

    public function create(): void
    {
        $this->requirePost();
        $content = $this->text('content');
        $error = $this->lengthError($content, self::POST_MAX);
        if ($error !== null) {
            $this->flash('error', $error, 'page=home');
        }
        $image = null;
        if (($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $image = store_image($_FILES['image'], 'post');
            } catch (InvalidArgumentException $error) {
                $this->flash('error', $error->getMessage(), 'page=home');
            }
        }
        $this->posts->create($this->userId, $content, $image);
        $this->flash('success', 'Post publié avec succès !', 'page=home');
    }

    public function delete(): void
    {
        $this->requirePost();
        if (!$this->posts->delete($this->id(), $this->userId)) {
            $this->flash('error', 'Vous ne pouvez pas supprimer ce post.', 'page=home');
        }
        $this->flash('success', 'Post supprimé avec succès.', 'page=profile');
    }

    public function like(): void
    {
        $this->requirePost();
        $this->posts->like($id = (int) $this->find()['id_tweet'], $this->userId);
        $this->redirect("page=post&action=show&id=$id");
    }

    public function unlike(): void
    {
        $this->requirePost();
        $this->posts->unlike($id = (int) $this->find()['id_tweet'], $this->userId);
        $this->redirect("page=post&action=show&id=$id");
    }

    public function addComment(): void
    {
        $this->requirePost();
        $id = (int) $this->find()['id_tweet'];
        $content = $this->text('comment');
        $error = $this->lengthError($content, self::COMMENT_MAX);
        if ($error !== null) {
            $this->flash('error', $error, "page=post&action=show&id=$id");
        }
        $this->posts->addComment($id, $this->userId, $content);
        $this->flash('success', 'Commentaire ajouté !', "page=post&action=show&id=$id");
    }

    /** Le post demandé. Un post bloqué par la modération n'existe plus pour les membres. */
    private function find(): array
    {
        return $this->posts->findById($this->id()) ?: $this->notFound();
    }

    private function lengthError(string $text, int $max): ?string
    {
        return match (true) {
            $text === ''            => 'Le texte ne peut pas être vide.',
            mb_strlen($text) > $max => "Le texte est trop long (max $max caractères).",
            default                 => null,
        };
    }
}
