# Web Mam Oppy Ossy Cake

## Deskripsi Aplikasi

Mam Oppy Ossy Cake adalah aplikasi web untuk menampilkan katalog kue dan dessert, menerima pesanan pelanggan dengan produk kustom dan stok yang sudah tersedia, serta membantu admin mengelola produk dan pesanan. Pelanggan dapat melihat katalog, membuat pesanan, mengirim bukti pembayaran QRIS, dan melacak pesanan. Admin dapat mengelola data serta melihat ringkasan transaksi melalui dashboard.

## Fitur

### Fitur pelanggan

- Registrasi dan login pelanggan.
- Melihat katalog produk berdasarkan kategori.
- Melihat detail produk, harga, dan ketersediaan stok.
- Membuat pesanan.
- Mengirim bukti pembayaran melalui unggahan gambar setelah membayar dengan QRIS.
- Melacak status pesanan.

### Fitur admin

- Login admin dengan hak akses.
- Melihat ringkasan toko pada dashboard, termasuk grafik pendapatan dan kategori produk.
- Mengelola kategori dan katalog produk: menambah, melihat, mengubah, dan menghapus data.
- Mengatur kuota pesanan.
- Melihat dan mengelola pesanan masuk serta memperbarui status pesanan.

## Teknologi

- PHP 8.2 atau lebih baru.
- CodeIgniter 4.
- PostgreSQL sebagai database.
- Neon sebagai layanan database dan penyimpanan objek.
- Vercel sebagai layanan hosting.
- Composer untuk mengelola dependensi PHP.
- Git dan GitHub untuk pengelolaan source code.

## Cara instalasi dan menjalankan secara lokal

### Persyaratan

- PHP 8.2 atau lebih baru.
- Composer.
- Ekstensi PHP `intl`, `mbstring`, dan `pgsql`.
- Akses konfigurasi ke database PostgreSQL dan penyimpanan objek proyek.

### Cara instalasi dan menjalankan

1. Clone repository:

   `git clone https://github.com/Byunn9/project-keamanan-cyber.git`
   `cd project-keamanan-cyber`

2. Pasang dependensi PHP:

   `composer install`

3. Buat file konfigurasi lokal `.env` dengan menyalin file contoh env.

   Di PowerShell:
   `Copy-Item env .env`

4. Atur konfigurasi environment di .env dengan variabel berikut:

- `APP_BASE_URL`: alamat dasar aplikasi lokal.
- `CI_ENVIRONMENT`: lingkungan aplikasi, gunakan development saat pengembangan lokal.
- `DATABASE_URL`: alamat koneksi PostgreSQL.
- `AWS_ENDPOINT_URL_S3`: alamat endpoint penyimpanan objek.
- `AWS_REGION`: region penyimpanan objek.
- `AWS_ACCESS_KEY_ID`: access key untuk penyimpanan objek.
- `AWS_SECRET_ACCESS_KEY`: secret key untuk penyimpanan objek.
- `NEON_BUCKET_CATALOG`: nama bucket untuk foto katalog.
- `NEON_BUCKET_RECEIPTS`: nama bucket untuk bukti pembayaran.

Sesuaikan `APP_BASE_URL` untuk alamat lokal dan gunakan `CI_ENVIRONMENT=development` saat pengembangan.
Isi variabel koneksi database dan penyimpanan melalui sumber konfigurasi yang diizinkan.
Jangan menuliskan nilai rahasia ke README atau mengunggah file `.env` ke repository.

5. Jalankan server CodeIgniter dari folder utama proyek:

   `php spark serve`

6. Buka aplikasi di browser:

   http://localhost:8080

## URL aplikasi dan repository

- Aplikasi aktif: https://project-keamanan-cyber-1c1a.vercel.app/
- Repository: https://github.com/Byunn9/project-keamanan-cyber

## Penerapan keamanan

- Password pengguna disimpan menggunakan hashing, bukan sebagai plaintext.
- Input divalidasi sebelum diproses.
- Query database menggunakan fitur CodeIgniter untuk membantu mencegah SQL injection.
- Output data pengguna ditampilkan dengan aman untuk membantu mencegah XSS.
- Hak akses admin dan pelanggan dibatasi sesuai perannya.
- Akses ke halaman admin dan data pesanan dibatasi agar pengguna hanya dapat mengakses data yang diizinkan.
- Cookie sesi dikonfigurasi dengan atribut keamanan seperti HttpOnly dan Secure pada koneksi HTTPS.
- Formulir menggunakan perlindungan CSRF.
- Percobaan login gagal dibatasi dengan rate limiting.
- Password yang tidak memenuhi aturan kekuatan ditolak saat pendaftaran.
- Jenis dan ukuran file yang diunggah divalidasi.
- Security headers diterapkan pada aplikasi.
- Informasi koneksi database dan penyimpanan objek disimpan melalui environment variables, bukan ditulis sebagai nilai rahasia di source code.
- Dependensi PHP diperiksa menggunakan composer audit.

## Hasil self-testing

Pengujian dilakukan secara manual pada aplikasi dan melalui layanan pemeriksaan keamanan. Hasil yang diperoleh:
- SQL injection pada login: payload SQL injection ditolak dan aplikasi menampilkan pesan login gagal.
- XSS pada input produk dan parameter URL: payload uji hanya tampil sebagai teks, JavaScript tidak dijalankan.
- Kontrol akses admin: pengguna biasa yang mencoba membuka halaman admin diarahkan ke halaman login.
- Pemisahan data pengguna: dua akun pelanggan uji hanya dapat melihat data pesanan masing-masing.
- Password lemah: pendaftaran dengan password yang tidak memenuhi aturan ditolak.
- Rate limiting login: setelah lima percobaan login gagal, aplikasi meminta pengguna menunggu 15 menit sebelum mencoba kembali.
- Logout dan sesi: setelah logout, halaman admin tidak dapat dibuka tanpa login kembali. Pengaturan masa berlaku dan atribut cookie sesi juga diperiksa.
- Validasi unggahan: file dengan format yang tidak diizinkan dan file yang melebihi batas ukuran ditolak.
- HTTPS dan sertifikat: alamat aplikasi menggunakan HTTPS dan diperiksa menggunakan SSL Labs.
- Security headers: header keamanan diperiksa menggunakan Security Headers, hasil pemeriksaan terakhir mendapat nilai A+.
- Audit dependensi: composer audit dijalankan kembali setelah pembaruan CodeIgniter dan menampilkan 'No security vulnerability advisories found'.
- Pemeriksaan di repository: pemeriksaan repository dan riwayat commit tidak menemukan secret yang ter-commit.

## Ringkasan penggunaan AI Agent

ChatGPT/Codex digunakan sebagai alat bantu untuk memahami ketentuan tugas, meninjau dan memperbaiki kode, membantu mencari penyebab error, dan membantu langkah pengujian keamanan.

Contoh prompt yang digunakan:

Bantu tinjau keamanan aplikasi CodeIgniter 4 ini. Jelaskan bagian yang perlu diperbaiki dan berikan langkah pengujian manual untuk memverifikasi perbaikannya.