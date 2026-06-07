<?php

require_once 'api/posts.php';


$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;


$rawBody = file_get_contents('php://input');
$bodyData = json_decode($rawBody, true) ?? [];


switch ($action) {

    case 'list':
        $result = getAllPosts($BASE_URL);
        // Mostrar solo 5
        $result['body'] = array_slice($result['body'], 0, 5);
        break;

    case 'get':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Falta el parámetro id']);
            exit;
        }
        $result = getPostById($BASE_URL, $id);
        break;

    case 'create':
        $result = createPost($BASE_URL, $bodyData);
        break;

    case 'update':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Falta el parámetro id']);
            exit;
        }
        $result = updatePost($BASE_URL, $id, $bodyData);
        break;

    case 'delete':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Falta el parámetro id']);
            exit;
        }
        $result = deletePost($BASE_URL, $id);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Acción no reconocida']);
        exit;
}


http_response_code($result['status']);
header('Content-Type: application/json');
echo json_encode($result['body'], JSON_PRETTY_PRINT);