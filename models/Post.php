<?php
namespace App\models;

use PDO;

class Post
{
    private PDO $conn;
    private string $table = "posts";

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    // 🔹 Get posts with pagination (exclude soft deleted)
    public function getAll(int $start, int $limit): array
    {
        $sql = "SELECT id, title, content, created_at, updated_at 
                FROM {$this->table}
                WHERE deleted_at IS NULL
                ORDER BY id DESC
                LIMIT :start, :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // 🔹 Count posts (exclude soft deleted)
    public function getCount(): int
    {
        $sql = "SELECT COUNT(*) AS count FROM {$this->table} WHERE deleted_at IS NULL";
        $stmt = $this->conn->query($sql);
        return (int) $stmt->fetch()['count'];
    }

    // 🔹 Create
    public function create(string $title, string $content): bool
    {
        $sql = "INSERT INTO {$this->table} (title, content, created_at) 
                VALUES (:title, :content, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':title' => $title, ':content' => $content]);
    }

    // 🔹 Update
    public function update(int $id, string $title, string $content): bool
    {
        $sql = "UPDATE {$this->table} 
                SET title = :title, content = :content, updated_at = NOW() 
                WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':content' => $content
        ]);
    }

    // 🔹 Soft Delete (update timestamp)
    public function softDelete(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // 🔹 Hard Delete (permanent)
    public function hardDelete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
