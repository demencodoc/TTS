<?php
require_once 'data.php';
require_once 'UserRepository.php';

// Đúng theo code mẫu trong ảnh của bạn
$page      = (int) ($_GET['page'] ?? 1);
$perPage   = 10;
$offset    = ($page - 1) * $perPage;

$userRepo  = new UserRepository(Database::getConnection());
$users     = $userRepo->findAll($perPage, $offset);
$totalUser = $userRepo->count();
$totalPage = (int) ceil($totalUser / $perPage);
?>

<h2>Bài 2: Phân trang (Pagination)</h2>
<ul>
    <?php foreach ($users as $user): ?>
        <li>ID: <?= $user['id'] ?> - <?= htmlspecialchars($user['fullname']) ?></li>
    <?php endforeach; ?>
</ul>

<div class="pagination">
    Trang: 
    <?php for ($i = 1; $i <= $totalPage; $i++): ?>
        <a href="?page=<?= $i ?>" style="<?= $i == $page ? 'font-weight:bold;color:red' : '' ?>">
            [<?= $i ?>]
        </a>
    <?php endfor; ?>
</div>