<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login sebagai admin, langsung lempar ke dashboard
        if (session()->get('is_admin')) {
            return redirect()->to('/admin/dashboard');
        }
        
        return view('auth/login', ['title' => 'Login - Grand Azahra Perfume']);
    }

    public function loginProcess()
    {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        // Pengecekan Khusus Akun Admin
        if ($username === 'admin' && $password === 'admin') {
            // Set session khusus admin
            session()->set([
                'username' => $username,
                'is_admin' => true,
                'logged_in' => true
            ]);
            return redirect()->to('/admin/dashboard');
        } else {
            // Jika bukan admin (User Umum / Pengunjung), anggap sukses masuk sebagai pelanggan umum
            session()->set([
                'username' => $username ? $username : 'Pelanggan Umum',
                'is_admin' => false,
                'logged_in' => true
            ]);
            return redirect()->to('/produk');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}