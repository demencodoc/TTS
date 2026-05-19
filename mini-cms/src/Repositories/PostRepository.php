<?php
namespace App\Repositories;

use PDO;
use App\Models\Post;

class PostRepository {
    private PDO $db;


    public function __construct(PDO $db) {
        $this->db = $db;
    }


    public function getPaginated(int $page, int $perPage): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("SELECT * FROM posts ORDER BY id DESC LIMIT :limit OFFSET :offset");
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    
    public function getTotalCount(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    }

    
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

   
    public function create(Post $post): bool {
        $stmt = $this->db->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        return $stmt->execute([$post->title, $post->content]);
    }

   
    public function update(int $id, Post $post): bool {
        $stmt = $this->db->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$post->title, $post->content, $id]);
    }

    
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }
}