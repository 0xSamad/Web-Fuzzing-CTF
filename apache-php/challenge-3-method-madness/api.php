<?php
$method = $_SERVER['REQUEST_METHOD'];

header('Content-Type: application/json');

if ($method === 'PUT') {
    echo json_encode(['flag' => 'FLAG{method_put_power}']);
    exit;
}

if ($method === 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Invalid method']);
