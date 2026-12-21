<header class="bg-white border-bottom sticky-top shadow-sm">
    <div class="container-fluid px-4 py-2 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-dark btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="text-muted small d-none d-md-inline">
                Aplikasi Point of Sales (POS) & Manajemen Stok Berbasis Web
            </span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="badge badge-coffee px-3 py-2 d-none d-sm-inline-block">
                <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
            </span>
            <a href="<?= base_url('profil') ?>" class="text-decoration-none d-flex align-items-center gap-2 text-dark">
                <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
                    AD
                </div>
                <div class="lh-1 d-none d-sm-block">
                    <div class="fw-semibold small">Admin (Owner)</div>
                    <small class="text-muted" style="font-size: 0.7rem;">Kelompok 3</small>
                </div>
            </a>
        </div>
    </div>
</header>