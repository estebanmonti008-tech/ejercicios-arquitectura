class BlogApp {

    private PDO $db;

    public function __construct() {
        $this->db = new PDO('mysql:host=localhost;dbname=blog', 'user', 'pass');
    }

    public function render($posts): void {
        foreach ($posts as $post) {
            echo "<h2>{$post['title']}</h2>";
        }
    }

    public function getPublishedPosts(): array {
        $posts = $this->fetchFromDb();
        return array_filter($posts, fn($p) => $p['status'] === 'published');
    }

    public function createPost(string $title, string $body): void {

        if (empty($title)) {
            throw new Exception("El título no puede estar vacío");
        }

        if (strlen($title) > 100) {
            throw new Exception("El título no puede superar 100 caracteres");
        }

        $stmt = $this->db->prepare(
            "INSERT INTO posts(title, body) VALUES (?, ?)"
        );

        $stmt->execute([$title, $body]);
    }

    public function deletePost(int $id): void {

        $stmt = $this->db->prepare(
            "DELETE FROM posts WHERE id=?"
        );

        $stmt->execute([$id]);
    }

    private function fetchFromDb(): array {
        return $this->db->query("SELECT * FROM posts")->fetchAll();
    }
}