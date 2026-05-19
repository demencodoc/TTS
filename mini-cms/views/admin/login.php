<?php
/** @var string|null $error */
?>
<!DOCTYPE html>
<html>
<head><title>Login Admin</title></head>
<body>
    <h2>Đăng nhập Hệ thống</h2>
    <?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST" action="index.php?route=admin/login">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Đăng nhập</button>
    </form>
</body>
</html>