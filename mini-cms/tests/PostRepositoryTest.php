<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Repositories\PostRepository;
use App\Models\Post;

class PostRepositoryTest extends TestCase {
    
    private PDO $pdo;
    private PostRepository $repo;

    protected function setUp(): void {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $this->pdo->exec("CREATE TABLE posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT, 
            title TEXT, 
            content TEXT
        )");
        
        $this->repo = new PostRepository($this->pdo);
    }

    public function testCreateAndCountPost() {
        $post = new Post();
        $post->title = "Học lập trình PHP";
        $post->content = "Nội dung hướng dẫn học PHP MVC thuần.";

        $this->assertTrue($this->repo->create($post));
        $this->assertEquals(1, $this->repo->getTotalCount());
    }

    public function testFindPostById() {
        $post = new Post();
        $post->title = "Bài viết số 2";
        $post->content = "Nội dung bài viết số 2";
        $this->repo->create($post);

        $insertedPost = $this->repo->findById(1);
        
        $this->assertNotNull($insertedPost);
        $this->assertEquals("Bài viết số 2", $insertedPost['title']);
    }
}