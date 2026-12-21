<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Data Menu & Stok</h4>
    <p class="text-muted small mb-0">Perbarui harga, jumlah stok, atau foto menu <?= esc($produk['nama_produk']) ?></p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <form action="<?= base_url('produk/update/' . $produk['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Menu</label>
                            <input type="text" name="kode_menu" class="form-control" value="<?= esc($produk['kode_menu']) ?>" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_produk" class="form-control" value="<?= esc($produk['nama_produk']) ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori Menu</label>
                            <select name="kategori" class="form-select" required>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= esc($kat['nama_kategori']) ?>" <?= $produk['kategori'] === $kat['nama_kategori'] ? 'selected' : '' ?>>
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= esc($produk['harga']) ?>" min="500" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?= esc($produk['stok']) ?>" min="0" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Ganti Foto Menu (Opsional)</label>
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($produk['gambar'])): ?>
                                    <img id="imgPreview" src="<?= base_url('uploads/produk/' . $produk['gambar']) ?>" class="menu-thumb" style="width: 72px; height: 72px;" alt="">
                                <?php else: ?>
                                    <img id="imgPreview" src="#" class="menu-thumb d-none" style="width: 72px; height: 72px;" alt="">
                                <?php endif; ?>
                                <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewMenuImage(this)">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-coffee px-4">
                            <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                        </button>
                        <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>