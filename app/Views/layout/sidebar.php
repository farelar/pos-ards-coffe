<?php $active = $active_menu ?? ''; ?>

<!-- Sidebar Desktop -->
<aside class="sidebar-desktop d-none d-lg-flex flex-column shadow">
    <div class="brand-box d-flex align-items-center gap-2">
        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; background-color: #D7A86E; color: #2C1A12;">
            <i class="bi bi-cup-hot-fill fs-5"></i>
        </div>
        <div>
            <div class="fw-bold lh-1" style="letter-spacing: 0.5px;">ARD'S COFFEE</div>
            <small class="text-white-50" style="font-size: 0.72rem;">Panel Admin (Owner)</small>
        </div>
    </div>

    <div class="p-3 flex-grow-1 overflow-auto">
        <div class="text-uppercase text-white-50 fw-semibold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Menu Utama</div>
        <nav class="nav flex-column nav-coffee">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?= base_url('kasir') ?>" class="nav-link <?= $active === 'kasir' ? 'active' : '' ?>">
                <i class="bi bi-calculator-fill"></i> Transaksi Kasir (POS)
            </a>

            <div class="text-uppercase text-white-50 fw-semibold mt-3 mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Manajemen Data (CRUD)</div>
            <a href="<?= base_url('kategori') ?>" class="nav-link <?= $active === 'kategori' ? 'active' : '' ?>">
                <i class="bi bi-tags-fill"></i> Kategori Menu
            </a>
            <a href="<?= base_url('produk') ?>" class="nav-link <?= $active === 'produk' ? 'active' : '' ?>">
                <i class="bi bi-cup-straw"></i> Daftar Produk
            </a>
            <a href="<?= base_url('users') ?>" class="nav-link <?= $active === 'users' ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i> Akun Pengguna
            </a>

            <div class="text-uppercase text-white-50 fw-semibold mt-3 mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Rekapitulasi & Info</div>
            <a href="<?= base_url('laporan') ?>" class="nav-link <?= $active === 'laporan' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Penjualan
            </a>
            <a href="<?= base_url('profil') ?>" class="nav-link <?= $active === 'profil' ? 'active' : '' ?>">
                <i class="bi bi-person-badge-fill"></i> Profil & Kelompok 3
            </a>
        </nav>
    </div>

    <div class="p-3 border-top border-secondary border-opacity-25">
        <div class="small text-white-50 mb-2">
            Login: <span class="text-white fw-semibold"><?= esc(session()->get('nama_lengkap') ?? 'Admin') ?></span>
        </div>
        <a href="<?= base_url('logout') ?>" class="btn btn-outline-warning btn-sm w-100 fw-semibold">
            <i class="bi bi-box-arrow-left me-1"></i> Logout
        </a>
    </div>
</aside>

<!-- Offcanvas Sidebar Mobile -->
<div class="offcanvas offcanvas-start text-white" style="background-color: #2C1A12; width: 260px;" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
        <h6 class="offcanvas-title fw-bold"><i class="bi bi-cup-hot-fill text-warning me-2"></i>ARD'S COFFEE POS</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <nav class="nav flex-column nav-coffee">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?= base_url('kasir') ?>" class="nav-link <?= $active === 'kasir' ? 'active' : '' ?>"><i class="bi bi-calculator-fill"></i> Transaksi Kasir (POS)</a>
            <a href="<?= base_url('kategori') ?>" class="nav-link <?= $active === 'kategori' ? 'active' : '' ?>"><i class="bi bi-tags-fill"></i> Kategori Menu</a>
            <a href="<?= base_url('produk') ?>" class="nav-link <?= $active === 'produk' ? 'active' : '' ?>"><i class="bi bi-cup-straw"></i> Daftar Produk</a>
            <a href="<?= base_url('users') ?>" class="nav-link <?= $active === 'users' ? 'active' : '' ?>"><i class="bi bi-people-fill"></i> Akun Pengguna</a>
            <a href="<?= base_url('laporan') ?>" class="nav-link <?= $active === 'laporan' ? 'active' : '' ?>"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Penjualan</a>
            <a href="<?= base_url('profil') ?>" class="nav-link <?= $active === 'profil' ? 'active' : '' ?>"><i class="bi bi-person-badge-fill"></i> Profil & Kelompok 3</a>
        </nav>
        <a href="<?= base_url('logout') ?>" class="btn btn-outline-warning btn-sm w-100 fw-semibold mt-3"><i class="bi bi-box-arrow-left me-1"></i> Logout</a>
    </div>
</div>