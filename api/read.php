<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$input = get_json_input();
$id = $input['id'] ?? null;

if ($id !== null) {

    if (filter_var($id, FILTER_VALIDATE_INT) === false) {
        json_response([
            'success' => false,
            'message' => 'ID produk tidak valid.'
        ], 422);
    }

    $productId = (int) $id;
    $stmt = $conn->prepare('SELECT id, name, category, price, stock, description, created_at, updated_at FROM products WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result ? $result->fetch_assoc() : null;

    if (!$product) {
        json_response([
            'success' => false,
            'message' => 'Produk tidak ditemukan.'
        ], 404);
    }

    json_response([
        'success' => true,
        'message' => 'Data produk berhasil diambil.',
        'data' => $product
    ]);
}

$products = [];
$sql = 'SELECT id, name, category, price, stock, description, created_at, updated_at FROM products ORDER BY id DESC';
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

json_response([
    'success' => true,
    'message' => 'Data produk berhasil diambil.',
    'data' => $products
]);
