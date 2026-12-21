<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\KategoriModel;

class ProdukController extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->produkModel   = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $keyword        = $this->request->getGet('keyword');
        $filterKategori = $this->request->getGet('kategori');

        $query = $this->produkModel;
        if (!empty($keyword)) {
            $query = $query->groupStart()
                ->like('nama_produk', $keyword)
                ->orLike('kode_menu', $keyword)
                ->groupEnd();
        }
        if (!empty($filterKategori)) {
            $query = $query->where('kategori', $filterKategori);
        }

        $data = [
            'title'           => 'Daftar Produk & Stok - ARD\'S Coffee',
            'active_menu'     => 'produk',
            'produk'          => $query->orderBy('id', 'DESC')->findAll(),
            'kategori'        => $this->kategoriModel->findAll(),
            'keyword'         => $keyword,
            'filter_kategori' => $filterKategori,
        ];

        return view('produk/index', $data);
    }

    public function create()
    {
        $lastProduk   = $this->produkModel->orderBy('id', 'DESC')->first();
        $nextNumber   = $lastProduk ? ((int) $lastProduk['id'] + 1) : 1;
        $kodeOtomatis = 'MNU-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $data = [
            'title'         => 'Tambah Menu Baru - ARD\'S Coffee',
            'active_menu'   => 'produk',
            'kategori'      => $this->kategoriModel->findAll(),
            'kode_otomatis' => $kodeOtomatis,
        ];

        return view('produk/form_add', $data);
    }

    public function store()
    {
        $rules = [
            'kode_menu'   => 'required|min_length[3]|max_length[20]',
            'nama_produk' => 'required|min_length[3]|max_length[150]',
            'kategori'    => 'required',
            'harga'       => 'required|numeric|greater_than[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
            'gambar'      => 'permit_empty|is_image[gambar]|max_size[gambar,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/produk';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move($uploadPath, $namaGambar);
        }

        $this->produkModel->save([
            'kode_menu'   => $this->request->getPost('kode_menu'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $namaGambar,
        ]);

        return redirect()->to('/produk')->with('success', 'Menu baru berhasil ditambahkan ke daftar produk.');
    }

    public function edit($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->to('/produk')->with('error', 'Data menu tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Menu & Stok - ARD\'S Coffee',
            'active_menu' => 'produk',
            'produk'      => $produk,
            'kategori'    => $this->kategoriModel->findAll(),
        ];

        return view('produk/form_edit', $data);
    }

    public function update($id)
    {
        $produkLama = $this->produkModel->find($id);
        if (!$produkLama) {
            return redirect()->to('/produk')->with('error', 'Data menu tidak ditemukan.');
        }

        $rules = [
            'kode_menu'   => 'required|min_length[3]|max_length[20]',
            'nama_produk' => 'required|min_length[3]|max_length[150]',
            'kategori'    => 'required',
            'harga'       => 'required|numeric|greater_than[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
            'gambar'      => 'permit_empty|is_image[gambar]|max_size[gambar,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $produkLama['gambar'];

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/produk';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            if (!empty($produkLama['gambar']) && is_file($uploadPath . '/' . $produkLama['gambar'])) {
                unlink($uploadPath . '/' . $produkLama['gambar']);
            }
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move($uploadPath, $namaGambar);
        }

        $this->produkModel->update($id, [
            'kode_menu'   => $this->request->getPost('kode_menu'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $namaGambar,
        ]);

        return redirect()->to('/produk')->with('success', 'Data menu dan stok berhasil diperbarui.');
    }

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if ($produk && !empty($produk['gambar'])) {
            $filePath = FCPATH . 'uploads/produk/' . $produk['gambar'];
            if (is_file($filePath)) {
                unlink($filePath);
            }
        }

        $this->produkModel->delete($id);
        return redirect()->to('/produk')->with('success', 'Data menu berhasil dihapus.');
    }
}