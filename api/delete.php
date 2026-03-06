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

$productId = (int) $id;
$stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
$stmt->bind_param('i', $productId);
$stmt->execute();

if ($stmt->error) {
    json_response([
        'success' => false,
        'message' => 'Gagal menghapus produk.',
        'error' => $stmt->error
    ], 500);
}

json_response([
    'success' => true,
    'message' => 'Produk berhasil dihapus.'
]);
