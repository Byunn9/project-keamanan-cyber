<?php

namespace App\Controllers;

use App\Libraries\NeonStorage;
use App\Models\SlotModel;
use App\Models\PesananModel;
use App\Models\KatalogModel;

class Admin extends BaseController
{
    protected $slotModel;
    protected $pesananModel;
    protected $katalogModel;

    public function __construct()
    {
        $this->slotModel = new SlotModel();
        $this->pesananModel = new PesananModel();
        $this->katalogModel = new KatalogModel();
    }

    public function index()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $filter = $this->request->getGet('filter') ?? 'semua';
        $statistik = $this->pesananModel->getStatistikDashboard($filter);
        $total_katalog = $this->katalogModel->countAllResults();

        $label_minggu = [];
        $data_jual_minggu = [];
        $grafik_batang = $this->pesananModel->getGrafikMingguan();
        foreach ($grafik_batang as $gb) {
            $label_minggu[] = "Minggu ke-" . $gb['minggu'];
            $data_jual_minggu[] = $gb['total'];
        }

        $label_kategori = [];
        $data_kategori_hitung = [];
        $grafik_pie = $this->pesananModel->getGrafikKategoriPie();
        foreach ($grafik_pie as $gp) {
            if (!empty($gp['kategori'])) {
                $label_kategori[] = $gp['kategori'];
                $data_kategori_hitung[] = $gp['jumlah'];
            }
        }

        $data = [
            'filter'               => $filter,
            'total_pendapatan'     => $statistik['total_pendapatan'],
            'total_selesai'        => $statistik['total_selesai'],
            'total_nota'           => $statistik['total_nota'],
            'total_katalog'        => $total_katalog,
            'total_pending'        => $statistik['total_pending'],
            'total_waiting'        => $statistik['total_waiting'],
            'pesanan_terbaru'      => $this->pesananModel->getAktivitasTerbaru(),
            'label_minggu'         => $label_minggu,
            'data_jual_minggu'     => $data_jual_minggu,
            'label_kategori'       => $label_kategori,
            'data_kategori_hitung' => $data_kategori_hitung
        ];

        return view('admin/dashboard', $data);
    }

    /**
     * Tampil Katalog Halaman Admin & Handler Mode Edit
     */
    public function katalog()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $id_edit = $this->request->getGet('edit');
        $mode_edit = false;
        $data_edit = null;

        if ($id_edit) {
            $data_edit = $this->katalogModel->find($id_edit);
            if ($data_edit) {
                $mode_edit = true;
            }
        }

        $data = [
            'katalog'   => $this->katalogModel->orderBy('id_kue', 'DESC')->findAll(),
            'mode_edit' => $mode_edit,
            'data_edit' => $data_edit
        ];

        return view('admin/katalog', $data);
    }

    /**
     * Proses Tambah Data Baru (Create)
     */
    public function katalogTambah()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $hargaMin = $this->parseRupiah((string) $this->request->getPost('harga_min'));
        $hargaMax = $this->parseRupiah((string) $this->request->getPost('harga_max'));
        if ($hargaMin === null || $hargaMax === null || $hargaMin > $hargaMax) {
            session()->setFlashdata('error', 'Kisaran harga tidak valid. Gunakan angka, misalnya 50.000, dan pastikan harga minimal tidak melebihi harga maksimal.');
            return redirect()->back()->withInput();
        }

        $fileFoto = $this->request->getFile('foto');
        
        if (!$this->isSafeImageUpload($fileFoto)) {
            session()->setFlashdata('error', 'Foto produk wajib berupa JPG, PNG, atau WebP yang valid, maksimal 5 MB.');
            return redirect()->back()->withInput();
        }

        $namaFotoBaru = $this->newImageName($fileFoto);
        if (!NeonStorage::storeUpload($fileFoto, 'NEON_BUCKET_CATALOG', FCPATH . 'assets/images/', $namaFotoBaru)) {
            session()->setFlashdata('error', 'Foto produk gagal disimpan. Silakan coba kembali.');
            return redirect()->back()->withInput();
        }

            $this->katalogModel->save([
                'nama_kue'     => $this->request->getPost('nama_kue'),
                'kategori'     => $this->request->getPost('kategori'),
                'harga_min'    => $hargaMin,
                'harga_max'    => $hargaMax,
                'stok'         => (int)$this->request->getPost('stok'),
                'jenis_produk' => $this->request->getPost('jenis_produk'),
                'foto'         => $namaFotoBaru
            ]);

            session()->setFlashdata('pesan', 'Menu kue berhasil ditambahkan!');
        return redirect()->to(base_url('admin/katalog'));
    }

    /**
     * Proses Perubahan Data & Gambar Baru (Update)
     */
    public function katalogUpdate()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $id_kue = $this->request->getPost('id_kue');
        $dataLama = $this->katalogModel->find($id_kue);

        if (!$dataLama) {
            session()->setFlashdata('error', 'Data tidak ditemukan!');
            return redirect()->to(base_url('admin/katalog'));
        }

        $hargaMin = $this->parseRupiah((string) $this->request->getPost('harga_min'));
        $hargaMax = $this->parseRupiah((string) $this->request->getPost('harga_max'));
        if ($hargaMin === null || $hargaMax === null || $hargaMin > $hargaMax) {
            session()->setFlashdata('error', 'Kisaran harga tidak valid. Gunakan angka, misalnya 50.000, dan pastikan harga minimal tidak melebihi harga maksimal.');
            return redirect()->back()->withInput();
        }

        $dataUpdate = [
            'id_kue'       => $id_kue,
            'nama_kue'     => $this->request->getPost('nama_kue'),
            'kategori'     => $this->request->getPost('kategori'),
            'harga_min'    => $hargaMin,
            'harga_max'    => $hargaMax,
            'stok'         => (int)$this->request->getPost('stok'),
            'jenis_produk' => $this->request->getPost('jenis_produk'),
        ];

        $fileFoto = $this->request->getFile('foto');
        
        if ($fileFoto && $fileFoto->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$this->isSafeImageUpload($fileFoto)) {
                session()->setFlashdata('error', 'Foto produk harus JPG, PNG, atau WebP yang valid, maksimal 5 MB.');
                return redirect()->back()->withInput();
            }

            $namaFotoBaru = $this->newImageName($fileFoto);
            if (!NeonStorage::storeUpload($fileFoto, 'NEON_BUCKET_CATALOG', FCPATH . 'assets/images/', $namaFotoBaru)) {
                session()->setFlashdata('error', 'Foto produk gagal disimpan. Silakan coba kembali.');
                return redirect()->back()->withInput();
            }

            // Hapus berkas fisik foto lama jika ada di server
            if (!empty($dataLama['foto'])) {
                NeonStorage::delete('NEON_BUCKET_CATALOG', $dataLama['foto'], FCPATH . 'assets/images/' . basename($dataLama['foto']));
            }

            $dataUpdate['foto'] = $namaFotoBaru;
        }

        $this->katalogModel->save($dataUpdate);
        session()->setFlashdata('pesan', 'Menu kue berhasil diperbarui!');
        
        return redirect()->to(base_url('admin/katalog'));
    }

    /**
     * Proses Hapus Data & Berkas Gambar Permanen (Delete)
     */
    public function katalogHapus($id)
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $dataKue = $this->katalogModel->find($id);

        if ($dataKue) {
            if (!empty($dataKue['foto'])) {
                NeonStorage::delete('NEON_BUCKET_CATALOG', $dataKue['foto'], FCPATH . 'assets/images/' . basename($dataKue['foto']));
            }
            $this->katalogModel->delete($id);
            session()->setFlashdata('pesan', 'Menu kue berhasil dihapus!');
        }

        return redirect()->to(base_url('admin/katalog'));
    }

    /**
     * Menampilkan Halaman List Pesanan Masuk
     */
    public function pesanan()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $data = [
            'pesanan_masuk' => $this->pesananModel->getPesananMasuk()
        ];

        return view('admin/pesanan', $data);
    }

    /** Show a payment receipt only to an authenticated administrator. */
    public function lihatBukti(string $filename)
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $filename = basename($filename);
        if (!preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/i', $filename)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $privateUrl = NeonStorage::privateDownloadUrl($filename);
        if ($privateUrl !== null) {
            return redirect()->to($privateUrl);
        }

        $localPath = ROOTPATH . 'public/assets/bukti/' . $filename;
        if (!is_file($localPath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($localPath);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($localPath));
    }

    /**
     * Memproses Penentuan Harga Pasti untuk Status 'Menunggu Harga'
     */
    public function pesananBeriHarga()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $id_pesanan  = $this->request->getPost('id_pesanan');
        $harga_pasti = $this->request->getPost('harga_pasti');

        $this->pesananModel->save([
            'id_pesanan'     => $id_pesanan,
            'total_bayar'    => (int)$harga_pasti,
            'status_pesanan' => 'Menunggu Pembayaran'
        ]);

        session()->setFlashdata('pesan', 'Harga ditentukan! Status berubah menjadi Menunggu Pembayaran.');
        return redirect()->to(base_url('admin/pesanan'));
    }

    /**
     * Memproses Perubahan Status Pesanan Melalui Tombol Aksi
     */
    public function pesananUpdateStatus()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $id_pesanan = $this->request->getPost('id_pesanan');
        $status_decode = $this->request->getPost('status_baru');
        $allowedTransitions = [
            'Diproses' => ['Siap Diambil'],
            'Siap Diambil' => ['Selesai'],
        ];
        $pesananLama = $this->pesananModel->find($id_pesanan);

        if (!$pesananLama || !in_array($status_decode, $allowedTransitions[$pesananLama['status_pesanan']] ?? [], true)) {
            session()->setFlashdata('error', 'Perubahan status pesanan tidak valid.');
            return redirect()->to(base_url('admin/pesanan'));
        }

        $this->pesananModel->save([
            'id_pesanan'     => $id_pesanan,
            'status_pesanan' => $status_decode
        ]);

        session()->setFlashdata('pesan', 'Status pesanan berhasil diperbarui menjadi ' . $status_decode . '!');
        return redirect()->to(base_url('admin/pesanan'));
    }

    /**
     * Menampilkan Halaman Utama Slot & Form Tambah/Edit
     */
    public function slot()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        // Tangkap parameter ID jika dalam mode edit
        $id_edit = $this->request->getGet('edit');
        $data_edit = null;

        if ($id_edit) {
            $data_edit = $this->slotModel->find($id_edit);
        }

        $data = [
            'daftar_slot' => $this->slotModel->orderBy('tanggal', 'ASC')->findAll(),
            'data_edit'   => $data_edit,
            'mode_edit'   => !empty($data_edit)
        ];

        return view('admin/slot', $data);
    }

    /**
     * Memproses Penyimpanan Data Baru (Create) atau Pembaruan Data (Update)
     */
    public function slotSimpan()
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $id_slot        = $this->request->getPost('id_slot');
        $tanggal        = $this->request->getPost('tanggal');
        $kuota_maksimal = $this->request->getPost('kuota_maksimal');

        // Menentukan apakah ini proses Insert atau Update
        if (!empty($id_slot)) {
            // Proses JIKA MODE UPDATE
            $this->slotModel->save([
                'id_slot'        => $id_slot,
                'tanggal'        => $tanggal,
                'kuota_maksimal' => $kuota_maksimal
            ]);
            session()->setFlashdata('pesan', 'Data kuota harian berhasil diperbarui!');
        } else {
            // Proses JIKA MODE TAMBAH BARU
            // Cek duplikasi tanggal
            $cek = $this->slotModel->cekTanggalEksis($tanggal);
            if ($cek) {
                session()->setFlashdata('error', '⚠️ Tanggal tersebut sudah ada di daftar! Gunakan tombol Edit di tabel untuk mengubahnya.');
                return redirect()->to(base_url('admin/slot'));
            }

            $this->slotModel->save([
                'tanggal'        => $tanggal,
                'kuota_maksimal' => $kuota_maksimal
            ]);
            session()->setFlashdata('pesan', 'Kuota harian baru berhasil disimpan!');
        }

        return redirect()->to(base_url('admin/slot'));
    }

    /**
     * Memproses Penghapusan Aturan Kuota (Delete)
     */
    public function slotHapus($id)
    {
        if (!session()->get('username') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $this->slotModel->delete($id);
        session()->setFlashdata('pesan', 'Aturan kuota harian berhasil dihapus!');
        return redirect()->to(base_url('admin/slot'));
    }

    /**
     * Convert Indonesian Rupiah input such as 50.000 to an integer amount.
     */
    private function parseRupiah(string $raw): ?int
    {
        $value = trim($raw);

        if ($value === '' || ! preg_match('/^(?:\d+|\d{1,3}(?:[.,]\d{3})+)$/', $value)) {
            return null;
        }

        $digits = ltrim(str_replace(['.', ','], '', $value), '0');
        $digits = $digits === '' ? '0' : $digits;

        if (strlen($digits) > 10 || (strlen($digits) === 10 && strcmp($digits, '2147483647') > 0)) {
            return null;
        }

        return (int) $digits;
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
