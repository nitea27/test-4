<?php
namespace App\controllers;

use App\config\Database;
use App\models\Post;

require_once __DIR__ . '/../autoload.php';

class PostController
{
    private Post $post;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->post = new Post($db);
    }

    // 🔹 READ
    public function read(): void
    {
        $page = $_GET['page'] ?? 1;
        $limit = 5;
        $start = ($page - 1) * $limit;

        $posts = $this->post->getAll($start, $limit);
        $count = $this->post->getCount();

        $this->jsonResponse(['data' => $posts, 'total' => $count, 'limit' => $limit]);
    }

    // 🔹 CREATE
    public function create(): void
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $success = $this->post->create($data['title'], $data['content']);
        $this->jsonResponse(['success' => $success]);
    }

    // 🔹 UPDATE
    public function update(): void
    {
        $data = json_decode(file_get_contents("php://input"), true);
            // 🔹 Basic validation
    if (
        empty($data['id']) ||
        empty(trim($data['title'] ?? '')) ||
        empty(trim($data['content'] ?? ''))
    ) {
        $this->jsonResponse(['error' => 'All fields (id, title, content) are required.'], 400);
        return;
    }

    // 🔹 Optional: ensure ID is numeric
    if (!is_numeric($data['id'])) {
        $this->jsonResponse(['error' => 'Invalid post ID.'], 400);
        return;
    }
        $success = $this->post->update($data['id'], $data['title'], $data['content']);
        $this->jsonResponse(['success' => $success]);
    }

    // 🔹 SOFT DELETE
    public function delete(): void
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $success = $this->post->softDelete($data['id']);
        $this->jsonResponse(['success' => $success]);
    }

    // 🔹 HARD DELETE
    public function hardDelete(): void
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $success = $this->post->hardDelete($data['id']);
        $this->jsonResponse(['success' => $success]);
    }

    // 🔹 Helper
    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

// API Dispatcher
if (php_sapi_name() !== 'cli') {
    $action = $_GET['action'] ?? '';
    $controller = new PostController();

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
    }
}
