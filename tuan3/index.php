<?php
require_once 'data.php';
require_once 'UserRepository.php';

$userRepo = new UserRepository(Database::getConnection());

// --- XỬ LÝ XÓA ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $userRepo->deleteUser($_GET['id']);
    header("Location: index.php");
    exit();
}

// --- XỬ LÝ THÊM ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_save'])) {
    $userRepo->createUser($_POST['fullname'], $_POST['email'], $_POST['password']);
    header("Location: index.php");
    exit();
}

// --- PHÂN TRANG ---
$page = (int) ($_GET['page'] ?? 1);
$perPage = 5; 
$offset = ($page - 1) * $perPage;
$users = $userRepo->findAll($perPage, $offset);
$totalPage = (int) ceil($userRepo->count() / $perPage);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quản lý User</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .btn-edit { color: blue; text-decoration: none; margin-right: 10px; }
        .btn-delete { color: red; text-decoration: none; }
        .pagination a { padding: 5px 10px; border: 1px solid #ccc; text-decoration: none; }
        .active { font-weight: bold; color: red; }
    </style>
</head>
<body>
    <h3>Thêm mới User</h3>
    <form method="POST">
        <input type="text" name="fullname" placeholder="Họ tên" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit" name="btn_save">Lưu</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Hành động</th> </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['fullname']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $u['id'] ?>" class="btn-edit">Sửa</a>
                    
                    <a href="?action=delete&id=<?= $u['id'] ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Bạn có chắc muốn xóa không?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        Trang: 
        <?php for($i = 1; $i <= $totalPage; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</body>
</html>