<?php

namespace App\Models;

use PDO;

class Comment
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getByPostId(int $postId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM comments WHERE post_id = ? ORDER BY id DESC");
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO comments (post_id, comment) VALUES (?, ?)");
        $stmt->execute([$data['post_id'], $data['comment']]);
        return $this->pdo->lastInsertId();
    }
}