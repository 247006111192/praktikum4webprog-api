<?php

declare(strict_types=1);

function json_response(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function get_json_input(): array
{
    $raw = file_get_contents('php://input');

    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $decoded = json_decode($raw, true);

    if (!is_array($decoded)) {
        json_response([
            'success' => false,
            'message' => 'Format JSON tidak valid.'
        ], 400);
    }

    return $decoded;
}

function sanitize_text(string $value): string
{
    return trim($value);
}

function validate_product_input(array $input): array
{
    $errors = [];

    $name = sanitize_text((string) ($input['name'] ?? ''));
    $category = sanitize_text((string) ($input['category'] ?? ''));
    $description = sanitize_text((string) ($input['description'] ?? ''));
    $priceRaw = $input['price'] ?? null;
    $stockRaw = $input['stock'] ?? null;

    if ($name === '') {
        $errors[] = 'Nama produk wajib diisi.';
    }

    if ($category === '') {
        $errors[] = 'Kategori wajib diisi.';
    }

    if (!is_numeric($priceRaw) || (float) $priceRaw < 0) {
        $errors[] = 'Harga harus angka dan tidak boleh negatif.';
    }

    if (filter_var($stockRaw, FILTER_VALIDATE_INT) === false || (int) $stockRaw < 0) {
        $errors[] = 'Stok harus bilangan bulat dan tidak boleh negatif.';
    }

    return [
        'errors' => $errors,
        'data' => [
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'price' => (float) $priceRaw,
            'stock' => (int) $stockRaw
        ]
    ];
}
