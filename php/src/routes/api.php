<?php
require_once __DIR__ . '/../controllers/TaskController.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($uri, PHP_URL_PATH);
$request = array_filter(explode('/', trim($path, '/')));

$controller = new TaskController;

if ($request[0] !== 'tasks') {
    http_response_code(404);
    echo json_encode(['error' => 'Invalid endpoint']);
    exit;
}

switch ($method) {
    case 'GET':
        if (isset($request[1]) && is_numeric($request[1])) {
            echo json_encode($controller->show($request[1]));
        } else {
            $status = $_GET['status'] ?? null;
            echo json_encode($controller->index($status));
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true) ?: [];
        echo json_encode($controller->store($data));
        break;
    case 'PUT':
        if (isset($request[1]) && is_numeric($request[1])) {
            $data = json_decode(file_get_contents('php://input'), true) ?: [];
            echo json_encode($controller->update($request[1], $data));
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid task ID']);
        }
        break;
    case 'DELETE':
        if (isset($request[1]) && is_numeric($request[1])) {
            echo json_encode($controller->delete($request[1]));
        } else {
            echo json_encode($controller->deleteAll());
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
