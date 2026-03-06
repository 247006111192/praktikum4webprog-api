<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$input = get_json_input();
$validation = validate_product_input($input);

if (!empty($validation['errors'])) {
    json_response([
        'success' => false,
        'message' => 'Validasi gagal.',
        'errors' => $validation['errors']
    ], 422);
}

$data = $validation['data'];
$stmt = $conn->prepare('INSERT INTO products (name, category, price, stock, description) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('ssdis', $data['name'], $data['category'], $data['price'], $data['stock'], $data['description']);

if (!$stmt->execute()) {
    json_response([
        'success' => false,
        'message' => 'Gagal menambahkan produk.',
        'error' => $conn->error
    ], 500);
}

json_response([
    'success' => true,
    'message' => 'Produk berhasil ditambahkan.',
    'id' => $conn->insert_id
], 201);
