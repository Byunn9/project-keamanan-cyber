<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard Admin - Mam Oppy Ossy</title>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style {csp-style-nonce}>
            body { font-family: Arial, sans-serif; margin: 0; background-color: #fcf6f7; display: flex; overflow-x: hidden; } 
            .sidebar { width: 250px; background: #3a3032; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; transition: all 0.3s ease; position: relative; } 
            .sidebar h3 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #544648; padding-bottom: 10px; color: #ffccd5; transition: 0.2s; white-space: nowrap; overflow: hidden; } 
            .sidebar a { display: block; color: #e0d5d6; padding: 12px; text-decoration: none; margin-bottom: 5px; border-radius: 6px; transition: 0.2s; white-space: nowrap; overflow: hidden; } 
            .sidebar a:hover { background: #544648; color: white; } 
            .sidebar a.active { background: #ff8da1; color: white; font-weight: bold; } 
            .sidebar.tutup { width: 0px; padding: 0px; overflow: hidden; }
            .content { flex-grow: 1; padding: 30px; transition: all 0.3s ease; width: 100%; box-sizing: border-box; } 
            .btn-toggle { background: #3a3032; color: white; border: none; padding: 10px 15px; font-size: 1.2em; border-radius: 6px; cursor: pointer; margin-right: 15px; transition: 0.2s; display: flex; align-items: center; justify-content: center; }
            .btn-toggle:hover { background: #ff8da1; }
            .header-content { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
            .header-title-box { display: flex; align-items: center; }
            .header-title-box h2 { margin: 0; }
            .header-title-box p { margin: 5px 0 0 0; }
            .filter-dropdown { padding: 8px 12px; border-radius: 6px; border: 1px solid #ff8da1; background: white; outline: none; font-size: 0.9em; cursor: pointer; }
            .row-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 10px; } 
            .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-left: 5px solid #ff8da1; box-sizing: border-box; } 
            .card.biru { border-left-color: #4a90e2; } 
            .card.hijau { border-left-color: #2ecc71; } 
            .card.oranye { border-left-color: #f5a623; } 
            .card.ungu { border-left-color: #9b59b6; }
            .card.merah { border-left-color: #e74c3c; }
            .card h4 { margin: 0 0 10px 0; color: #7f8c8d; font-size: 0.8em; text-transform: uppercase; letter-spacing: 0.5px; } 
            .card p { margin: 0; font-size: 1.6em; font-weight: bold; color: #3a3032; } 
            .row-charts { display: flex; gap: 20px; margin-top: 30px; flex-wrap: wrap; }
            .chart-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); flex: 1; min-width: 300px; }
            .chart-box.pie-box { max-width: 380px; }
            .chart-box h3 { margin-top: 0; color: #3a3032; font-size: 1em; border-bottom: 2px solid #fcf6f7; padding-bottom: 10px; }
            .tabel-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-top: 30px; }
            .tabel-box h3 { margin-top: 0; margin-bottom: 15px; color: #3a3032; font-size: 1.1em; border-bottom: 2px solid #fcf6f7; padding-bottom: 10px; }
            table { width: 100%; border-collapse: collapse; background: white; } 
            th, td { border: 1px solid #f5eaec; padding: 12px; text-align: left; font-size: 0.9em; } 
            th { background-color: #544648; color: white; } 
            .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; color: white; display: inline-block; }
            .badge-pending { background-color: #f5a623; }
            .badge-biru { background-color: #4a90e2; }
            .badge-selesai { background-color: #2ecc71; }
            .badge-batal { background-color: #e74c3c; }
        </style>
    </head>
    <body>

        <div class="sidebar" id="mySidebar">
            <h3>Admin</h3>
            <!-- Menu dialihkan ke pola routing CI4 -->
            <a href="<?= base_url('admin/dashboard'); ?>" class="active">Dashboard</a>
            <a href="<?= base_url('admin/katalog'); ?>">Kelola Katalog</a>
            <a href="<?= base_url('admin/slot'); ?>">Pengaturan Kuota</a>
            <a href="<?= base_url('admin/pesanan'); ?>">Pesanan Masuk</a>
            <form method="POST" action="<?= base_url('logout'); ?>" style="margin-top:50px;"><?= csrf_field(); ?><button type="submit" style="color:#e74c3c; border:0; background:transparent; cursor:pointer;">Logout</button></form>
        </div>

        <div class="content">
            <div class="header-content">
                <div class="header-title-box">
                    <button class="btn-toggle" data-toggle-sidebar>☰</button>
                    <div>
                        <h2>Ringkasan Toko Kue</h2>
                        <p>Selamat bekerja kembali, <b><?= session()->get('nama_lengkap'); ?></b></p>
                    </div>
                </div>
                
                <form method="GET" action="">
                    <select name="filter" class="filter-dropdown" data-submit-on-change>
                        <option value="semua" <?= ($filter == 'semua') ? 'selected' : ''; ?>>Semua Waktu</option>
                        <option value="hari_ini" <?= ($filter == 'hari_ini') ? 'selected' : ''; ?>>Hari Ini</option>
                        <option value="1_minggu" <?= ($filter == '1_minggu') ? 'selected' : ''; ?>>1 Minggu Terakhir</option>
                        <option value="1_bulan" <?= ($filter == '1_bulan') ? 'selected' : ''; ?>>1 Bulan Terakhir</option>
                        <option value="1_tahun" <?= ($filter == '1_tahun') ? 'selected' : ''; ?>>1 Tahun Terakhir</option>
                    </select>
                </form>
            </div>

            <!-- Blok Info Cards -->
            <div class="row-cards">
                <div class="card">
                    <h4>Total Pendapatan</h4>
                    <p>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></p>
                </div>
                <div class="card merah">
                    <h4>Pesanan Selesai</h4>
                    <p><?= $total_selesai; ?> Sukses</p>
                </div>
                <div class="card biru">
                    <h4>Total Transaksi Masuk</h4>
                    <p><?= $total_nota; ?> Pesanan</p>
                </div>
                <div class="card hijau">
                    <h4>Varian Menu Kue</h4>
                    <p><?= $total_katalog; ?> Produk</p>
                </div>
                <div class="card oranye">
                    <h4>Pesanan Perlu Harga</h4>
                    <p><?= $total_pending; ?> Baru</p>
                </div>
                <div class="card ungu">
                    <h4>Menunggu Pembayaran</h4>
                    <p><?= $total_waiting; ?> Pesanan</p>
                </div>
            </div>

            <!-- Blok Grafik -->
            <div class="row-charts">
                <div class="chart-box">
                    <h3>Bagian Pendapatan Mingguan Tahun Ini (Rp)</h3>
                    <canvas id="chartBatang" height="140"></canvas>
                </div>
                <div class="chart-box pie-box">
                    <h3>Kategori Kue Terpopuler</h3>
                    <canvas id="chartLingkaran"></canvas>
                </div>
            </div>

            <!-- Blok Tabel Terbaru -->
            <div class="tabel-box">
                <h3>Aktivitas Transaksi Terbaru (5 Teratas)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Nota</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Masuk</th>
                            <th>Total Pembayaran</th>
                            <th>Status Pesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pesanan_terbaru) > 0): ?>
                            <?php foreach ($pesanan_terbaru as $row): ?>
                                <?php 
                                    $status = $row['status_pesanan'] ?? 'Menunggu Harga';
                                    $badge_color = 'badge-pending'; 
                                    if ($status == 'Menunggu Pembayaran') $badge_color = 'badge-biru';
                                    if ($status == 'Selesai') $badge_color = 'badge-selesai';
                                    if ($status == 'Batal' || $status == 'Ditolak') $badge_color = 'badge-batal';
                                ?>
                                <tr>
                                    <td><b><?= esc($row['nomor_nota'] ?? '-'); ?></b></td>
                                    <td><?= esc($row['nama_lengkap'] ?? 'User #'.$row['id_user']); ?></td>
                                    <td><?= esc($row['tanggal_pesan'] ?? '-'); ?></td>
                                    <td>Rp <?= number_format($row['total_bayar'] ?? 0, 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge <?= esc($badge_color, 'attr'); ?>">
                                            <?= esc(strtoupper($status)); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan='5' style='text-align:center; color:#7f8c8d; padding:15px;'>Belum ada aktivitas pesanan baru.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script {csp-script-nonce}>
            document.querySelector('[data-toggle-sidebar]')?.addEventListener('click', function () {
                document.getElementById('mySidebar').classList.toggle('tutup');
            });
            document.querySelector('[data-submit-on-change]')?.addEventListener('change', function (event) {
                event.currentTarget.form?.requestSubmit();
            });

            // Render Diagram Batang
            const ctxBatang = document.getElementById('chartBatang').getContext('2d');
            new Chart(ctxBatang, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($label_minggu, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>, 
                    datasets: [{
                        label: 'Omzet per Minggu',
                    data: <?= json_encode($data_jual_minggu, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
                        backgroundColor: '#4a90e2', 
                        borderColor: '#357abd',
                        borderWidth: 1,
                        borderRadius: 5 
                    }]
                },
                options: { 
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                            }
                        }
                    }
                }
            });

            // Render Diagram Lingkaran
            const ctxLingkaran = document.getElementById('chartLingkaran').getContext('2d');
            new Chart(ctxLingkaran, {
                type: 'doughnut',
                data: {
                    labels: <?= json_encode($label_kategori, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
                    datasets: [{
                        data: <?= json_encode($data_kategori_hitung, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
                        backgroundColor: ['#ff8da1', '#f5a623', '#2ecc71', '#9b59b6', '#4a90e2']
                    }]
                },
                options: { 
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        </script>
    </body>
</html>
