<!DOCTYPE html>
<html>
    <head>
        <title>Kelola Pesanan Masuk - Admin</title>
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
            table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.03); } 
            th, td { border: 1px solid #f5eaec; padding: 12px; text-align: left; font-size: 0.9em; } 
            th { background-color: #544648; color: white; } 
            .status-tunggu-harga { background: #d35400; color: white; padding: 3px 6px; border-radius: 4px; font-weight: bold; } 
            .status-tunggu-bayar { background: #e67e22; color: white; padding: 3px 6px; border-radius: 4px; font-weight: bold; } 
            .status-diproses { background: #4a90e2; color: white; padding: 3px 6px; border-radius: 4px; font-weight: bold; } 
            .status-siap { background: #2c3e50; color: white; padding: 3px 6px; border-radius: 4px; font-weight: bold; } 
            .status-selesai { background: #2ecc71; color: white; padding: 3px 6px; border-radius: 4px; font-weight: bold; } 
            .btn-aksi { color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.85em; font-weight: bold; display: inline-block; margin-top: 3px; }
            .btn-cek-foto { background: #9b59b6; color: white; padding: 3px 6px; text-decoration: none; border-radius: 4px; font-size: 0.8em; font-weight: bold; display: inline-block; margin-top: 5px; }
            .form-harga input[type="number"] { width: 100px; padding: 4px; border: 1px solid #ffccd5; border-radius: 4px; }
            .form-harga button { background: #2c3e50; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
        </style>
    </head>
    <body>

        <?php
            echo view('partials/flash_notice', [
                'message' => session()->getFlashdata('pesan'),
                'type' => 'success',
            ]);
        ?>

        <div class="sidebar" id="mySidebar">
            <h3>Admin</h3>
            <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('admin/katalog'); ?>">Kelola Katalog</a>
            <a href="<?= base_url('admin/slot'); ?>">Pengaturan Kuota</a>
            <a href="<?= base_url('admin/pesanan'); ?>" class="active">Pesanan Masuk</a>
            <form method="POST" action="<?= base_url('logout'); ?>" style="margin-top:50px;"><?= csrf_field(); ?><button type="submit" style="color:#e74c3c; border:0; background:transparent; cursor:pointer;">Logout</button></form>
        </div>

        <div class="content">
            <div class="header-title-box">
                <button class="btn-toggle" data-toggle-sidebar>☰</button>
                <h2>Daftar Pesanan Kue Masuk</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nota & Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th>Detail Kue</th>
                        <th>Catatan Kustom / Bukti</th>
                        <th>Total Bayar</th>
                        <th>Tgl Ambil</th>
                        <th>Status</th>
                        <th>Aksi Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pesanan_masuk) > 0): ?>
                        <?php foreach ($pesanan_masuk as $row): 
                            // Penentuan Class CSS untuk Badge Status
                            $class_status = "status-selesai";
                            if ($row['status_pesanan'] == 'Menunggu Harga') { $class_status = "status-tunggu-harga"; }
                            elseif ($row['status_pesanan'] == 'Menunggu Pembayaran') { $class_status = "status-tunggu-bayar"; }
                            elseif ($row['status_pesanan'] == 'Diproses') { $class_status = "status-diproses"; }
                            elseif ($row['status_pesanan'] == 'Siap Diambil') { $class_status = "status-siap"; }

                            // Pemisahan String regex Bukti Transfer QRIS
                            $nama_bukti_tf = "";
                            $catatan_tampil = $row['catatan_kustom'];
                            if (preg_match('/\[BUKTI_TF: (.*?)\]/', $row['catatan_kustom'], $match)) {
                                $nama_bukti_tf = $match[1];
                                $catatan_tampil = preg_replace('/ \| \[BUKTI_TF: .*?\]/', '', $row['catatan_kustom']);
                            }
                        ?>
                            <tr>
                                <td>
                                    <b><?= esc($row['nomor_nota']); ?></b><br>
                                    <small style="color:#7f8c8d;"><?= date('d/m/Y H:i', strtotime($row['tanggal_pesan'])); ?></small>
                                </td>
                                <td><?= esc($row['nama_lengkap']); ?></td>
                                <td>
                                    <b><?= esc($row['nama_kue']); ?></b><br>
                                    <small>Jumlah: <?= (int) $row['jumlah']; ?> pcs</small> | <?= esc(strtoupper($row['jenis_produk'])); ?>
                                </td>
                                <td>
                                    <i><?= esc(!empty($catatan_tampil) ? $catatan_tampil : '-'); ?></i>
                                    <?php if (!empty($nama_bukti_tf)) { ?>
                                        <br><a href="<?= esc(base_url('assets/bukti/' . rawurlencode(basename($nama_bukti_tf))), 'attr'); ?>" target="_blank" rel="noopener noreferrer" class="btn-cek-foto">Lihat Bukti Foto QRIS</a>
                                    <?php } ?>
                                </td>
                                <td style="color:#e74c3c; font-weight:bold;">
                                    <?= ($row['status_pesanan'] == 'Menunggu Harga') ? "Belum Diisi" : "Rp " . number_format($row['total_bayar'], 0, ',', '.'); ?>
                                </td>
                                <td><b><?= date('d/m/Y', strtotime($row['tanggal_pengambilan'])); ?></b></td>
                                <td><span class="<?= esc($class_status, 'attr'); ?>"><?= esc($row['status_pesanan']); ?></span></td>
                                <td>
                                    <?php if ($row['status_pesanan'] == 'Menunggu Harga') { ?>
                                        <form method="POST" action="<?= base_url('admin/pesanan/beriharga'); ?>" class="form-harga">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id_pesanan" value="<?= (int) $row['id_pesanan']; ?>">
                                            <input type="number" name="harga_pasti" min="1000" placeholder="Input Harga" required>
                                            <button type="submit">Kirim</button>
                                        </form>
                                    <?php } elseif ($row['status_pesanan'] == 'Menunggu Pembayaran') { ?>
                                        <span style="color:#e67e22; font-size:0.85em;">Menunggu Pembayaran</span>
                                    <?php } elseif ($row['status_pesanan'] == 'Diproses') { ?>
                                        <form method="POST" action="<?= base_url('admin/pesanan/status'); ?>" style="display:inline;" data-confirm-message="Kue sudah selesai dibuat dan siap diambil?"><?= csrf_field(); ?><input type="hidden" name="id_pesanan" value="<?= esc($row['id_pesanan']); ?>"><input type="hidden" name="status_baru" value="Siap Diambil"><button type="submit" class="btn-aksi" style="background:#2c3e50;">Set Siap Diambil</button></form>
                                    <?php } elseif ($row['status_pesanan'] == 'Siap Diambil') { ?>
                                        <form method="POST" action="<?= base_url('admin/pesanan/status'); ?>" style="display:inline;" data-confirm-message="Pelanggan sudah mengambil kue ke toko?"><?= csrf_field(); ?><input type="hidden" name="id_pesanan" value="<?= esc($row['id_pesanan']); ?>"><input type="hidden" name="status_baru" value="Selesai"><button type="submit" class="btn-aksi" style="background:#2ecc71;">Tandai Diambil / Selesai</button></form>
                                    <?php } else { ?>
                                        <span style="color:#7f8c8d; font-style:italic;">Transaksi Selesai</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan='8' style='text-align:center; color:#7f8c8d;'>Belum ada pesanan masuk.</td></tr>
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
