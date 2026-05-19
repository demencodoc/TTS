<?php
abstract class BaseRepository {
    protected PDO $db;
    protected string $table;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Lấy tất cả bản ghi chưa bị xóa (Soft Delete)
    public function all(): array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE is_deleted = 0");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tìm một bản ghi theo ID
    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? AND is_deleted = 0");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Xóa mềm (Soft Delete)
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET is_deleted = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Đếm tổng số bản ghi
    public function count(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE is_deleted = 0")->fetchColumn();
    }
}
class UserRepository extends BaseRepository {
    protected string $table = 'users';

    // Chỉ viết thêm các hàm đặc thù của User
    public function findByEmail(string $email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
}
class ProductRepository extends BaseRepository {
    protected string $table = 'products';
}




