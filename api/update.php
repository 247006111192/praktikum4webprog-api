<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$input = get_json_input();
$id = $input['id'] ?? null;

if (filter_var($id, FILTER_VALIDATE_INT) === false) {
    json_response([
        'success' => false,
        'message' => 'ID produk tidak valid.'
    ], 422);
}

$validation = validate_product_input($input);
if (!empty($validation['errors'])) {
    json_response([
        'success' => false,
        'message' => 'Validasi gagal.',
        'errors' => $validation['errors']
    ], 422);
}

$data = $validation['data'];
$productId = (int) $id;
$stmt = $conn->prepare('UPDATE products SET name = ?, category = ?, price = ?, stock = ?, description = ? WHERE id = ?');
$stmt->bind_param('ssdisi', $data['name'], $data['category'], $data['price'], $data['stock'], $data['description'], $productId);
$stmt->execute();

if ($stmt->error) {
    json_response([
        'success' => false,
        'message' => 'Gagal memperbarui produk.',
        'error' => $stmt->error
    ], 500);
}

json_response([
    'success' => true,
    'message' => 'Produk berhasil diperbarui.'
]);
