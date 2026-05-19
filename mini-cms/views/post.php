<?php
/** @var array $post */
?>
<!DOCTYPE html>
<html lang="vi"></html>
<!DOCTYPE html>
<html>
<head><title><?= htmlspecialchars($post['title']) ?></title></head>
<body>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <p><small>Ngày đăng: <?= $post['created_at'] ?></small></p>
    <hr>
    <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
    <a href="index.php?route=home">Quay lại trang chủ</a>
</body>
</html>