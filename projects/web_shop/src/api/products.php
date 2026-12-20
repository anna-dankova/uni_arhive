<?php

require_once __DIR__ . '/../db.php';

const API_TOKEN = 'test_token_123';

function sendJson($code, $data)
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function checkToken()
{
    $headers = getallheaders();
    $auth = '';
    if (isset($headers['Authorization'])) {
        $auth = $headers['Authorization'];
    } elseif (isset($headers['authorization'])) {
        $auth = $headers['authorization'];
    }
    if ($auth !== 'Bearer ' . API_TOKEN) {
        sendJson(400, ['error' => 'Invalid token']);
    }
}

function getBody()
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        sendJson(400, ['error' => 'Invalid JSON']);
    }
    return $data;
}

function checkFields($data)
{
    if (!isset($data['name'], $data['description'], $data['price'], $data['stock'], $data['category_id'])) {
        sendJson(422, ['error' => 'Missing fields']);
    }
    if (!is_string($data['name']) || trim($data['name']) === '' || !is_string($data['description']) || trim($data['description']) === '' || !is_numeric($data['price']) || $data['price'] < 0 || filter_var($data['stock'], FILTER_VALIDATE_INT) === false || $data['stock'] < 0 || filter_var($data['category_id'], FILTER_VALIDATE_INT) === false) {
        sendJson(422, ['error' => 'Invalid fields']);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$id = (int) ($_GET['id'] ?? 0);

if ($method === 'GET') {
    if ($id > 0) {
        $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category_id FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();
        if (!$product) {
            sendJson(404, ['error' => 'Product not found']);
        }
        sendJson(200, $product);
    }
    $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category_id FROM products ORDER BY id');
    $stmt->execute();
    sendJson(200, $stmt->fetchAll());
}

if ($method === 'POST') {
    checkToken();
    $data = getBody();
    checkFields($data);
    $stmt = $pdo->prepare('SELECT id FROM categories WHERE id = :id');
    $stmt->execute([':id' => $data['category_id']]);
    if (!$stmt->fetch()) {
        sendJson(422, ['error' => 'Category not found']);
    }
    $stmt = $pdo->prepare('INSERT INTO products (name, description, price, stock, category_id) VALUES (:name, :description, :price, :stock, :category_id)');
    $stmt->execute([
        ':name' => $data['name'],
        ':description' => $data['description'],
        ':price' => $data['price'],
        ':stock' => $data['stock'],
        ':category_id' => $data['category_id']
    ]);
    $newId = (int) $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category_id FROM products WHERE id = :id');
    $stmt->execute([':id' => $newId]);
    sendJson(201, $stmt->fetch());
}

if ($method === 'PUT') {
    checkToken();
    if ($id === 0) {
        sendJson(400, ['error' => 'Missing id']);
    }
    $stmt = $pdo->prepare('SELECT id FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    if (!$stmt->fetch()) {
        sendJson(404, ['error' => 'Product not found']);
    }
    $data = getBody();
    checkFields($data);
    $stmt = $pdo->prepare('SELECT id FROM categories WHERE id = :id');
    $stmt->execute([':id' => $data['category_id']]);
    if (!$stmt->fetch()) {
        sendJson(422, ['error' => 'Category not found']);
    }
    $stmt = $pdo->prepare('UPDATE products SET name = :name, description = :description, price = :price, stock = :stock, category_id = :category_id WHERE id = :id');
    $stmt->execute([
        ':name' => $data['name'],
        ':description' => $data['description'],
        ':price' => $data['price'],
        ':stock' => $data['stock'],
        ':category_id' => $data['category_id'],
        ':id' => $id
    ]);
    $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category_id FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    sendJson(200, $stmt->fetch());
}

if ($method === 'DELETE') {
    checkToken();
    if ($id === 0) {
        sendJson(400, ['error' => 'Missing id']);
    }
    $stmt = $pdo->prepare('SELECT id FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    if (!$stmt->fetch()) {
        sendJson(404, ['error' => 'Product not found']);
    }
    try {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
    } catch (Exception $e) {
        sendJson(422, ['error' => 'Product is used in orders']);
    }
    http_response_code(204);
    exit;
}

sendJson(400, ['error' => 'Method not allowed']);
