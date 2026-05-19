<?php
class UserRepository {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getAllUsers() {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE is_deleted = 0 ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? AND is_deleted = 0");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($fullname, $email, $password) {
        $sql = "INSERT INTO users (fullname, email, password, is_deleted) VALUES (?, ?, ?, 0)";
        $stmt = $this->db->prepare($sql);
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt->execute([$fullname, $email, $hashed]);
        $newID = $this->db->lastInsertId();
        return $newID ? $newID : false; 
        //return $stmt->rowCount() > 0;
    }

    public function updateUser($id, $fullname, $email) {
        $sql = "UPDATE users SET fullname = ?, email = ? WHERE id = ? AND is_deleted = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fullname, $email, $id]);
        return $stmt->rowCount() > 0;
    }

    public function deleteUser($id) {
        $sql = "UPDATE users SET is_deleted = 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function findAll($limit, $offset) {
        $sql = "SELECT * FROM users WHERE is_deleted = 0 ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count() {
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE is_deleted = 0")->fetchColumn();
    }

    /*
    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    $posts = $stmt->fetchAll();
    echo $posts[0]['title'];
    */
}