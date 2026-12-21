<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\KategoriModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $produkModel   = new ProdukModel();
        $kategoriModel = new KategoriModel();
        $userModel     = new UserModel();

        $allProduk   = $produkModel->findAll();
        $stokMenipis = $produkModel->where('stok <=', 10)->findAll();

        $totalStok = 0;
        foreach ($allProduk as $item) {
            $totalStok += (int) $item['stok'];
        }

        $data = [
            'title'          => 'Dashboard Admin - ARD\'S Coffee POS',
            'active_menu'    => 'dashboard',
            'total_produk'   => count($allProduk),
            'total_kategori' => $kategoriModel->countAllResults(),
            'total_kasir'    => $userModel->where('role', 'kasir')->countAllResults(),
            'total_stok'     => $totalStok,
            'stok_menipis'   => $stokMenipis,
            'produk_terbaru' => $produkModel->orderBy('id', 'DESC')->findAll(5),
        ];

        return view('dashboard', $data);
    }

    public function profil()
    {
        $data = [
            'title'       => 'Profil & Kelompok 3 - ARD\'S Coffee POS',
            'active_menu' => 'profil',
        ];

        return view('profil', $data);
    }
}