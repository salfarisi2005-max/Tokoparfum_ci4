<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\Controller;

class Parfum extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    // --- SISI USER (Hanya Melihat) ---
    public function index()
    {
        $data = [
            'title'  => 'Grand Azahra Perfume - Koleksi Wewangian Premium',
            'produk' => $this->produkModel->findAll()
        ];
        return view('user/index', $data);
    }

    // --- SISI ADMIN (CRUD) ---
    public function dashboard()
    {
        // Catatan: Idealnya tambahkan cek session login di sini
        $data = [
            'title'  => 'Dashboard Admin - Kelola Parfum',
            'produk' => $this->produkModel->findAll()
        ];
        return view('admin/dashboard', $data);
    }

    public function create()
    {
        return view('admin/create', ['title' => 'Tambah Parfum Baru']);
    }

    public function save()
    {
        // Validasi dan Upload Foto
        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/', $namaFoto);
        } else {
            $namaFoto = 'default.jpg';
        }

        $this->produkModel->save([
            'nama_parfum' => $this->request->getVar('nama_parfum'),
            'brand'       => $this->request->getVar('brand'),
            'harga'       => $this->request->getVar('harga'),
            'deskripsi'   => $this->request->getVar('deskripsi'),
            'foto'        => $namaFoto
        ]);

       return redirect()->to('/admin/dashboard')->with('sukses', 'Produk parfum baru berhasil ditambahkan ke katalog!');
    }

    public function edit($id)
    {
        $data = [
            'title'  => 'Edit Data Parfum',
            'produk' => $this->produkModel->find($id)
        ];
        return view('admin/edit', $data);
    }

    public function update($id)
    {
        $produkLama = $this->produkModel->find($id);
        $fileFoto = $this->request->getFile('foto');

        if ($fileFoto->getError() == 4) {
            $namaFoto = $produkLama['foto'];
        } else {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/', $namaFoto);
            if ($produkLama['foto'] != 'default.jpg' && file_exists('uploads/' . $produkLama['foto'])) {
                unlink('uploads/' . $produkLama['foto']);
            }
        }

        $this->produkModel->update($id, [
            'nama_parfum' => $this->request->getVar('nama_parfum'),
            'brand'       => $this->request->getVar('brand'),
            'harga'       => $this->request->getVar('harga'),
            'deskripsi'   => $this->request->getVar('deskripsi'),
            'foto'        => $namaFoto
        ]);

       return redirect()->to('/admin/dashboard')->with('sukses', 'Informasi detail produk parfum berhasil diperbarui!');
}

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if ($produk['foto'] != 'default.jpg' && file_exists('uploads/' . $produk['foto'])) {
            unlink('uploads/' . $produk['foto']);
        }
        $this->produkModel->delete($id);
        return redirect()->to('/admin/dashboard');
    }
}