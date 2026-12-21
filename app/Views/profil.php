<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h4 class="fw-bold mb-1">Profil Pengembang & Struktur Kelompok 3</h4>
    <p class="text-muted small mb-0">Proyek Akhir Pemrograman Web — Aplikasi Point of Sales (POS) ARD'S Coffee</p>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center p-4 rounded-3">
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white shadow" style="width: 96px; height: 96px; background-color: #2C1A12; font-size: 2rem;">
                DA
            </div>
            <h5 class="fw-bold mb-1">DANI ARDIANSYAH</h5>
            <p class="text-muted mb-2">NIM: 25.230.0048</p>
            <span class="badge bg-dark px-3 py-2 mb-3">Frontend Developer 2 / UI-UX</span>
            <p class="small text-muted mb-0">
                Program Studi Sistem Informasi<br>
                Institut Widya Pratama (IWIMA)
            </p>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white fw-bold py-3">
                Susunan Tim Kelompok 3
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>Peran dalam Proyek</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-3">1</td>
                                <td>FARHAN NADHIF</td>
                                <td>25.230.0014</td>
                                <td>Backend Developer 1</td>
                            </tr>
                            <tr>
                                <td class="ps-3">2</td>
                                <td>GALIH TRI ARDIANSYAH</td>
                                <td>25.230.0024</td>
                                <td>Frontend Developer 1</td>
                            </tr>
                            <tr>
                                <td class="ps-3">3</td>
                                <td>M. FAREL AR RIZIQ</td>
                                <td>25.230.0030</td>
                                <td>Ketua / System Analyst</td>
                            </tr>
                            <tr class="table-warning">
                                <td class="ps-3 fw-bold">4</td>
                                <td class="fw-bold">DANI ARDIANSYAH</td>
                                <td class="fw-bold">25.230.0048</td>
                                <td class="fw-bold">Frontend Developer 2 & Tester</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>