<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Transaksi Kasir (POS) - ARD\'S Coffee') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8F5F2;
            color: #2b2b2b;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .kasir-navbar {
            background-color: #2C1A12;
            color: #fff;
        }
        .product-card {
            border: 1.5px solid #D7CCC8;
            border-radius: 14px;
            transition: all 0.18s ease;
            background: #fff;
        }
        .product-card:hover:not(.out-of-stock) {
            border-color: #5D4037;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(44, 26, 18, 0.08);
        }
        .product-card.out-of-stock {
            opacity: 0.68;
            background-color: #F3EFEA;
            border-style: dashed;
        }
        .product-thumb {
            height: 105px;
            border-radius: 10px;
            background-color: #EFEBE9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #5D4037;
        }
        .product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cat-pill {
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1.5px solid #D7CCC8;
            background: #fff;
            color: #4E342E;
        }
        .cat-pill.active {
            background-color: #2C1A12;
            border-color: #2C1A12;
            color: #fff;
        }
        .cart-panel {
            background: #fff;
            border: 1.5px solid #D7CCC8;
            border-radius: 16px;
        }
        .btn-coffee-dark {
            background-color: #2C1A12;
            color: #fff;
            border-radius: 12px;
        }
        .btn-coffee-dark:hover:not(:disabled) {
            background-color: #4E342E;
            color: #fff;
        }
        .btn-coffee-dark:disabled {
            background-color: #A1887F;
            color: #fff;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <!-- TOP NAVBAR KHUSUS KASIR (WF-06) -->
    <nav class="kasir-navbar px-3 px-lg-4 py-2.5 shadow-sm sticky-top">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-light btn-sm fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                <?php endif; ?>
                <span class="px-2.5 py-1 rounded fw-bold small" style="background-color: #D7A86E; color: #2C1A12;">
                    <i class="bi bi-cup-hot-fill me-1"></i> ARD'S POS
                </span>
                <span class="text-white-50 d-none d-md-inline">|</span>
                <span class="small d-none d-md-inline">Kasir: <strong class="text-decoration-underline"><?= esc(session()->get('nama_lengkap') ?? 'Kasir') ?></strong></span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="small font-mono text-white-50 d-none d-sm-inline me-2"><?= date('d M Y') ?></span>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Panel Admin
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-3 px-lg-4 py-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle-fill me-1"></i><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- KIRI (65% -> col-lg-8): KATALOG MENU (WF-06) -->
            <div class="col-lg-8">
                <!-- Bar Pencarian & Tab Filter Kategori -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="input-group" style="max-width: 280px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="search-menu" class="form-control border-start-0" placeholder="Cari nama menu...">
                    </div>

                    <div class="d-flex flex-wrap gap-1.5" id="category-tabs">
                        <button type="button" class="btn btn-sm cat-pill active" data-cat="all">Semua</button>
                        <?php foreach ($kategori as $kat): ?>
                            <button type="button" class="btn btn-sm cat-pill" data-cat="<?= esc(strtolower($kat['nama_kategori'])) ?>">
                                <?= esc($kat['nama_kategori']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Grid Kartu Produk -->
                <div class="row g-3" id="menu-grid">
                    <?php foreach ($produk as $p): ?>
                        <?php $habis = ((int) $p['stok'] <= 0); ?>
                        <div class="col-6 col-md-4 menu-item"
                             data-name="<?= esc(strtolower($p['nama_produk'])) ?>"
                             data-category="<?= esc(strtolower($p['kategori'])) ?>">
                            <div class="product-card p-3 h-100 d-flex flex-column justify-content-between <?= $habis ? 'out-of-stock' : '' ?>">
                                <div>
                                    <div class="product-thumb mb-2.5">
                                        <?php if (! empty($p['gambar']) && is_file(FCPATH . 'uploads/produk/' . $p['gambar'])): ?>
                                            <img src="<?= base_url('uploads/produk/' . $p['gambar']) ?>" alt="<?= esc($p['nama_produk']) ?>">
                                        <?php else: ?>
                                            <i class="bi bi-cup-hot fs-1"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                        <span class="text-muted" style="font-size: 0.72rem;"><?= esc($p['kategori']) ?></span>
                                        <span class="badge <?= $habis ? 'bg-secondary' : 'bg-light text-dark border' ?> font-mono" style="font-size: 0.7rem;">
                                            <?= $habis ? 'Stok: 0' : 'Stok: ' . (int) $p['stok'] ?>
                                        </span>
                                    </div>
                                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem; color: #2C1A12;"><?= esc($p['nama_produk']) ?></h6>
                                    <div class="font-mono fw-bold text-dark small">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></div>
                                </div>

                                <?php if ($habis): ?>
                                    <button type="button" class="btn btn-secondary btn-sm w-100 mt-3 fw-semibold" disabled>Stok Habis</button>
                                <?php else: ?>
                                    <button type="button"
                                            class="btn btn-sm w-100 mt-3 fw-semibold text-white"
                                            style="background-color: #5D4037;"
                                            onclick="addToCart(<?= (int) $p['id'] ?>, '<?= esc($p['nama_produk'], 'js') ?>', <?= (int) $p['harga'] ?>, <?= (int) $p['stok'] ?>)">
                                        + Tambah ke Keranjang
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Banner Catatan Validasi Stok Otomatis -->
                <div class="mt-3 p-3 bg-white rounded-3 border border-secondary border-dashed d-flex align-items-center gap-2 small">
                    <span class="badge bg-dark font-mono">VALIDASI</span>
                    <span><b>Validasi Stok Otomatis aktif:</b> Sistem mencegah penambahan item melebihi sisa stok tersedia.</span>
                </div>
            </div>

            <!-- KANAN (35% -> col-lg-4): KERANJANG PESANAN (WF-06) -->
            <div class="col-lg-4">
                <div class="cart-panel p-4 shadow-sm sticky-top" style="top: 74px;">
                    <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom border-2">
                        <h6 class="fw-bold mb-0" style="color: #2C1A12;">Keranjang Pesanan</h6>
                        <span id="cart-count-badge" class="badge bg-light text-dark border font-mono">0 Item</span>
                    </div>

                    <div id="cart-items-container" class="mb-3" style="max-height: 310px; overflow-y: auto;">
                        <div class="text-center text-muted py-4 small">
                            <i class="bi bi-basket2 fs-2 d-block mb-1"></i>
                            Belum ada menu dipilih
                        </div>
                    </div>

                    <form action="<?= base_url('kasir/simpan') ?>" method="post" id="checkout-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="items_json" id="items_json">

                        <div class="p-3 rounded-3 mb-3" style="background-color: #F8F5F2; border: 1px solid #D7CCC8;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-bold">Total Bayar</span>
                                <span id="total-bayar-text" class="fs-5 font-mono fw-bold" style="color: #2C1A12;">Rp 0</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
                                <label for="uang_tunai" class="small fw-semibold mb-0">Uang Tunai</label>
                                <input type="number" name="uang_tunai" id="uang_tunai" class="form-control form-control-sm text-end font-mono fw-bold" style="max-width: 150px;" placeholder="0" min="0" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top">
                                <span class="small fw-bold">Kembalian (Otomatis)</span>
                                <span id="kembalian-text" class="font-mono fw-bold text-success">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" id="btn-submit-transaksi" class="btn btn-coffee-dark w-100 py-2.5 fw-bold" disabled>
                            SIMPAN TRANSAKSI &amp; CETAK STRUK
                            <span class="d-block fw-normal opacity-75" style="font-size: 0.72rem;">(Otomatis Potong Stok)</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function addToCart(id, nama, harga, maxStok) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty >= maxStok) {
                    alert('Stok "' + nama + '" maksimal hanya ' + maxStok + '!');
                    return;
                }
                existing.qty += 1;
            } else {
                cart.push({ id, nama, harga, qty: 1, maxStok });
            }
            renderCart();
        }

        function updateQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (!item) return;

            const newQty = item.qty + delta;
            if (newQty <= 0) {
                removeFromCart(id);
                return;
            }
            if (newQty > item.maxStok) {
                alert('Stok "' + item.nama + '" tidak mencukupi (Maksimal: ' + item.maxStok + ').');
                return;
            }
            item.qty = newQty;
            renderCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items-container');
            const badge     = document.getElementById('cart-count-badge');
            const totalEl   = document.getElementById('total-bayar-text');
            const jsonInput = document.getElementById('items_json');

            const totalQty = cart.reduce((sum, i) => sum + i.qty, 0);
            badge.textContent = totalQty + ' Item';

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-basket2 fs-2 d-block mb-1"></i>
                        Belum ada menu dipilih
                    </div>`;
                totalEl.textContent = 'Rp 0';
                jsonInput.value = '[]';
                hitungKembalian();
                return;
            }

            let html = '';
            let totalBayar = 0;

            cart.forEach(item => {
                const subtotal = item.harga * item.qty;
                totalBayar += subtotal;
                html += `
                    <div class="p-2.5 mb-2 rounded-3 border bg-light">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold small">${item.nama}</div>
                                <div class="text-muted font-mono" style="font-size: 0.72rem;">@ ${formatRupiah(item.harga)}</div>
                            </div>
                            <span class="font-mono fw-bold small">${formatRupiah(subtotal)}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 mt-1 border-top">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="updateQty(${item.id}, -1)">−</button>
                                <span class="font-mono fw-bold small">${item.qty}</span>
                                <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                            <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" style="font-size: 0.75rem;" onclick="removeFromCart(${item.id})">Hapus</button>
                        </div>
                    </div>`;
            });

            container.innerHTML = html;
            totalEl.textContent = formatRupiah(totalBayar);
            jsonInput.value = JSON.stringify(cart);
            hitungKembalian();
        }

        function hitungKembalian() {
            const totalBayar = cart.reduce((sum, i) => sum + (i.harga * i.qty), 0);
            const tunaiInput = document.getElementById('uang_tunai');
            const kembalianEl = document.getElementById('kembalian-text');
            const submitBtn  = document.getElementById('btn-submit-transaksi');

            const tunai = parseInt(tunaiInput.value || '0', 10);

            if (cart.length === 0 || totalBayar <= 0) {
                kembalianEl.textContent = 'Rp 0';
                kembalianEl.className = 'font-mono fw-bold text-success';
                submitBtn.disabled = true;
                return;
            }

            if (tunai < totalBayar) {
                kembalianEl.textContent = 'Kurang ' + formatRupiah(totalBayar - tunai);
                kembalianEl.className = 'font-mono fw-bold text-danger';
                submitBtn.disabled = true;
            } else {
                kembalianEl.textContent = formatRupiah(tunai - totalBayar);
                kembalianEl.className = 'font-mono fw-bold text-success';
                submitBtn.disabled = false;
            }
        }

        document.getElementById('uang_tunai').addEventListener('input', hitungKembalian);

        // Filter Kategori & Pencarian Menu
        let activeCategory = 'all';
        const searchInput = document.getElementById('search-menu');
        const catButtons  = document.querySelectorAll('#category-tabs .cat-pill');
        const menuItems   = document.querySelectorAll('.menu-item');

        function filterMenu() {
            const keyword = searchInput.value.toLowerCase().trim();
            menuItems.forEach(card => {
                const name = card.getAttribute('data-name');
                const cat  = card.getAttribute('data-category');
                const matchName = name.includes(keyword);
                const matchCat  = (activeCategory === 'all' || cat === activeCategory);
                card.style.display = (matchName && matchCat) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterMenu);
        catButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                catButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.getAttribute('data-cat');
                filterMenu();
            });
        });
    </script>
</body>
</html>