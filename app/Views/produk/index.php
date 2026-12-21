<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Daftar Produk & Manajemen Stok</h4>
        <p class="text-muted small mb-0">Kelola nama menu, kategori, harga jual, stok produk, dan foto menu</p>
    </div>
    <a href="<?= base_url('produk/tambah') ?>" class="btn btn-coffee px-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3">
        <form action="<?= base_url('produk') ?>" method="get" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="keyword" value="<?= esc($keyword ?? '') ?>" class="form-control" placeholder="Cari nama menu atau kode menu...">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Kategori Menu --</option>
                    <?php foreach ($kategori as $kat): ?>
                        <option value="<?= esc($kat['nama_kategori']) ?>" <?= ($filter_kategori ?? '') === $kat['nama_kategori'] ? 'selected' : '' ?>>
                            <?= esc($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-search me-1"></i> Filter</button>
                <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Foto</th>
                        <th>Kode</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($produk)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Data menu tidak ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($produk as $row): ?>
                            <tr>
                                <td class="ps-3"><?= $no++ ?></td>
                                <td>
                                    <?php if (!empty($row['gambar'])): ?>
                                        <img src="<?= base_url('uploads/produk/' . $row['gambar']) ?>" class="menu-thumb" alt="<?= esc($row['nama_produk']) ?>">
                                    <?php else: ?>
                                        <div class="menu-placeholder"><i class="bi bi-cup-hot"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= esc($row['kode_menu']) ?></span></td>
                                <td class="fw-semibold"><?= esc($row['nama_produk']) ?></td>
                                <td><span class="badge badge-coffee"><?= esc($row['kategori']) ?></span></td>
                                <td class="fw-semibold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <?php if ($row['stok'] <= 10): ?>
                                        <span class="badge bg-danger"><?= esc($row['stok']) ?> (Menipis)</span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?= esc($row['stok']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?= base_url('produk/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('produk/hapus/' . $row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin menghapus menu <?= esc($row['nama_produk']) ?>?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>