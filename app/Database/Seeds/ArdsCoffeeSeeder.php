<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArdsCoffeeSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Data Awal Kategori Menu
        $this->db->table('kategori')->emptyTable();
        $this->db->table('kategori')->insertBatch([
            [
                'nama_kategori' => 'Kopi',
                'deskripsi'     => 'Minuman kopi berbasis espresso dan kopi susu racikan ARD\'S Coffee',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_kategori' => 'Non-Kopi',
                'deskripsi'     => 'Pilihan minuman matcha, cokelat, dan teh segar tanpa kafein kopi',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_kategori' => 'Makanan Ringan',
                'deskripsi'     => 'Pastry, croissant, dan camilan pendamping minum kopi',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);

        // 2. Data Awal Produk / Menu ARD'S Coffee
        $this->db->table('produk')->emptyTable();
        $this->db->table('produk')->insertBatch([
            [
                'kode_menu'   => 'MNU-001',
                'nama_produk' => 'Es Kopi Susu Aren',
                'kategori'    => 'Kopi',
                'harga'       => 18000,
                'stok'        => 25,
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_menu'   => 'MNU-002',
                'nama_produk' => 'Caffe Americano',
                'kategori'    => 'Kopi',
                'harga'       => 15000,
                'stok'        => 30,
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_menu'   => 'MNU-003',
                'nama_produk' => 'Caramel Macchiato',
                'kategori'    => 'Kopi',
                'harga'       => 24000,
                'stok'        => 14,
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_menu'   => 'MNU-004',
                'nama_produk' => 'Matcha Latte',
                'kategori'    => 'Non-Kopi',
                'harga'       => 22000,
                'stok'        => 8,
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_menu'   => 'MNU-005',
                'nama_produk' => 'Signature Chocolate',
                'kategori'    => 'Non-Kopi',
                'harga'       => 20000,
                'stok'        => 18,
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_menu'   => 'MNU-006',
                'nama_produk' => 'Croissant Butter',
                'kategori'    => 'Makanan Ringan',
                'harga'       => 20000,
                'stok'        => 5,
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);

        // 3. Data Awal Akun Pengguna (Admin & Kasir)
        $this->db->table('users')->emptyTable();
        $this->db->table('users')->insertBatch([
            [
                'nama_lengkap' => 'Owner ARD\'S Coffee',
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'role'         => 'admin',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'nama_lengkap' => 'Kasir Shift Pagi',
                'username'     => 'kasir1',
                'password'     => password_hash('kasir123', PASSWORD_DEFAULT),
                'role'         => 'kasir',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'nama_lengkap' => 'Kasir Shift Sore',
                'username'     => 'kasir2',
                'password'     => password_hash('kasir123', PASSWORD_DEFAULT),
                'role'         => 'kasir',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ]);
    }
}