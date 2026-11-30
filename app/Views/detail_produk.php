<!DOCTYPE html>
<html>
    <head>
        <title>Detail <?= esc($data_kue['nama_kue']); ?> - Mam Oppy Ossy Cake</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style {csp-style-nonce}>
            body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #fff5f7; color: #3a3032; }
            .container-detail { max-width: 1000px; margin: 40px auto; background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 12px rgba(255, 141, 161, 0.12); box-sizing: border-box; }
            
            .wrapper-produk { display: flex; gap: 40px; align-items: flex-start; }
            .foto-produk { flex: 1; max-width: 450px; }
            .foto-produk img { width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
            
            .info-produk { flex: 1; }
            .info-produk h2 { margin-top: 0; color: #2c3e50; font-size: 2em; }
            
            .harga-tag { font-size: 1.4em; color: #c44d61; font-weight: bold; margin: 15px 0; }
            .deskripsi-teks { font-size: 1.05em; line-height: 1.6; color: #555; margin-bottom: 25px; text-align: justify; }
            
            .btn-pesan { background: #ff8da1; color: white; border: none; padding: 14px 30px; border-radius: 25px; cursor: pointer; font-size: 1.1em; font-weight: bold; text-decoration: none; display: inline-block; transition: 0.3s; box-shadow: 0 4px 10px rgba(255, 141, 161, 0.3); }
            .btn-pesan:hover { background: #f0788c; transform: translateY(-2px); }
            
            .link-kembali { text-decoration: none; color: #7f8c8d; font-weight: bold; font-size: 0.9em; display: inline-block; margin-bottom: 20px; }
            .link-kembali:hover { color: #f0788c; }

            @media (max-width: 768px) {
                .wrapper-produk { flex-direction: column; }
                .foto-produk { max-width: 100%; }
            }
        </style>
    </head>
    <body>

        <div class="container-detail">
            <a href="<?= base_url('katalog'); ?>" class="link-kembali">⬅ Kembali ke Katalog</a>
            
            <div class="wrapper-produk">
                <!-- Sisi Kiri: Foto Produk -->
                <div class="foto-produk">
                    <img src="<?= esc(\App\Libraries\NeonStorage::productImageUrl($data_kue['foto']), 'attr'); ?>" alt="<?= esc($data_kue['nama_kue'], 'attr'); ?>">
                </div>
                
                <!-- Sisi Kanan: Keterangan Produk -->
                <div class="info-produk">
                    <h2><?= esc($data_kue['nama_kue']); ?></h2>
                    
                    <div class="harga-tag">
                        <?php if ($data_kue['jenis_produk'] == 'po'): ?>
                            Kisaran Harga: Rp <?= number_format($data_kue['harga_min'], 0, ',', '.'); ?> - Rp <?= number_format($data_kue['harga_max'], 0, ',', '.'); ?>
                        <?php else: ?>
                            Harga: Rp <?= number_format($data_kue['harga_min'], 0, ',', '.'); ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Keterangan Berbentuk Paragraf Lengkap -->
                    <div class="deskripsi-teks">
                        Kue varian <?= esc($data_kue['nama_kue']); ?> ini termasuk ke dalam kategori <?= esc($data_kue['kategori']); ?> yang dibuat menggunakan bahan-bahan berkualitas tinggi seperti <?= esc($data_kue['bahan']); ?> tanpa pengawet buatan. Memiliki ukuran standard <?= esc($data_kue['ukuran']); ?>, kue ini sangat cocok dihidangkan untuk memeriahkan momen spesial Anda seperti <?= esc($data_kue['cocok_acara']); ?>. Produk ini disediakan dengan sistem layanan <?= ($data_kue['jenis_produk'] == 'po') ? 'Pre-Order melalui kustomisasi desain' : 'Ready Stock siap ambil harian'; ?>.
                    </div>
                    
                    <!-- Tombol Pesan Sekarang Di Bawah Keterangan -->
                    <a href="<?= esc(base_url('proses_cek_pesan/' . (int) $data_kue['id_kue']), 'attr'); ?>" class="btn-pesan">Pesan Sekarang</a>
                </div>
            </div>
        </div>

    </body>
</html>
