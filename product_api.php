<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product number.']);
    exit;
}

try {
    $statement = db()->prepare('SELECT id, name, description, category, price, image, material, color, size FROM products WHERE id = ?');
    $statement->execute([$id]);
    $product = $statement->fetch();

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'This product was not found.']);
        exit;
    }

    echo json_encode($product, JSON_UNESCAPED_UNICODE);
} catch (PDOException $error) {
    http_response_code(503);
    echo json_encode(['error' => 'Could not load the product. Please check the database connection.']);
}
