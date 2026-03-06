# CRUD Produk API (PHP + MySQL)

Project ini sudah dipisah multi-file dan CRUD dilakukan lewat endpoint API.

## Endpoint API

- `GET /api/read.php` → ambil semua data produk
- `POST /api/read.php` → ambil 1 data produk berdasarkan `id` (JSON body)
- `POST /api/create.php` → tambah produk (JSON body)
- `POST /api/update.php` → update produk (JSON body, wajib `id`)
- `POST /api/delete.php` → hapus produk (JSON body, wajib `id`)

## Struktur Utama

- `index.php` → frontend responsif (consume API via `fetch`)
- `api/bootstrap.php` → bootstrap API + header + load dependency
- `api/read.php` `api/create.php` `api/update.php` `api/delete.php` → endpoint CRUD
- `includes/helpers.php` → helper JSON response + validasi input
- `config.php` → koneksi MySQL
- `database.sql` → schema database
- `style.css` → styling responsif

## Cara Jalankan

1. Aktifkan Apache + MySQL (XAMPP/Laragon).
2. Import `database.sql`.
3. Sesuaikan kredensial di `config.php` bila perlu.
4. Taruh folder di web root.
5. Buka `http://localhost/Kent/index.php`.

## Contoh Body JSON

Create/Update:

```json
{
   "name": "Keyboard",
   "category": "Elektronik",
   "price": 250000,
   "stock": 10,
   "description": "Keyboard mechanical"
}
```

Delete:

```json
{
   "id": 1
}
```

## Testing API dengan Thunder Client

Panduan ini untuk menguji endpoint API langsung dari VS Code menggunakan extension Thunder Client.

### 1) Buka Thunder Client

1. Buka panel Thunder Client di sidebar VS Code.
2. Klik **New Request**.

Base URL lokal (sesuaikan nama folder project):

```text
http://localhost/Kent
```

### 2) Read (ambil semua data)

- Method: `GET`
- URL: `http://localhost/Kent/api/read.php`
- Body: tidak perlu

Ekspektasi response sukses:

```json
{
   "success": true,
   "message": "Data produk berhasil diambil.",
   "data": []
}
```

### 2.1) Read by ID (ambil 1 data)

- Method: `POST`
- URL: `http://localhost/Kent/api/read.php`
- Tab Body → pilih `JSON`
- Isi body:

```json
{
   "id": 1
}
```

Ekspektasi response sukses:

```json
{
   "success": true,
   "message": "Data produk berhasil diambil.",
   "data": {
      "id": 1,
      "name": "Mouse Wireless",
      "category": "Elektronik",
      "price": "150000.00",
      "stock": 25,
      "description": "Mouse 2.4G",
      "created_at": "2026-03-06 10:00:00",
      "updated_at": "2026-03-06 10:00:00"
   }
}
```

Jika `id` tidak ditemukan:

```json
{
   "success": false,
   "message": "Produk tidak ditemukan."
}
```

Jika `id` tidak valid:

```json
{
   "success": false,
   "message": "ID produk tidak valid."
}
```

### 3) Create (tambah data)

- Method: `POST`
- URL: `http://localhost/Kent/api/create.php`
- Tab Body → pilih `JSON`
- Isi body:

```json
{
   "name": "Mouse Wireless",
   "category": "Elektronik",
   "price": 150000,
   "stock": 25,
   "description": "Mouse 2.4G"
}
```

Ekspektasi response sukses:

```json
{
   "success": true,
   "message": "Produk berhasil ditambahkan.",
   "id": 1
}
```

### 4) Update (ubah data)

- Method: `POST`
- URL: `http://localhost/Kent/api/update.php`
- Tab Body → pilih `JSON`
- Isi body (wajib ada `id`):

```json
{
   "id": 1,
   "name": "Mouse Wireless Pro",
   "category": "Elektronik",
   "price": 175000,
   "stock": 20,
   "description": "Versi update"
}
```

Ekspektasi response sukses:

```json
{
   "success": true,
   "message": "Produk berhasil diperbarui."
}
```

### 5) Delete (hapus data)

- Method: `POST`
- URL: `http://localhost/Kent/api/delete.php`
- Tab Body → pilih `JSON`
- Isi body:

```json
{
   "id": 1
}
```

Ekspektasi response sukses:

```json
{
   "success": true,
   "message": "Produk berhasil dihapus."
}
```

### 6) Troubleshooting cepat

- Jika response 404: cek URL dan pastikan Apache aktif.
- Jika response database error: cek `config.php` dan pastikan `database.sql` sudah di-import.
- Jika validasi gagal (`422`): periksa field wajib (`name`, `category`, `price`, `stock`, dan `id` untuk update/delete).
