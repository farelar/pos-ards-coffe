<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Admin (Owner)</h4>
        <p class="text-muted small mb-0">Ringkasan inventaris menu, kategori, stok produk, dan akun kasir ARD'S Coffee</p>
    </div>
    <a href="<?= base_url('produk/tambah') ?>" class="btn btn-coffee px-3">
        <i class="bi bi-plus-circle me-1"></i> Tambah Menu Baru
    </a>
</div>

<!-- Kartu Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Daftar Menu</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= esc($total_produk) ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>
            </div>
            <a href="<?= base_url('produk') ?>" class="small text-decoration-none mt-3 d-inline-block">Kelola Produk &rarr;</a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Stok Tersedia</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= esc($total_stok) ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
            <a href="<?= base_url('produk') ?>" class="small text-decoration-none text-success mt-3 d-inline-block">Cek Stok Menu &rarr;</a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Kategori Menu</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= esc($total_kategori) ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-tags-fill"></i>
                </div>
            </div>
            <a href="<?= base_url('kategori') ?>" class="small text-decoration-none text-warning mt-3 d-inline-block">Kelola Kategori &rarr;</a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Akun Kasir Aktif</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= esc($total_kasir) ?></h3>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
            </div>
            <a href="<?= base_url('users') ?>" class="small text-decoration-none text-danger mt-3 d-inline-block">Kelola Akun &rarr;</a>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Tabel Stok Menipis -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Peringatan Stok Menipis (&le; 10)
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>Nama Menu</th>
                                <th class="text-center">Sisa Stok</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($stok_menipis)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Seluruh stok menu dalam kondisi aman.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($stok_menipis as $sm): ?>
                                    <tr>
                                        <td class="ps-3"><span class="badge bg-light text-dark border"><?= esc($sm['kode_menu']) ?></span></td>
                                        <td class="fw-medium"><?= esc($sm['nama_produk']) ?></td>
                                        <td class="text-center"><span class="badge bg-danger"><?= esc($sm['stok']) ?></span></td>
                                        <td class="text-end pe-3">
                                            <a href="<?= base_url('produk/edit/' . $sm['id']) ?>" class="btn btn-outline-primary btn-sm">Restok</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Menu Terbaru -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-1"></i> Daftar Menu Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th class="text-center pe-3">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produk_terbaru as $pt): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($pt['gambar'])): ?>
                                                <img src="<?= base_url('uploads/produk/' . $pt['gambar']) ?>" class="menu-thumb" alt="">
                                            <?php else: ?>
                                                <div class="menu-placeholder"><i class="bi bi-cup-hot"></i></div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-semibold"><?= esc($pt['nama_produk']) ?></div>
                                                <small class="text-muted"><?= esc($pt['kode_menu']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-coffee"><?= esc($pt['kategori']) ?></span></td>
                                    <td class="fw-semibold">Rp <?= number_format($pt['harga'], 0, ',', '.') ?></td>
                                    <td class="text-center pe-3"><?= esc($pt['stok']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>