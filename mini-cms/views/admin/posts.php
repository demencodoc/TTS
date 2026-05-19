<?php
/** @var array $posts */
/** @var App\Repositories\PostRepository $postRepo */
?>
<!DOCTYPE html>
<html lang="vi">
<!DOCTYPE html>
<html>
<head><title>Admin - Quản lý bài viết</title></head>
<body>
    <h2>Chào mừng Admin | <a href="index.php?route=admin/logout">Đăng xuất</a></h2>
    <hr>

    <?php
    
    $editPost = null;
    if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
        $editPost = $postRepo->findById((int)$_GET['id']);
    }
    ?>

    <h3><?= $editPost ? 'Sửa bài viết' : 'Thêm bài viết mới' ?></h3>
    <form method="POST" action="index.php?route=admin/posts&action=<?= $editPost ? 'edit&id='.$editPost['id'] : 'add' ?>">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="text" name="title" placeholder="Tiêu đề" value="<?= $editPost ? htmlspecialchars($editPost['title']) : '' ?>" required style="width:300px;"><br><br>
        <textarea name="content" placeholder="Nội dung bài viết" rows="6" style="width:300px;" required><?= $editPost ? htmlspecialchars($editPost['content']) : '' ?></textarea><br><br>
        <button type="submit"><?= $editPost ? 'Cập nhật' : 'Đăng bài' ?></button>
        <?php if($editPost): ?> <a href="index.php?route=admin/posts">Hủy bỏ</a> <?php endif; ?>
    </form>

    <hr>
    <h3>Danh sách bài viết hiện có</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th><th>Tiêu đề</th><th>Hành động</th>
        </tr>
        <?php foreach ($posts as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td>
                <a href="index.php?route=admin/posts&action=edit&id=<?= $p['id'] ?>">Sửa</a> | 
                <a href="index.php?route=admin/posts&action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Chắc chắn xóa?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>