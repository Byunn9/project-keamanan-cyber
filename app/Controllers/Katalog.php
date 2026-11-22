<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $kategori_dipilih = $this->request->getGet('kategori');

        if (!empty($kategori_dipilih)) {
            $query = $db->query("SELECT * FROM katalog WHERE kategori = ?", [$kategori_dipilih]);
            $judul_halaman = "Katalog Produk - " . $kategori_dipilih;
        } else {
            $query = $db->query("SELECT * FROM katalog");
            $judul_halaman = "Semua Katalog Produk";
        }

        $data = [
            'katalog' => $query->getResultArray(),
            'judul_halaman' => $judul_halaman
        ];

        return view('katalog', $data);
    }

    public function detail($id = null)
    {
        $db = \Config\Database::connect();
        
        // Mengambil data detail kue berdasarkan ID yang dikirim melalui URL
        $query = $db->query("SELECT * FROM katalog WHERE id_kue = ?", [$id]);
        $data_kue = $query->getRowArray();

        // Jika data tidak ditemukan di database
        if (!$data_kue) {
            session()->setFlashdata('error', 'Produk tidak ditemukan!');
            return redirect()->to(base_url('katalog'));
        }

        $data = [
            'data_kue' => $data_kue
        ];

        return view('detail_produk', $data);
    }
}