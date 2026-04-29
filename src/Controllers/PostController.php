<?php

namespace App\Controllers;

use App\Models\Post;
use App\Models\Comment;
use PDO;

class PostController
{
    private Post $postModel;
    private Comment $commentModel;

    public function __construct(PDO $pdo)
    {
        $this->postModel = new Post($pdo);
        $this->commentModel = new Comment($pdo);
    }

    public function index()
    {
        $posts = $this->postModel->getAll();
        require __DIR__ . '/../Views/index.php';
    }

    public function show(int $id)
    {
        $post = $this->postModel->getById($id);
        if (!$post) {
            http_response_code(404);
            echo 'Post not found';
            return;
        }
        $comments = $this->commentModel->getByPostId($id);
        require __DIR__ . '/../Views/post.php';
    }

    public function storeComment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $postId = intval($_POST['post_id'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($postId > 0 && $comment !== '') {
            $this->commentModel->create([
                'post_id' => $postId,
                'comment' => htmlspecialchars($comment, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            ]);
        }

        header('Location: /post/' . $postId);
        exit;
    }
}