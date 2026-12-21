<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h4 class="fw-bold mb-1">Manajemen Kategori Menu</h4>
    <p class="text-muted small mb-0">Kelola pengelompokan menu ARD'S Coffee (Kopi, Non-Kopi, Makanan Ringan)</p>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori Baru
            </div>
            <div class="card-body">
                <form action="<?= base_url('kategori/simpan') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Manual Brew" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan singkat kategori..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-coffee w-100">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($kategori as $k): ?>
                                <tr>
                                    <td class="ps-3"><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= esc($k['nama_kategori']) ?></td>
                                    <td class="text-muted small"><?= esc($k['deskripsi'] ?: '-') ?></td>
                                    <td class="text-end pe-3">
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editKat<?= $k['id'] ?>">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <a href="<?= base_url('kategori/hapus/' . $k['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori <?= esc($k['nama_kategori']) ?>?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editKat<?= $k['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="<?= base_url('kategori/update/' . $k['id']) ?>" method="post" class="modal-content">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Kategori Menu</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Kategori</label>
                                                    <input type="text" name="nama_kategori" class="form-control" value="<?= esc($k['nama_kategori']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control" rows="3"><?= esc($k['deskripsi']) ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-coffee">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>