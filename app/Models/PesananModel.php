<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table            = 'pesanan';
    protected $primaryKey       = 'id_pesanan';
    protected $allowedFields    = ['nomor_nota', 'id_user', 'tanggal_pesan', 'tanggal_pengambilan', 'total_bayar', 'status_pesanan'];

    public function getPesananMasuk()
    {
        return $this->db->table($this->table . ' p')
            ->select('p.*, u.nama_lengkap, dp.jumlah, dp.catatan_kustom, k.nama_kue, k.jenis_produk')
            ->join('users u', 'p.id_user = u.id_user')
            ->join('detail_pesanan dp', 'p.id_pesanan = dp.id_pesanan')
            ->join('katalog k', 'dp.id_kue = k.id_kue')
            ->orderBy('p.tanggal_pesan', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getRiwayatUser($id_user)
    {
        return $this->db->query("SELECT p.*, dp.jumlah, dp.catatan_kustom, k.nama_kue, k.jenis_produk 
            FROM pesanan p
            JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
            JOIN katalog k ON dp.id_kue = k.id_kue
            WHERE p.id_user = ?
            ORDER BY p.tanggal_pesan DESC", [$id_user])->getResultArray();
    }

    public function hitungSlotTerisi($tanggal_pengambilan)
    {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM pesanan 
            INNER JOIN detail_pesanan ON pesanan.id_pesanan = detail_pesanan.id_pesanan
            INNER JOIN katalog ON detail_pesanan.id_kue = katalog.id_kue
            WHERE pesanan.tanggal_pengambilan = ? AND katalog.jenis_produk = 'po'", [$tanggal_pengambilan])->getRowArray();
            
        return $query ? $query['total'] : 0;
    }

    /**
     * Mengambil Angka Statistik Dashboard Utama Berdasarkan Filter Waktu
     */
    public function getStatistikDashboard($filter = 'semua')
    {
        $where_pendapatan = "status_pesanan = 'Selesai'";

        if ($filter == 'hari_ini') {
            $where_pendapatan .= " AND tanggal_pesan >= CURRENT_DATE AND tanggal_pesan < CURRENT_DATE + INTERVAL '1 day'";
        } elseif ($filter == '1_minggu') {
            $where_pendapatan .= " AND tanggal_pesan >= CURRENT_TIMESTAMP - INTERVAL '1 week'";
        } elseif ($filter == '1_bulan') {
            $where_pendapatan .= " AND tanggal_pesan >= CURRENT_TIMESTAMP - INTERVAL '1 month'";
        } elseif ($filter == '1_tahun') {
            $where_pendapatan .= " AND tanggal_pesan >= CURRENT_TIMESTAMP - INTERVAL '1 year'";
        }

        // 1. Ambil Pendapatan & Total Pesanan Selesai
        $res = $this->db->query("SELECT SUM(total_bayar) AS total, COUNT(*) AS total_selesai FROM pesanan WHERE $where_pendapatan")->getRowArray();

        // 2. Hitung Status Lainnya secara cepat
        $total_nota    = $this->countAllResults();
        $total_pending = $this->where('status_pesanan', 'Menunggu Harga')->countAllResults();
        $total_waiting = $this->where('status_pesanan', 'Menunggu Pembayaran')->countAllResults();

        return [
            'total_pendapatan' => $res['total'] ?? 0,
            'total_selesai'    => $res['total_selesai'] ?? 0,
            'total_nota'       => $total_nota,
            'total_pending'    => $total_pending,
            'total_waiting'    => $total_waiting
        ];
    }

    /**
     * Ambil 5 aktivitas transaksi paling baru + JOIN User
     */
    public function getAktivitasTerbaru()
    {
        return $this->select('pesanan.*, users.nama_lengkap')
                    ->join('users', 'pesanan.id_user = users.id_user', 'left')
                    ->orderBy('pesanan.id_pesanan', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
    }

    /**
     * Ambil Data Omzet Mingguan untuk Grafik Batang Chart.js
     */
    public function getGrafikMingguan()
    {
        return $this->db->query("SELECT EXTRACT(WEEK FROM tanggal_pesan)::INTEGER AS minggu, SUM(total_bayar) AS total 
            FROM pesanan 
            WHERE status_pesanan = 'Selesai' AND EXTRACT(YEAR FROM tanggal_pesan) = EXTRACT(YEAR FROM CURRENT_DATE)
            GROUP BY EXTRACT(WEEK FROM tanggal_pesan)
            ORDER BY minggu ASC")->getResultArray();
    }

    /**
     * Ambil Data Kategori Terpopuler untuk Grafik Lingkaran Chart.js
     */
    public function getGrafikKategoriPie()
    {
        return $this->db->query("SELECT k.kategori, SUM(dp.jumlah) AS jumlah
            FROM detail_pesanan dp
            INNER JOIN katalog k ON k.id_kue = dp.id_kue
            GROUP BY k.kategori
            ORDER BY k.kategori")->getResultArray();
    }
}
