<!DOCTYPE html>
<html>
    <head>
        <title>Pengaturan Kuota Produksi - Admin</title>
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
            .form-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-top: 4px solid #ff8da1; margin-bottom: 30px; max-width: 500px; } 
            table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-radius: 12px; overflow: hidden; } 
            th, td { border: 1px solid #f5eaec; padding: 12px; text-align: left; } 
            th { background-color: #544648; color: white; } 
            .btn-add { background: #ff8da1; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; } 
            .btn-update { background: #4a90e2; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; } 
            .btn-edit { background: #f5a623; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9em; margin-right: 5px; } 
            .btn-delete { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9em; } 
        </style>
    </head>
    <body>

        <?php
            $slotError = session()->getFlashdata('error');
            $slotSuccess = session()->getFlashdata('pesan');
            echo view('partials/flash_notice', [
                'message' => $slotError ?: $slotSuccess,
                'type' => $slotError ? 'error' : 'success',
            ]);
        ?>

        <div class="sidebar" id="mySidebar">
            <h3>Admin</h3>
            <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('admin/katalog'); ?>">Kelola Katalog</a>
            <a href="<?= base_url('admin/slot'); ?>" class="active">Pengaturan Kuota</a>
            <a href="<?= base_url('admin/pesanan'); ?>">Pesanan Masuk</a>
            <form method="POST" action="<?= base_url('logout'); ?>" style="margin-top:50px;"><?= csrf_field(); ?><button type="submit" style="color:#e74c3c; border:0; background:transparent; cursor:pointer;">Logout</button></form>
        </div>

        <div class="content">
            <div class="header-title-box">
                <button class="btn-toggle" data-toggle-sidebar>☰</button>
                <h2>Pembatasan Kuota Produksi Harian</h2>
            </div>

            <div class="form-box">
                <h3><?= $mode_edit ? 'Edit Aturan Kuota Tanggal' : 'Tetapkan Batas Kuota Tanggal'; ?></h3>
                <form method="POST" action="<?= base_url('admin/slot/simpan'); ?>">
                    <?= csrf_field(); ?>
                    
                    <input type="hidden" name="id_slot" value="<?= $mode_edit ? (int) $data_edit['id_slot'] : ''; ?>">

                    <label>Pilih Tanggal Spesifik:</label><br>
                    <input type="date" name="tanggal" value="<?= $mode_edit ? esc($data_edit['tanggal'], 'attr') : ''; ?>" min="<?= date('Y-m-d'); ?>" required style="width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box;"><br><br>

                    <label>Batas Maksimal Pesanan (Jumlah Kue):</label><br>
                    <input type="number" name="kuota_maksimal" value="<?= $mode_edit ? (int) $data_edit['kuota_maksimal'] : ''; ?>" min="1" placeholder="Contoh: 3" required style="width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box;"><br><br>

                    <?php if ($mode_edit) { ?>
                        <button type="submit" class="btn-update">Simpan Perubahan Aturan</button>
                        <p style="text-align: center; margin-top: 10px;"><a href="<?= base_url('admin/slot'); ?>" style="color:#7f8c8d; text-decoration:none;">Batalkan Pengeditan</a></p>
                    <?php } else { ?>
                        <button type="submit" class="btn-add">Simpan Aturan Kuota</button>
                    <?php } ?>
                </form>
            </div>

            <h3>Daftar Batas Kuota Tanggal yang Telah Diatur</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Operasional</th>
                        <th>Batas Maksimal Batasan</th>
                        <th>Aksi Pengelolaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (count($daftar_slot) > 0):
                        foreach ($daftar_slot as $row): 
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><b><?= date('d-m-Y', strtotime($row['tanggal'])); ?></b></td>
                                <td><span style="color: #e67e22; font-weight: bold;"><?= (int) $row['kuota_maksimal']; ?> Kue kustom</span></td>
                                <td>
                                    <a href="<?= esc(base_url('admin/slot?edit=' . (int) $row['id_slot']), 'attr'); ?>" class="btn-edit">Edit</a>
                                    <form method="POST" action="<?= esc(base_url('admin/slot/hapus/' . (int) $row['id_slot']), 'attr'); ?>" style="display:inline;" data-confirm-message="Apakah saya yakin ingin menghapus aturan kuota pada tanggal ini?"><?= csrf_field(); ?><button type="submit" class="btn-delete">Hapus</button></form>
                                </td>
                            </tr>
                        <?php 
                        endforeach;
                    else: ?>
                        <tr><td colspan='4' style='text-align:center; color:#7f8c8d;'>Belum ada tanggal spesifik yang dikunci. Seluruh tanggal di luar tabel ini berlaku batas default (5 kue).</td></tr>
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
