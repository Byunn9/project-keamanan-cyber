<!DOCTYPE html>
<html>
    <head>
        <title>Lacak Pesanan - Mam Oppy Ossy</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style {csp-style-nonce}>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #fff5f7; color: #3a3032; } 
            .header { display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); box-sizing: border-box; } 
            .brand-container { display: flex; align-items: center; gap: 15px; } 
            .logo-toko { width: 45px; height: 45px; object-fit: contain; border-radius: 50%; } 
            .brand-text-nama { color: #f0788c; font-size: 1.35em; font-weight: bold; margin: 0; }
            .nav-menu { display: flex; align-items: center; gap: 22px; }
            .nav-link { text-decoration: none; color: #1e375a; font-size: 0.95em; font-weight: bold; }
            .nav-link:hover, .nav-link.active { color: #f0788c; }
            .user-greet { color: #7f8c8d; font-size: 0.95em; }
            .btn-logout { color: #ff0000; font-weight: bold; text-decoration: none; font-size: 0.95em; }
            h3 { color: #1e375a; margin-top: 35px; margin-bottom: 15px; }
            table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 10px rgba(255, 141, 161, 0.05); border-radius: 8px; overflow: hidden; } 
            th, td { border: 1px solid #f5eaec; padding: 12px; text-align: left; font-size: 0.9em; } 
            th { background-color: #ff8da1; color: white; } 
            .badge-pending { background: #f5a623; color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold; } 
            .badge-diproses { background: #4a90e2; color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold; } 
            .badge-selesai { background: #2ecc71; color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold; } 
            .text-tunggu { font-size: 0.9em; color: #e67e22; font-style: italic; }
            .box-bayar { background: #fffdf9; border: 1px dashed #f5a623; padding: 8px; border-radius: 6px; width: 220px; box-sizing: border-box; }
            .box-bayar select, .box-bayar input[type="file"] { width: 100%; margin-top: 5px; padding: 4px; font-size: 0.85em; box-sizing: border-box; }
            .btn-kirim-bukti { background: #2ecc71; color: white; border: none; padding: 6px; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 6px; }
            .btn-lihat-qris { background: #34495e; color: white; border: none; padding: 5px; width: 100%; border-radius: 4px; cursor: pointer; margin-top: 5px; font-size: 0.8em; font-weight: bold; }

            .modal-qris { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; }
            .modal-content { background-color: white; padding: 20px; border-radius: 12px; text-align: center; max-width: 350px; width: 90%; box-shadow: 0 4px 20px rgba(0,0,0,0.2); box-sizing: border-box; }
            .modal-content img { width: 100%; max-height: 300px; object-fit: contain; }
            .btn-tutup-modal { background: #e74c3c; color: white; border: none; padding: 8px 20px; border-radius: 20px; margin-top: 15px; cursor: pointer; font-weight: bold; }
        </style>
        <script {csp-script-nonce}>
            document.addEventListener('DOMContentLoaded', function () {
                var maxUploadBytes = 5 * 1024 * 1024;
                var allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp'];

                function updatePaymentFields(select) {
                    var orderId = select.dataset.paymentMethod;
                    var showQris = select.value === 'QRIS';
                    var uploadArea = document.getElementById('area_upload_' + orderId);
                    var qrisButton = document.getElementById('btn_qris_' + orderId);
                    var fileInput = document.getElementById('file_bukti_' + orderId);
                    var uploadError = document.getElementById('upload_error_' + orderId);

                    if (!uploadArea || !qrisButton || !fileInput) {
                        return;
                    }

                    uploadArea.style.display = showQris ? 'block' : 'none';
                    qrisButton.style.display = showQris ? 'block' : 'none';
                    fileInput.required = showQris;

                    if (!showQris) {
                        fileInput.value = '';
                        if (uploadError) {
                            uploadError.textContent = '';
                        }
                    }
                }

                document.querySelectorAll('[data-payment-method]').forEach(function (select) {
                    select.addEventListener('change', function () {
                        updatePaymentFields(select);
                    });

                    // Also reveal QRIS controls if the browser restores the previous selection.
                    updatePaymentFields(select);
                });

                document.querySelectorAll('[data-payment-file]').forEach(function (fileInput) {
                    fileInput.addEventListener('change', function () {
                        var orderId = fileInput.dataset.paymentFile;
                        var uploadError = document.getElementById('upload_error_' + orderId);
                        var selectedFile = fileInput.files && fileInput.files[0];

                        if (selectedFile && !allowedImageTypes.includes(selectedFile.type)) {
                            fileInput.value = '';
                            if (uploadError) {
                                uploadError.textContent = 'Format file tidak didukung. Pilih gambar JPG, PNG, atau WebP.';
                            }
                            return;
                        }

                        if (selectedFile && selectedFile.size > maxUploadBytes) {
                            fileInput.value = '';
                            if (uploadError) {
                                uploadError.textContent = 'Ukuran file melebihi 5 MB. Pilih foto yang lebih kecil.';
                            }
                            return;
                        }

                        if (uploadError) {
                            uploadError.textContent = '';
                        }
                    });
                });

                var qrisModal = document.getElementById('myModalQris');
                var qrisImage = document.getElementById('qrisBarcodeImage');
                var qrisUnavailable = document.getElementById('qrisBarcodeUnavailable');
                if (qrisImage && qrisUnavailable) {
                    qrisImage.addEventListener('error', function () {
                        qrisImage.style.display = 'none';
                        qrisUnavailable.style.display = 'block';
                    });
                }

                document.querySelectorAll('[data-open-qris]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        if (qrisModal) {
                            qrisModal.style.display = 'flex';
                        }
                    });
                });

                document.querySelectorAll('[data-close-qris]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        if (qrisModal) {
                            qrisModal.style.display = 'none';
                        }
                    });
                });

                if (qrisModal) {
                    qrisModal.addEventListener('click', function (event) {
                        if (event.target === qrisModal) {
                            qrisModal.style.display = 'none';
                        }
                    });
                }
            });
        </script>
    </head>
    <body>

        <?php
            $trackingError = session()->getFlashdata('error');
            $trackingSuccess = session()->getFlashdata('success') ?: session()->getFlashdata('success_nota');
            echo view('partials/flash_notice', [
                'message' => $trackingError ?: $trackingSuccess,
                'type' => $trackingError ? 'error' : 'success',
            ]);
        ?>

        <!-- MODAL POPUP QRIS BESAR -->
        <div id="myModalQris" class="modal-qris">
            <div class="modal-content">
                <h4 style="margin-top: 0; color: #1e375a;">Scan QRIS Simulasi Toko</h4>
                <img id="qrisBarcodeImage" src="<?= base_url('assets/images/contoh_qris.png'); ?>" alt="Barcode QRIS penjual">
                <p id="qrisBarcodeUnavailable" role="status" style="display:none; color:#b42318;">Barcode QRIS sedang tidak tersedia. Silakan pilih metode pembayaran lain atau hubungi admin.</p>
                <p style="font-size: 0.85em; color: #7f8c8d; margin: 10px 0;">Pindai barcode QRIS penjual melalui aplikasi pembayaran, lalu unggah foto bukti pembayaran pada formulir pesanan.</p>
                <button class="btn-tutup-modal" data-close-qris>Tutup Gambar</button>
            </div>
        </div>

        <div class="header">
            <div class="brand-container">
                <img src="<?= base_url('assets/images/logo.jpg'); ?>" class="logo-toko" alt="Logo">
                <h1 class="brand-text-nama">Mam Oppy Ossy Cake</h1>
            </div>
            <div class="nav-menu">
                <a href="<?= base_url('/'); ?>" class="nav-link">Home</a>
                <a href="<?= base_url('katalog'); ?>" class="nav-link">Katalog</a>
                <a href="<?= base_url('tracking'); ?>" class="nav-link active">Lacak Pesanan</a>
                <span class="user-greet">Hai, <?= esc(session()->get('nama_lengkap')); ?></span>
                <form method="POST" action="<?= base_url('logout'); ?>" style="display:inline;"><?= csrf_field(); ?><button type="submit" class="btn-logout" style="border:0; background:transparent; cursor:pointer;">Logout</button></form>
            </div>
        </div>

        <h3>Daftar Pesanan Saya</h3>

        <div style="width: 100%; overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Tanggal Pesan</th>
                        <th>Nama Kue</th>
                        <th>Jumlah</th>
                        <th>Catatan Kustom</th>
                        <th>Total Bayar</th>
                        <th>Tanggal Ambil</th>
                        <th>Status Pengerjaan</th>
                        <th>Aksi / Konfirmasi Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($query_riwayat) > 0): ?>
                        <?php foreach ($query_riwayat as $row): ?>
                            <?php 
                            // Bersihkan string tampilan catatan kustom dari tag penanda file sistem
                            $display_catatan = preg_replace('/ \| \[BUKTI_TF: .*?\]/', '', $row['catatan_kustom']);
                            ?>
                            <tr>
                                <td><b><?= esc($row['nomor_nota']); ?></b></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['tanggal_pesan'])); ?></td>
                                <td><?= esc($row['nama_kue']); ?></td>
                                <td><?= (int) $row['jumlah']; ?> pcs</td>
                                <td><i><?= esc(!empty($display_catatan) ? $display_catatan : '-'); ?></i></td>
                                <td style="font-weight: bold;">
                                    <?= ($row['status_pesanan'] == 'Menunggu Harga') ? "<span class='text-tunggu'>- (Menunggu Harga)</span>" : "<span style='color: #e74c3c;'>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</span>"; ?>
                                </td>
                                <td><b><?= date('d-m-Y', strtotime($row['tanggal_pengambilan'])); ?></b></td>
                                <td>
                                    <?php 
                                    if ($row['status_pesanan'] == 'Menunggu Harga') { echo "<span class='badge-pending'>Menunggu Harga</span>"; }
                                    elseif ($row['status_pesanan'] == 'Menunggu Pembayaran') { echo "<span class='badge-diproses' style='background: #e67e22;'>Menunggu Bayar</span>"; }
                                    elseif ($row['status_pesanan'] == 'Diproses') { echo "<span class='badge-diproses'>Diproses</span>"; }
                                    elseif ($row['status_pesanan'] == 'Siap Diambil') { echo "<span class='badge-selesai' style='background: #3498db;'>Siap Diambil</span>"; }
                                    else { echo "<span class='badge-selesai'>Selesai</span>"; }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($row['status_pesanan'] == 'Menunggu Pembayaran'): ?>
                                        <form method="POST" action="<?= base_url('tracking'); ?>" enctype="multipart/form-data" class="box-bayar">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id_pesanan" value="<?= (int) $row['id_pesanan']; ?>">
                                            <label style="font-weight:bold; font-size:0.85em;">Metode:</label>
                                            <select name="metode_bayar" data-payment-method="<?= (int) $row['id_pesanan']; ?>" required>
                                                <option value="Tunai">Tunai (Bayar di Toko)</option>
                                                <option value="QRIS">Transfer QRIS</option>
                                            </select>
                                            
                                            <button type="button" id="btn_qris_<?= (int) $row['id_pesanan']; ?>" class="btn-lihat-qris" style="display:none;" data-open-qris>👁 Lihat QRIS Toko</button>

                                            <div id="area_upload_<?= (int) $row['id_pesanan']; ?>" style="display:none; margin-top:8px;">
                                                <label for="file_bukti_<?= (int) $row['id_pesanan']; ?>" style="font-weight:bold; font-size:0.85em; color:#c44d61;">Foto Bukti Pembayaran:</label>
                                                <input id="file_bukti_<?= (int) $row['id_pesanan']; ?>" data-payment-file="<?= (int) $row['id_pesanan']; ?>" type="file" name="bukti_transfer" accept="image/jpeg,image/png,image/webp">
                                                <small>Format JPG, PNG, atau WebP. Ukuran maksimal 5 MB; file yang lebih besar akan ditolak.</small>
                                                <small id="upload_error_<?= (int) $row['id_pesanan']; ?>" role="alert" aria-live="polite" style="display:block; color:#b42318; font-weight:bold;"></small>
                                            </div>
                                            <button type="submit" class="btn-kirim-bukti">Konfirmasi Bayar</button>
                                        </form>
                                    <?php else: ?>
                                        <span style='color:#7f8c8d; font-style:italic; font-size:0.9em;'>Tidak ada aksi</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan='9' style='text-align:center; color:#7f8c8d; padding:20px;'>Anda belum memiliki riwayat pemesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </body>
</html>
