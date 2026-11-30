<!DOCTYPE html>
<html>
    <head>
        <title>Kelola Katalog - Admin</title>
        <style {csp-style-nonce}>
            body { font-family: Arial, sans-serif; margin: 0; background-color: #fcf6f7; display: flex; overflow-x: hidden; } 
            .sidebar { width: 250px; background: #3a3032; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; transition: all 0.3s ease; position: relative; } 
            .sidebar h3 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #544648; padding-bottom: 10px; color: #ffccd5; white-space: nowrap; overflow: hidden; } 
            .sidebar a { display: block; color: #e0d5d6; padding: 12px; text-decoration: none; margin-bottom: 5px; border-radius: 6px; transition: 0.2s; white-space: nowrap; overflow: hidden; } 
            .sidebar a:hover { background: #544648; color: white; } 
            .sidebar a.active { background: #ff8da1; color: white; font-weight: bold; } 
            .sidebar.tutup { width: 0px; padding: 0px; overflow: hidden; }
            .content { flex-grow: 1; padding: 30px; transition: all 0.3s ease; width: 100%; box-sizing: border-box; } 
            .btn-toggle { background: #3a3032; color: white; border: none; padding: 10px 15px; font-size: 1.2em; border-radius: 6px; cursor: pointer; margin-right: 15px; transition: 0.2s; display: flex; align-items: center; justify-content: center; }
            .btn-toggle:hover { background: #ff8da1; }
            .header-title-box { display: flex; align-items: center; margin-bottom: 25px; }
            .header-title-box h2 { margin: 0; }
            .form-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-top: 4px solid #ff8da1; margin-bottom: 30px; } 
            table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-radius: 12px; overflow: hidden; } 
            th, td { border: 1px solid #f5eaec; padding: 12px; text-align: left; } 
            th { background-color: #544648; color: white; } 
            .btn-add { background: #ff8da1; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; } 
            .btn-update { background: #4a90e2; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; } 
            .btn-edit { background: #f5a623; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9em; margin-right: 5px; } 
            .btn-delete { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9em; } 
            .notice-backdrop { position: fixed; inset: 0; z-index: 9999; display: grid; place-items: center; padding: 20px; background: rgba(35, 25, 28, 0.48); backdrop-filter: blur(3px); animation: noticeFadeIn 0.18s ease-out; }
            .notice-card { width: min(100%, 420px); box-sizing: border-box; padding: 30px 28px 24px; border-radius: 18px; background: #fff; box-shadow: 0 22px 70px rgba(30, 15, 20, 0.28); text-align: center; animation: noticePopIn 0.22s ease-out; }
            .notice-icon { display: grid; place-items: center; width: 58px; height: 58px; margin: 0 auto 15px; border-radius: 50%; font-size: 28px; font-weight: 700; }
            .notice-card.success .notice-icon { color: #18764b; background: #e3f5eb; }
            .notice-card.error .notice-icon { color: #a74438; background: #fff0ed; }
            .notice-card h3 { margin: 0 0 10px; color: #34292c; font-size: 21px; }
            .notice-card p { margin: 0; color: #6c6063; line-height: 1.55; overflow-wrap: anywhere; }
            .notice-close { margin-top: 22px; min-width: 115px; padding: 10px 20px; border: 0; border-radius: 9px; background: #e8798d; color: white; font-size: 15px; font-weight: 700; cursor: pointer; }
            .notice-close:hover { background: #d9667b; }
            .notice-dismiss { position: absolute; top: 12px; right: 14px; border: 0; background: transparent; color: #8c7e82; font-size: 24px; cursor: pointer; }
            .notice-content { position: relative; }
            @keyframes noticeFadeIn { from { opacity: 0; } to { opacity: 1; } }
            @keyframes noticePopIn { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
            @media (prefers-reduced-motion: reduce) { .notice-backdrop, .notice-card { animation: none; } }
        </style>
    </head>
    <body>

        <?php
            $noticeSuccess = session()->getFlashdata('pesan');
            $noticeError = session()->getFlashdata('error');
            $noticeText = $noticeError ?: $noticeSuccess;
            $noticeType = $noticeError ? 'error' : 'success';
        ?>
        <?php if ($noticeText) : ?>
            <div class="notice-backdrop" id="catalogNotice" role="presentation">
                <section class="notice-card <?= esc($noticeType); ?>" role="dialog" aria-modal="true" aria-labelledby="catalogNoticeTitle" aria-describedby="catalogNoticeText">
                    <div class="notice-content">
                        <button class="notice-dismiss" type="button" aria-label="Tutup notifikasi" data-close-catalog-notice>&times;</button>
                        <div class="notice-icon" aria-hidden="true"><?= $noticeError ? '!' : '&#10003;'; ?></div>
                        <h3 id="catalogNoticeTitle"><?= $noticeError ? 'Periksa kembali' : 'Berhasil'; ?></h3>
                        <p id="catalogNoticeText"><?= esc($noticeText); ?></p>
                        <button class="notice-close" type="button" data-close-catalog-notice>Mengerti</button>
                    </div>
                </section>
            </div>
            <script {csp-script-nonce}>
                const catalogNotice = document.getElementById('catalogNotice');
                catalogNotice?.addEventListener('click', function (event) {
                    if (event.target === catalogNotice) catalogNotice.remove();
                });
                document.querySelectorAll('[data-close-catalog-notice]').forEach(function (button) {
                    button.addEventListener('click', function () { catalogNotice?.remove(); });
                });
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') catalogNotice?.remove();
                });
                document.querySelector('.notice-close').focus();
            </script>
        <?php endif; ?>

        <div class="sidebar" id="mySidebar">
            <h3>Admin</h3>
            <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('admin/katalog'); ?>" class="active">Kelola Katalog</a>
            <a href="<?= base_url('admin/slot'); ?>">Pengaturan Kuota</a>
            <a href="<?= base_url('admin/pesanan'); ?>">Pesanan Masuk</a>
            <form method="POST" action="<?= base_url('logout'); ?>" style="margin-top:50px;"><?= csrf_field(); ?><button type="submit" style="color:#e74c3c; border:0; background:transparent; cursor:pointer;">Logout</button></form>
        </div>

        <div class="content">
            <div class="header-title-box">
                <button class="btn-toggle" data-toggle-sidebar>☰</button>
                <h2>Manajemen Katalog Produk Kue</h2>
            </div>

            <!-- Mapping Variabel Berdasarkan Status Mode Edit Form -->
            <?php 
                $id_edit        = $mode_edit ? $data_edit['id_kue'] : '';
                $nama_edit      = $mode_edit ? $data_edit['nama_kue'] : '';
                $kategori_edit  = $mode_edit ? $data_edit['kategori'] : '';
                $harga_min_edit = $mode_edit ? $data_edit['harga_min'] : 0;
                $harga_max_edit = $mode_edit ? $data_edit['harga_max'] : 0;
                $stok_edit      = $mode_edit ? $data_edit['stok'] : 0;
                $jenis_edit     = $mode_edit ? $data_edit['jenis_produk'] : 'po';
                
                // Menentukan Endpoint URL Form Action secara dinamis
                $actionUrl = $mode_edit ? base_url('admin/katalog/update') : base_url('admin/katalog/tambah');
            ?>

            <div class="form-box">
                <h3><?= $mode_edit ? 'Edit Menu Kue' : 'Tambah Menu Kue Baru'; ?></h3>
                <form method="POST" action="<?= esc($actionUrl, 'attr'); ?>" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_kue" value="<?= (int) $id_edit; ?>">

                    <table style="box-shadow: none; width: 100%;">
                        <tr>
                            <td>Nama Kue:</td>
                            <td><input type="text" name="nama_kue" value="<?= esc($nama_edit, 'attr'); ?>" required style="width:90%; padding:6px;"></td>
                        </tr>
                        <tr>
                            <td>Kategori:</td>
                            <td>
                                <select name="kategori" style="width:92%; padding:6px;">
                                    <option value="Kustom Cake" <?= ($kategori_edit == 'Kustom Cake') ? 'selected' : ''; ?>>Kustom Cake</option>
                                    <option value="Hampers" <?= ($kategori_edit == 'Hampers') ? 'selected' : ''; ?>>Hampers</option>
                                    <option value="Kue Kering" <?= ($kategori_edit == 'Kue Kering') ? 'selected' : ''; ?>>Kue Kering</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Harga Minimal (Rp):</td>
                            <td><input type="text" name="harga_min" inputmode="numeric" maxlength="15" placeholder="Contoh: 50.000" value="<?= number_format((int) $harga_min_edit, 0, ',', '.'); ?>" required style="width:90%; padding:6px;"></td>
                        </tr>
                        <tr>
                            <td>Harga Maksimal (Rp):</td>
                            <td><input type="text" name="harga_max" inputmode="numeric" maxlength="15" placeholder="Contoh: 75.000" value="<?= number_format((int) $harga_max_edit, 0, ',', '.'); ?>" required style="width:90%; padding:6px;"></td>
                        </tr>
                        <tr>
                            <td>Jumlah Stok:</td>
                            <td><input type="number" name="stok" value="<?= (int)$stok_edit; ?>" required style="width:90%; padding:6px;"></td>
                        </tr>
                        <tr>
                            <td>Jenis Layanan Produk:</td>
                            <td>
                                <input type="radio" name="jenis_produk" value="po" <?= ($jenis_edit == 'po') ? 'checked' : ''; ?>> Pre-Order (PO) &nbsp;
                                <input type="radio" name="jenis_produk" value="ready" <?= ($jenis_edit == 'ready') ? 'checked' : ''; ?>> Ready Stock
                            </td>
                        </tr>
                        <tr>
                            <td>Foto Kue (Gambar):</td>
                            <td>
                                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" <?= $mode_edit ? '' : 'required'; ?>><br>
                                <small>Format JPG, PNG, atau WebP; ukuran maksimal 5 MB.</small>
                                <?php if($mode_edit) echo "<small style='color:red;'>*Biarkan kosong jika tidak ingin mengubah gambar utama produk.</small>"; ?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <?php if ($mode_edit) { ?>
                                    <button type="submit" class="btn-update">Simpan Perubahan Data</button>
                                    <a href="<?= base_url('admin/katalog'); ?>" style="margin-left:10px; color:#7f8c8d; text-decoration:none;">Batal</a>
                                <?php } else { ?>
                                    <button type="submit" class="btn-add">Simpan Menu Baru</button>
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>

            <h3>Daftar Menu Kue</h3>
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Kue</th>
                        <th>Kategori</th>
                        <th>Kisaran Harga</th>
                        <th>Stok</th>
                        <th>Jenis Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($katalog) > 0): ?>
                        <?php foreach ($katalog as $row): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['foto'])): ?>
                                        <img src="<?= esc(\App\Libraries\NeonStorage::productImageUrl($row['foto']), 'attr'); ?>" width="70" height="50" style="object-fit:cover; border-radius:4px;">
                                    <?php else: ?>
                                        <span style="font-size: 0.8em; color:#7f8c8d;">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><b><?= esc($row['nama_kue']); ?></b></td>
                                <td><?= esc($row['kategori']); ?></td>
                                <td>
                                    Rp <?= number_format($row['harga_min'] ?? 0, 0, ',', '.'); ?> - 
                                    Rp <?= number_format($row['harga_max'] ?? 0, 0, ',', '.'); ?>
                                </td>
                                <td><?= (int) ($row['stok'] ?? 0); ?> pcs</td>
                                <td>
                                    <span style="padding:4px 8px; border-radius:4px; font-size:0.85em; font-weight:bold; color:white; background-color: <?= ($row['jenis_produk'] == 'ready') ? '#2ecc71' : '#3498db'; ?>;">
                                        <?= esc(strtoupper($row['jenis_produk'] ?? 'PO')); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= esc(base_url('admin/katalog?edit=' . (int) $row['id_kue']), 'attr'); ?>" class="btn-edit">Edit</a>
                                    <form method="POST" action="<?= esc(base_url('admin/katalog/hapus/' . (int) $row['id_kue']), 'attr'); ?>" style="display:inline;" data-confirm-message="Apakah saya yakin ingin menghapus produk ini secara permanen?"><?= csrf_field(); ?><button type="submit" class="btn-delete">Hapus</button></form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan='7' style='text-align:center; color:#7f8c8d; padding:20px;'>Belum ada data kue di dalam katalog.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <script {csp-script-nonce}>
            document.querySelector('[data-toggle-sidebar]')?.addEventListener('click', function () {
                document.getElementById('mySidebar').classList.toggle('tutup');
            });
            document.querySelectorAll('[data-confirm-message]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!window.confirm(form.dataset.confirmMessage)) event.preventDefault();
                });
            });
        </script>
    </body>
</html>
