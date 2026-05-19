<?php
use App\Repositories\PostRepository;
use App\Repositories\UserRepository;
use App\Models\Post;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function verifyCsrfToken(?string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

$postRepo = new PostRepository($pdo);
$userRepo = new UserRepository($pdo);

$route = $_GET['route'] ?? 'home';

switch ($route) {
    case 'home':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $perPage = 5;

        $posts = $postRepo->getPaginated($page, $perPage);
        $totalPosts = $postRepo->getTotalCount();
        $totalPages = (int)ceil($totalPosts / $perPage);

        include __DIR__ . '/../views/home.php';
        break;

    case 'post':
        $id = (int)($_GET['id'] ?? 0);
        $post = $postRepo->findById($id);
        
        if (!$post) {
            http_response_code(404);
            die("Bài viết này không tồn tại hoặc đã bị xóa!");
        }

        include __DIR__ . '/../views/post.php';
        break;

    case 'admin/login':
        if (!empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?route=admin/posts');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $user = $userRepo->findByUsername($username);
            if ($user) {
                $dbPassword = trim($user['password']);

                if (password_verify($password, $dbPassword)) {
                    $_SESSION['admin_logged_in'] = true;
                    
                    header('Location: index.php?route=admin/posts');
                    exit;
                } else {
                    $error = "Tên đăng nhập hoặc mật khẩu quản trị chưa đúng!";
                }
            } else {
                $error = "Tên đăng nhập hoặc mật khẩu quản trị chưa đúng!";
            }
        }
        include __DIR__ . '/../views/admin/login.php';
        break;
    
    case 'admin/posts':
        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?route=admin/login');
            exit;
        }
        
        $action = $_GET['action'] ?? '';
        
        if ($action === 'delete') {
            $id = (int)($_GET['id'] ?? 0);
            $postRepo->delete($id);
            header('Location: index.php?route=admin/posts');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                http_response_code(403);
                die("Cảnh báo bảo mật: Mã CSRF token không hợp lệ hoặc đã hết hạn!");
            }
            $postModel = new Post();
            $postModel->title = trim($_POST['title'] ?? '');
            $postModel->content = trim($_POST['content'] ?? '');
            
            if ($action === 'add') {
                $postRepo->create($postModel);
            } elseif ($action === 'edit') {
                $id = (int)($_GET['id'] ?? 0);
                $postRepo->update($id, $postModel);
            }
            
            header('Location: index.php?route=admin/posts');
            exit;
        }

        $posts = $postRepo->getPaginated(1, 100); 
        include __DIR__ . '/../views/admin/posts.php';
        break;

    case 'admin/logout':
        unset($_SESSION['admin_logged_in']);
        session_destroy();
        header('Location: index.php?route=home');
        exit;

    default:
        http_response_code(404);
        echo "<h1>404 - Đường dẫn bạn tìm kiếm không tồn tại trên hệ thống!</h1>";
        break;
}