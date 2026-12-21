<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Menu Baru ARD'S Coffee</h4>
    <p class="text-muted small mb-0">Lengkapi informasi menu dan stok awal produk</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('produk/simpan') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Menu</label>
                            <input type="text" name="kode_menu" class="form-control" value="<?= old('kode_menu', $kode_otomatis) ?>" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Es Kopi Susu Aren" value="<?= old('nama_produk') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori Menu</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= esc($kat['nama_kategori']) ?>" <?= old('kategori') === $kat['nama_kategori'] ? 'selected' : '' ?>>
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="18000" value="<?= old('harga') ?>" min="500" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" value="<?= old('stok', 15) ?>" min="0" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Foto Menu (Opsional)</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewMenuImage(this)">
                            <small class="text-muted">Format JPG/PNG/WEBP, ukuran maksimal 2 MB.</small>
                            <div class="mt-2">
                                <img id="imgPreview" src="#" class="menu-thumb d-none" style="width: 90px; height: 90px;" alt="Preview">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-coffee px-4">
                            <i class="bi bi-save me-1"></i> Simpan Menu
                        </button>
                        <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>