<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;

class TransaksiController extends BaseController
{
    public function index()
    {
        $produkModel   = new ProdukModel();
        $kategoriModel = new KategoriModel();

        return view('kasir/index', [
            'title'    => 'Transaksi Kasir (POS) - ARD\'S Coffee',
            'produk'   => $produkModel->orderBy('nama_produk', 'ASC')->findAll(),
            'kategori' => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $itemsJson = (string) $this->request->getPost('items_json');
        $uangTunai = (int) $this->request->getPost('uang_tunai');
        $items     = json_decode($itemsJson, true);

        if (! is_array($items) || count($items) === 0) {
            return redirect()->to('/kasir')->with('error', 'Keranjang pesanan masih kosong!');
        }

        $db          = \Config\Database::connect();
        $produkModel = new ProdukModel();

        $totalBayar  = 0;
        $detailValid = [];

        foreach ($items as $item) {
            $produkId = (int) ($item['id'] ?? 0);
            $qty      = (int) ($item['qty'] ?? 0);

            if ($produkId <= 0 || $qty <= 0) {
                continue;
            }

            $produk = $produkModel->find($produkId);
            if (! $produk) {
                return redirect()->to('/kasir')->with('error', 'Salah satu produk tidak ditemukan.');
            }

            if ((int) $produk['stok'] < $qty) {
                return redirect()->to('/kasir')->with('error', 'Stok "' . $produk['nama_produk'] . '" tidak mencukupi (Sisa: ' . $produk['stok'] . ').');
            }

            $harga    = (int) $produk['harga'];
            $subtotal = $harga * $qty;
            $totalBayar += $subtotal;

            $detailValid[] = [
                'produk_id'    => $produk['id'],
                'nama_produk'  => $produk['nama_produk'],
                'harga_satuan' => $harga,
                'qty'          => $qty,
                'subtotal'     => $subtotal,
                'stok_sisa'    => (int) $produk['stok'] - $qty,
            ];
        }

        if (count($detailValid) === 0) {
            return redirect()->to('/kasir')->with('error', 'Item pesanan tidak valid.');
        }

        if ($uangTunai < $totalBayar) {
            return redirect()->to('/kasir')->with('error', 'Uang tunai kurang dari total bayar!');
        }

        $kembalian = $uangTunai - $totalBayar;
        $tanggal   = date('Ymd');
        $urutan    = $db->table('transaksi')->like('no_nota', 'TRX-' . $tanggal, 'after')->countAllResults() + 1;
        $noNota    = 'TRX-' . $tanggal . '-' . str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);

        $db->transStart();

        $db->table('transaksi')->insert([
            'no_nota'     => $noNota,
            'user_id'     => (int) (session()->get('user_id') ?? 1),
            'nama_kasir'  => (string) (session()->get('nama_lengkap') ?? 'Kasir'),
            'total_bayar' => $totalBayar,
            'uang_tunai'  => $uangTunai,
            'kembalian'   => $kembalian,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        $transaksiId = $db->insertID();

        foreach ($detailValid as $row) {
            $db->table('transaksi_detail')->insert([
                'transaksi_id' => $transaksiId,
                'produk_id'    => $row['produk_id'],
                'nama_produk'  => $row['nama_produk'],
                'harga_satuan' => $row['harga_satuan'],
                'qty'          => $row['qty'],
                'subtotal'     => $row['subtotal'],
            ]);

            $db->table('produk')
                ->where('id', $row['produk_id'])
                ->update(['stok' => $row['stok_sisa']]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/kasir')->with('error', 'Gagal menyimpan transaksi ke database.');
        }

        return redirect()->to('/kasir/struk/' . $noNota);
    }

    public function struk(string $noNota)
    {
        $db        = \Config\Database::connect();
        $transaksi = $db->table('transaksi')->where('no_nota', $noNota)->get()->getRowArray();

        if (! $transaksi) {
            return redirect()->to('/kasir')->with('error', 'Data struk transaksi tidak ditemukan.');
        }

        $details = $db->table('transaksi_detail')
            ->where('transaksi_id', $transaksi['id'])
            ->get()
            ->getResultArray();

        return view('kasir/struk', [
            'title'     => 'Struk Transaksi ' . $noNota . ' - ARD\'S Coffee',
            'transaksi' => $transaksi,
            'details'   => $details,
        ]);
    }
}