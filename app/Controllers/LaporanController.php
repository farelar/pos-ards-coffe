<?php

namespace App\Controllers;

class LaporanController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $tanggalMulai = (string) ($this->request->getGet('tanggal_mulai') ?: date('Y-m-01'));
        $tanggalAkhir = (string) ($this->request->getGet('tanggal_akhir') ?: date('Y-m-d'));

        $transaksi = $db->table('transaksi')
            ->where('DATE(created_at) >=', $tanggalMulai)
            ->where('DATE(created_at) <=', $tanggalAkhir)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $totalNota  = count($transaksi);
        $totalOmzet = array_sum(array_column($transaksi, 'total_bayar'));

        return view('laporan/index', [
            'title'         => 'Laporan Penjualan - ARD\'S Coffee',
            'active_menu'   => 'laporan',
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
            'transaksi'     => $transaksi,
            'total_nota'    => $totalNota,
            'total_omzet'   => $totalOmzet,
        ]);
    }
}