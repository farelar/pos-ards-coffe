<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title'       => 'Kategori Menu - ARD\'S Coffee',
            'active_menu' => 'kategori',
            'kategori'    => $this->kategoriModel->orderBy('id', 'ASC')->findAll(),
        ];

        return view('kategori/index', $data);
    }

    public function store()
    {
        if (!$this->validate(['nama_kategori' => 'required|min_length[3]|max_length[100]'])) {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi minimal 3 karakter.');
        }

        $this->kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori menu baru berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!$this->validate(['nama_kategori' => 'required|min_length[3]|max_length[100]'])) {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi minimal 3 karakter.');
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to('/kategori')->with('success', 'Kategori menu berhasil dihapus.');
    }
}