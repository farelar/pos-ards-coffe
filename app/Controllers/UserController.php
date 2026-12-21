<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title'       => 'Manajemen Akun Pengguna - ARD\'S Coffee',
            'active_menu' => 'users',
            'users'       => $this->userModel->orderBy('id', 'ASC')->findAll(),
        ];

        return view('users/index', $data);
    }

    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'password'     => 'required|min_length[5]',
            'role'         => 'required|in_list[admin,kasir]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Gagal menyimpan akun. Pastikan username belum terpakai dan password minimal 5 karakter.');
        }

        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $this->request->getPost('role'),
        ]);

        return redirect()->to('/users')->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    public function update($id)
    {
        $dataUpdate = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
        ];

        $passwordBaru = (string) $this->request->getPost('password');
        if (!empty($passwordBaru)) {
            $dataUpdate['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $dataUpdate);
        return redirect()->to('/users')->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}