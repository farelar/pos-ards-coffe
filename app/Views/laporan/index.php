<?= view('layout/header', ['title' => $title]) ?>
<?= view('layout/sidebar', ['active_menu' => 'laporan']) ?>

<div class="main-wrapper">
    <header class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-dark btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h6 class="fw-bold mb-0" style="color: #2C1A12;">Riwayat Transaksi &amp; Rekapitulasi Penjualan</h6>
                <small class="text-muted">Filter laporan pemasukan kedai berdasarkan rentang tanggal operasional</small>
            </div>
        </div>
    </header>

    <main class="p-4 flex-grow-1">
        <!-- Filter Rentang Tanggal (WF-05) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <form action="<?= base_url('laporan') ?>" method="get" class="row g-3 align-items-end">
                    <div class="col-sm-4 col-md-3">
                        <label class="form-label small fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" value="<?= esc($tanggal_mulai) ?>">
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <label class="form-label small fw-semibold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="<?= esc($tanggal_akhir) ?>">
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <button type="submit" class="btn btn-coffee fw-semibold px-4">
                            <i class="bi bi-funnel-fill me-1"></i> Filter Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2 Kartu Ringkasan (WF-05) -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted fw-semibold">Total Transaksi (Periode Terpilih)</div>
                            <div class="fs-4 fw-bold mt-1" style="color: #2C1A12;"><?= (int) $total_nota ?> Nota</div>
                        </div>
                        <div class="stat-icon" style="background-color: #EFEBE9; color: #5D4037;">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card shadow-sm p-3" style="border-left: 4px solid #2C1A12;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted fw-semibold">Total Omzet Penjualan</div>
                            <div class="fs-4 fw-bold mt-1" style="color: #2C1A12;">Rp <?= number_format((int) $total_omzet, 0, ',', '.') ?></div>
                        </div>
                        <div class="stat-icon" style="background-color: #2C1A12; color: #D7A86E;">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi (WF-05) -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Nota</th>
                                <th>Tanggal &amp; Waktu</th>
                                <th>Nama Kasir</th>
                                <th>Total Bayar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transaksi)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi pada rentang tanggal ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($transaksi as $trx): ?>
                                    <tr>
                                        <td class="fw-bold"><?= esc($trx['no_nota']) ?></td>
                                        <td><?= date('d M Y, H:i', strtotime($trx['created_at'])) ?> WIB</td>
                                        <td><?= esc($trx['nama_kasir']) ?></td>
                                        <td class="fw-bold">Rp <?= number_format((int) $trx['total_bayar'], 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('kasir/struk/' . $trx['no_nota']) ?>" class="btn btn-outline-dark btn-sm">
                                                <i class="bi bi-eye me-1"></i> Detail / Struk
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
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>