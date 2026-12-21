<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return session()->get('role') === 'admin'
                ? redirect()->to('/dashboard')
                : redirect()->to('/kasir');
        }

        return view('auth/login', [
            'title' => 'Login & Registrasi - ARD\'S Coffee POS',
        ]);
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah!');
        }

        session()->set([
            'user_id'      => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'username'     => $user['username'],
            'role'         => $user['role'],
            'logged_in'    => true,
        ]);

        return $user['role'] === 'admin'
            ? redirect()->to('/dashboard')
            : redirect()->to('/kasir');
    }

    public function register()
    {
        $nama     = trim((string) $this->request->getPost('nama_lengkap'));
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $role     = (string) $this->request->getPost('role');

        if ($nama === '' || $username === '' || strlen($password) < 5) {
            return redirect()->to('/login?mode=register')->with('error', 'Lengkapi data dan pastikan password minimal 5 karakter.');
        }

        if (! in_array($role, ['admin', 'kasir'], true)) {
            $role = 'kasir';
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first()) {
            return redirect()->to('/login?mode=register')->with('error', 'Username sudah digunakan, silakan pilih username lain.');
        }

        $userModel->insert([
            'nama_lengkap' => $nama,
            'username'     => $username,
            'password'     => password_hash($password, PASSWORD_DEFAULT),
            'role'         => $role,
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login menggunakan akun baru Anda.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}