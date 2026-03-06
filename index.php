<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Produk via API (PHP + MySQL)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>CRUD Produk via API</h1>

        <div id="notice"></div>

        <section class="card">
            <h2 id="formTitle">Tambah Produk</h2>
            <p class="muted" id="formSubtitle">Isi data lalu simpan. Semua proses lewat endpoint API.</p>

            <form id="productForm">
                <input type="hidden" id="id" name="id">
                <div class="grid">
                    <div class="form-group">
                        <label for="name">Nama Produk</label>
                        <input id="name" type="text" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <input id="category" type="text" maxlength="50" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Harga</label>
                        <input id="price" type="number" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok</label>
                        <input id="stock" type="number" step="1" min="0" required>
                    </div>

                    <div class="form-group full">
                        <label for="description">Deskripsi (opsional)</label>
                        <textarea id="description"></textarea>
                    </div>
                </div>

                <div class="actions">
                    <button class="btn btn-primary" type="submit" id="submitBtn">Tambah Produk</button>
                    <button class="btn btn-secondary" type="button" id="cancelBtn" style="display:none;">Batal Edit</button>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Daftar Produk</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productRows">
                        <tr>
                            <td colspan="7" class="muted">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        const apiBase = 'api';
        const form = document.getElementById('productForm');
        const rows = document.getElementById('productRows');
        const notice = document.getElementById('notice');

        const idInput = document.getElementById('id');
        const nameInput = document.getElementById('name');
        const categoryInput = document.getElementById('category');
        const priceInput = document.getElementById('price');
        const stockInput = document.getElementById('stock');
        const descriptionInput = document.getElementById('description');

        const formTitle = document.getElementById('formTitle');
        const formSubtitle = document.getElementById('formSubtitle');
        const submitBtn = document.getElementById('submitBtn');
        const cancelBtn = document.getElementById('cancelBtn');

        let cacheProducts = [];

        function showNotice(type, message) {
            notice.innerHTML = `<div class="notice ${type}">${message}</div>`;
            setTimeout(() => {
                notice.innerHTML = '';
            }, 2600);
        }

        function currency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(Number(value));
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.innerText = text ?? '';
            return div.innerHTML;
        }

        function resetForm() {
            idInput.value = '';
            form.reset();
            formTitle.innerText = 'Tambah Produk';
            formSubtitle.innerText = 'Isi data lalu simpan. Semua proses lewat endpoint API.';
            submitBtn.innerText = 'Tambah Produk';
            cancelBtn.style.display = 'none';
        }

        function startEdit(product) {
            idInput.value = product.id;
            nameInput.value = product.name;
            categoryInput.value = product.category;
            priceInput.value = product.price;
            stockInput.value = product.stock;
            descriptionInput.value = product.description ?? '';

            formTitle.innerText = 'Edit Produk';
            formSubtitle.innerText = 'Ubah data produk, lalu simpan perubahan.';
            submitBtn.innerText = 'Simpan Perubahan';
            cancelBtn.style.display = 'inline-block';

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        async function fetchJSON(url, options = {}) {
            const response = await fetch(url, {
                headers: { 'Content-Type': 'application/json' },
                ...options
            });
            const data = await response.json();

            if (!response.ok || data.success === false) {
                const errorMessage = data.message || 'Terjadi kesalahan.';
                const details = Array.isArray(data.errors) ? ` ${data.errors.join(' ')}` : '';
                throw new Error(errorMessage + details);
            }

            return data;
        }

        function renderRows(products) {
            if (!products.length) {
                rows.innerHTML = '<tr><td colspan="7" class="muted">Belum ada data produk.</td></tr>';
                return;
            }

            rows.innerHTML = products.map(product => `
                <tr>
                    <td>${product.id}</td>
                    <td>${escapeHtml(product.name)}</td>
                    <td>${escapeHtml(product.category)}</td>
                    <td>${currency(product.price)}</td>
                    <td>${product.stock}</td>
                    <td>${escapeHtml(product.description || '')}</td>
                    <td>
                        <div class="inline-actions">
                            <button class="btn btn-secondary" type="button" data-action="edit" data-id="${product.id}">Edit</button>
                            <button class="btn btn-danger" type="button" data-action="delete" data-id="${product.id}">Hapus</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        async function loadProducts() {
            try {
                const result = await fetchJSON(`${apiBase}/read.php`);
                cacheProducts = result.data || [];
                renderRows(cacheProducts);
            } catch (error) {
                rows.innerHTML = '<tr><td colspan="7" class="muted">Gagal memuat data.</td></tr>';
                showNotice('error', error.message);
            }
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                id: idInput.value ? Number(idInput.value) : undefined,
                name: nameInput.value,
                category: categoryInput.value,
                price: Number(priceInput.value),
                stock: Number(stockInput.value),
                description: descriptionInput.value
            };

            try {
                if (payload.id) {
                    await fetchJSON(`${apiBase}/update.php`, {
                        method: 'POST',
                        body: JSON.stringify(payload)
                    });
                    showNotice('success', 'Produk berhasil diperbarui.');
                } else {
                    await fetchJSON(`${apiBase}/create.php`, {
                        method: 'POST',
                        body: JSON.stringify(payload)
                    });
                    showNotice('success', 'Produk berhasil ditambahkan.');
                }

                resetForm();
                await loadProducts();
            } catch (error) {
                showNotice('error', error.message);
            }
        });

        cancelBtn.addEventListener('click', resetForm);

        rows.addEventListener('click', async (event) => {
            const target = event.target;
            const action = target.dataset.action;
            const id = Number(target.dataset.id);

            if (!action || !id) {
                return;
            }

            if (action === 'edit') {
                const product = cacheProducts.find(item => Number(item.id) === id);
                if (product) {
                    startEdit(product);
                }
                return;
            }

            if (action === 'delete') {
                if (!confirm('Hapus produk ini?')) {
                    return;
                }

                try {
                    await fetchJSON(`${apiBase}/delete.php`, {
                        method: 'POST',
                        body: JSON.stringify({ id })
                    });
                    showNotice('success', 'Produk berhasil dihapus.');
                    if (Number(idInput.value) === id) {
                        resetForm();
                    }
                    await loadProducts();
                } catch (error) {
                    showNotice('error', error.message);
                }
            }
        });

        loadProducts();
    </script>
</body>
</html>
