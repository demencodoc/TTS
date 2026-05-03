<?php
class UserRepository {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // --- BÀI 1: MINI CRUD (Chỉ lấy người chưa xóa) ---
    public function getAllUsers() {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE is_deleted = 0 ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserById($id) {
        // Chỉ cho phép lấy thông tin nếu người đó chưa bị xóa mềm
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? AND is_deleted = 0");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($fullname, $email, $password) {
        $sql = "INSERT INTO users (fullname, email, password, is_deleted) VALUES (?, ?, ?, 0)";
        $stmt = $this->db->prepare($sql);
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        return $stmt->execute([$fullname, $email, $hashed]);
    }

    public function updateUser($id, $fullname, $email) {
        $sql = "UPDATE users SET fullname = ?, email = ? WHERE id = ? AND is_deleted = 0";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$fullname, $email, $id]);
    }

    // THAY ĐỔI QUAN TRỌNG: Chuyển từ DELETE sang UPDATE
    public function deleteUser($id) {
        $sql = "UPDATE users SET is_deleted = 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    // --- BÀI 2: PHÂN TRANG (Chỉ lấy người chưa xóa) ---
    public function findAll($limit, $offset) {
        $sql = "SELECT * FROM users WHERE is_deleted = 0 ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count() {
        // Chỉ đếm những người chưa xóa để phân trang chính xác
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE is_deleted = 0")->fetchColumn();
    }
}