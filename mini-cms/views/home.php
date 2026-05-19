<?php
/** @var array $posts */
/** @var int $page */
/** @var int $totalPages */
?>
<!DOCTYPE html>
<html lang="vi"></html>
<!DOCTYPE html>
<html>
<head><title>Mini CMS - Trang chủ</title></head>
<body>
    <h1>Danh sách bài viết</h1>
    <a href="index.php?route=admin/login">Đi tới Admin</a>
    <hr>
    <?php foreach ($posts as $p): ?>
        <h3><a href="index.php?route=post&id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
        <p><?= substr(htmlspecialchars($p['content']), 0, 150) ?>...</p>
    <?php endforeach; ?>

    <div>
        <?php for($i=1; $i<=$totalPages; $i++): ?>
            <a href="index.php?route=home&page=<?= $i ?>" style="<?= $i==$page ? 'font-weight:bold;' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</body>
</html>