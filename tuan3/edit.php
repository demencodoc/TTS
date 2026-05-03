<?php
require_once 'data.php';
require_once 'UserRepository.php';

$userRepo = new UserRepository(Database::getConnection());

// 1. Lấy thông tin user hiện tại để đổ vào form
if (isset($_GET['id'])) {
    $user = $userRepo->getUserById($_GET['id']);
}

// 2. Xử lý khi nhấn nút "Cập nhật"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_update'])) {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    if ($userRepo->updateUser($id, $fullname, $email)) {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sửa người dùng</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .edit-box { width: 300px; padding: 20px; border: 1px solid #ccc; background: #f9f9f9; }
        input { display: block; width: 90%; margin-bottom: 10px; padding: 8px; }
    </style>
</head>
<body>
    <h3>Chỉnh sửa thông tin</h3>
    <?php if ($user): ?>
    <div class="edit-box">
        <form method="POST">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            Họ tên:
            <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
            Email:
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            <button type="submit" name="btn_update">Cập nhật</button>
            <a href="index.php">Hủy</a>
        </form>
    </div>
    <?php else: ?>
        <p>Không tìm thấy người dùng!</p>
        <a href="index.php">Quay lại</a>
    <?php endif; ?>
</body>
</html>