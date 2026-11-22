<?php

namespace App\Controllers;

use App\Libraries\NeonStorage;

class Pesanan extends BaseController
{
    public function prosesCekPesan($id = null)
    {
        if (!session()->get('username')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk melakukan pemesanan.');
            return redirect()->to(base_url('login'));
        }

        return redirect()->to(base_url('pesan/' . $id));
    }

    public function formPesan($id = null)
    {
        if (!session()->get('username')) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        // Ambil data produk
        $data_kue = $db->query("SELECT * FROM katalog WHERE id_kue = ?", [$id])->getRowArray();

        if (!$data_kue) {
            session()->setFlashdata('error', 'Produk tidak ditemukan!');
            return redirect()->to(base_url('katalog'));
        }

        // Jika form disubmit (POST)
        if ($this->request->getMethod() === 'POST') {
            $id_user             = session()->get('id_user');
            $jumlah              = $this->request->getPost('jumlah');
            $tanggal_pengambilan = $this->request->getPost('tanggal_ambil');
            
            $base_cake      = $this->request->getPost('base_cake') ? "Base Cake: " . $this->request->getPost('base_cake') . " | " : "";
            $catatan_kustom = $base_cake . $this->request->getPost('catatan_kustom');
            
            // Hitung nominal bayar awal
            $total_bayar = ($data_kue['jenis_produk'] == 'po') ? 0 : ($data_kue['harga_min'] * $jumlah);
            
            $nomor_nota   = "NOTA-" . date('Ymd') . rand(1000, 9999);
            $tanggal_pesan = date('Y-m-d H:i:s');

            if ($data_kue['jenis_produk'] == 'po') {
                // Cek kuota limit slot PO harian
                $cek_slot = $db->query("SELECT kuota_maksimal FROM pengaturan_slot WHERE tanggal = ?", [$tanggal_pengambilan])->getRowArray();
                $batas_maksimal = $cek_slot ? $cek_slot['kuota_maksimal'] : 5;

                $hitung_pesanan = $db->query("SELECT COUNT(*) AS total FROM pesanan 
                                             INNER JOIN detail_pesanan ON pesanan.id_pesanan = detail_pesanan.id_pesanan
                                             INNER JOIN katalog ON detail_pesanan.id_kue = katalog.id_kue
                                             WHERE pesanan.tanggal_pengambilan = ? AND katalog.jenis_produk = 'po'", [$tanggal_pengambilan])->getRowArray();
                $total_terisi = $hitung_pesanan['total'];

                if ($total_terisi >= $batas_maksimal) {
                    session()->setFlashdata('error', 'Maaf, slot pemesanan PO pada tanggal tersebut sudah penuh! Silakan pilih tanggal lain.');
                    return redirect()->back();
                }
            } else {
                // Validasi stok Ready Stock
                if ($data_kue['stok'] < $jumlah) {
                    session()->setFlashdata('error', 'Maaf, stok yang tersedia tidak mencukupi jumlah pembelian Anda!');
                    return redirect()->back();
                }
                // Potong stok produk otomatis
                $db->query("UPDATE katalog SET stok = stok - ? WHERE id_kue = ?", [$jumlah, $id]);
            }

            // Jalankan transaksi penyimpanan ganda ke database
            $query_pesanan = "INSERT INTO pesanan (nomor_nota, id_user, tanggal_pesan, tanggal_pengambilan, total_bayar, status_pesanan) VALUES (?, ?, ?, ?, ?, 'Menunggu Harga')";
            $db->query($query_pesanan, [$nomor_nota, $id_user, $tanggal_pesan, $tanggal_pengambilan, $total_bayar]);
            
            $id_pesanan_baru = $db->insertID();

            $query_detail = "INSERT INTO detail_pesanan (id_pesanan, id_kue, jumlah, catatan_kustom) VALUES (?, ?, ?, ?)";
            $simpan_detail = $db->query($query_detail, [$id_pesanan_baru, $id, $jumlah, $catatan_kustom]);

            if ($simpan_detail) {
                session()->setFlashdata('success_nota', "Pesanan berhasil dibuat! Nota Anda: " . $nomor_nota);
                return redirect()->to(base_url('tracking'));
            } else {
                session()->setFlashdata('error', 'Gagal memproses transaksi!');
                return redirect()->back();
            }
        }

        // Tampilkan Form Pemesanan
        return view('pesan', ['data_kue' => $data_kue, 'id_kue' => $id]);
    }

    public function tracking()
    {
        if (!session()->get('username')) {
            return redirect()->to(base_url('login'));
        }

        $db      = \Config\Database::connect();
        $id_user = session()->get('id_user');

        // PROSES SUBMIT PEMBAYARAN (POST)
        if ($this->request->getMethod() === 'POST') {
            $id_pesanan   = $this->request->getPost('id_pesanan');
            $metode_bayar = $this->request->getPost('metode_bayar');

            if ($metode_bayar === 'Tunai') {
                // Tunai langsung mengubah status menjadi 'Diproses'
                $db->query("UPDATE pesanan SET status_pesanan = 'Diproses' WHERE id_pesanan = ? AND id_user = ?", [$id_pesanan, $id_user]);
                session()->setFlashdata('success', 'Konfirmasi berhasil! Silakan bayar tunai saat mengambil kue.');
                return redirect()->to(base_url('tracking'));
            } 
            
            if ($metode_bayar === 'QRIS') {
                $order = $db->query(
                    "SELECT id_pesanan FROM pesanan WHERE id_pesanan = ? AND id_user = ? AND status_pesanan = 'Menunggu Pembayaran'",
                    [$id_pesanan, $id_user]
                )->getRowArray();

                if (!$order) {
                    session()->setFlashdata('error', 'Pesanan tidak ditemukan atau tidak dapat menerima pembayaran.');
                    return redirect()->back();
                }

                $fileBukti = $this->request->getFile('bukti_transfer');

                if ($this->isSafeImageUpload($fileBukti)) {
                    $nama_file_baru = $this->newImageName($fileBukti);
                    if (!NeonStorage::storeUpload($fileBukti, 'NEON_BUCKET_RECEIPTS', ROOTPATH . 'public/assets/bukti/', $nama_file_baru)) {
                        session()->setFlashdata('error', 'Bukti pembayaran gagal disimpan. Silakan coba kembali.');
                        return redirect()->back();
                    }

                        // Ambil catatan kustom lama agar tidak tertimpa hancur
                        $cek_catatan = $db->query("SELECT catatan_kustom FROM detail_pesanan WHERE id_pesanan = ?", [$id_pesanan])->getRowArray();
                        $catatan_lama = $cek_catatan ? $cek_catatan['catatan_kustom'] : '';
                        $catatan_baru = $catatan_lama . " | [BUKTI_TF: " . $nama_file_baru . "]";

                        // Update data transaksi
                        $db->query("UPDATE detail_pesanan SET catatan_kustom = ? WHERE id_pesanan = ?", [$catatan_baru, $id_pesanan]);
                        $db->query("UPDATE pesanan SET status_pesanan = 'Diproses' WHERE id_pesanan = ? AND id_user = ?", [$id_pesanan, $id_user]);

                        session()->setFlashdata('success', 'Bukti transfer berhasil diunggah! Status pesanan kini Diproses.');
                        return redirect()->to(base_url('tracking'));
                } else {
                    session()->setFlashdata('error', 'Unggah foto bukti pembayaran JPG, PNG, atau WebP yang valid, maksimal 5 MB.');
                }
            }
            return redirect()->back();
        }

        // AMBIL DATA RIWAYAT UNTUK DITAMPILKAN (GET)
        $query_riwayat = $db->query("SELECT p.*, dp.jumlah, dp.catatan_kustom, k.nama_kue, k.jenis_produk 
            FROM pesanan p
            JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
            JOIN katalog k ON dp.id_kue = k.id_kue
            WHERE p.id_user = ?
            ORDER BY p.tanggal_pesan DESC", [$id_user])->getResultArray();

        return view('tracking', ['query_riwayat' => $query_riwayat]);
    }

    private function isSafeImageUpload($file): bool
    {
        if (!$file || !$file->isValid() || $file->hasMoved() || $file->getSize() > 5 * 1024 * 1024) {
            return false;
        }

        $imageInfo = @getimagesize($file->getTempName());
        $mime = $imageInfo['mime'] ?? '';

        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true);
    }

    private function newImageName($file): string
    {
        $imageInfo = @getimagesize($file->getTempName());
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        return bin2hex(random_bytes(16)) . '.' . $extensions[$imageInfo['mime']];
    }
}
