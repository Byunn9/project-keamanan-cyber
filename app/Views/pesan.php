<!DOCTYPE html>
<html>
    <head>
        <title>Formulir Pemesanan - Mam Oppy Ossy</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #fff5f7; color: #3a3032; }
            .box-pesan { background: #ffffff; padding: 25px; border: 1px solid #ffe3e8; border-radius: 12px; max-width: 550px; margin: 30px auto; box-shadow: 0 4px 12px rgba(255, 141, 161, 0.12); box-sizing: border-box; }
            
            .banner-ambil { background: #fff9e6; border: 1px solid #ffe0b2; color: #b78103; padding: 12px; border-radius: 6px; font-size: 0.9em; font-weight: bold; margin-bottom: 20px; text-align: center; }
            .nama-kue-pilihan { background: #fff0f2; padding: 12px; border-radius: 6px; font-weight: bold; color: #c44d61; margin-bottom: 15px; border-left: 4px solid #ff8da1; }

            label { font-weight: bold; font-size: 0.95em; color: #2c3e50; display: block; margin-top: 15px; }
            input[type="number"], input[type="date"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ffccd5; border-radius: 6px; box-sizing: border-box; margin-top: 5px; margin-bottom: 5px; background-color: #fffcfd; font-size: 0.95em; } 
            input:focus, select:focus, textarea:focus { border-color: #ff8da1; outline: none; background-color: #ffffff; }
            small { color: #7f8c8d; display: block; margin-bottom: 15px; font-size: 0.85em; }
            
            .btn-checkout { background: #ff8da1; color: white; border: none; padding: 12px 20px; border-radius: 25px; cursor: pointer; width: 100%; font-size: 1.05em; font-weight: bold; transition: 0.3s; margin-top: 15px; }
            .btn-checkout:hover { background: #f0788c; }
            
            .link-kembali { text-decoration: none; color: #7f8c8d; font-weight: bold; font-size: 0.9em; }
            .link-kembali:hover { color: #ff8da1; }
        </style>
    </head>
    <body>

        <div class="box-pesan">
            <a href="<?= esc(base_url('detail_produk/' . (int) $id_kue), 'attr'); ?>" class="link-kembali">⬅ Kembali ke Detail Produk</a>
            <h2 style="color: #2c3e50; margin-top: 15px; margin-bottom: 5px;">Formulir Pemesanan</h2>
            <div class="nama-kue-pilihan">Kue yang dipesan: <?= esc($data_kue['nama_kue']); ?></div>
            <hr style="border: 0; border-top: 1px solid #ffe3e8; margin-bottom: 20px;">

            <?php if (session()->getFlashdata('error')): ?>
                <script>alert(<?= json_encode((string) session()->getFlashdata('error'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);</script>
            <?php endif; ?>

            <div class="banner-ambil">
                PERHATIAN: Pengambilan produk dilakukan secara mandiri langsung di toko. Kami tidak menyediakan layanan pengantaran.
            </div>

            <form method="POST" action="<?= esc(base_url('pesan/' . (int) $id_kue), 'attr'); ?>">
                <?= csrf_field(); ?>
                <label for="jumlah">Jumlah Pembelian:</label>
                <input type="number" id="jumlah" name="jumlah" min="1" value="1" required>
                <?php if ($data_kue['jenis_produk'] == 'ready'): ?>
                    <small>*Stok tersedia saat ini: <?= (int) $data_kue['stok']; ?> buah.</small>
                <?php else: ?>
                    <small>*Harga akhir disesuaikan kembali berdasarkan tingkat kerumitan request kustom Anda.</small>
                <?php endif; ?>

                <?php if ($data_kue['kategori'] == 'Kustom Cake' && $data_kue['nama_kue'] != 'Bento Cake' && $data_kue['nama_kue'] != 'Mini Cake'): ?>
                    <label for="base_cake">Pilih Varian Base Cake:</label>
                    <select id="base_cake" name="base_cake" required>
                        <option value="">-- Silakan Pilih Base Cake --</option>
                        <option value="Vanilla">Vanilla</option>
                        <option value="Coklat">Coklat</option>
                        <option value="Blackforest">Blackforest</option>
                        <option value="Pandan">Pandan</option>
                        <option value="Rainbow Cake">Rainbow Cake</option>
                        <option value="Red Velvet">Red Velvet</option>
                        <option value="Tiramissu">Tiramissu</option>
                        <option value="Cheesecake">Cheesecake</option>
                    </select>
                    <small>*Wajib memilih salah satu cita rasa dasar kue kustom.</small>
                <?php endif; ?>

                <label for="tanggal_ambil">Tanggal Rencana Pengambilan Kue:</label>
                <input type="date" id="tanggal_ambil" name="tanggal_ambil" min="<?= date('Y-m-d'); ?>" required>
                <small>*Sistem secara otomatis mengunci jika kuota harian produksi toko telah penuh.</small>

                <label for="catatan_kustom">Catatan Tambahan Kustomisasi:</label>
                <textarea id="catatan_kustom" name="catatan_kustom" rows="4" placeholder="Tuliskan detail tulisan ucapan, dominasi warna dekorasi, atau pesan instruksi lainnya di sini secara jelas."></textarea>

                <button type="submit" class="btn-checkout">Konfirmasi & Kirim Pesanan</button>
            </form>
        </div>
    </body>
</html>
