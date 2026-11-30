<!DOCTYPE html>
<html>
    <head>
        <title><?= esc($judul_halaman); ?> - Mam Oppy Ossy Cake</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style {csp-style-nonce}>
            html, body { height: 100%; margin: 0; padding: 0; }
            body { 
                font-family: Arial, sans-serif; 
                background-color: #fff5f7; 
                color: #3a3032; 
                display: flex; 
                flex-direction: column; 
                min-height: 100vh; 
            }
            
            .header { display: flex; justify-content: space-between; align-items: center; padding: 10px 40px; background: #ffffff; border-bottom: 3px solid #ffccd5; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
            .brand-container { display: flex; align-items: center; gap: 15px; }
            .logo-toko { width: 50px; height: 50px; object-fit: contain; border-radius: 50%; }
            .brand-text h2 { margin: 0; font-size: 1.3em; color: #f0788c; }
            .nav-menu a { margin-left: 20px; text-decoration: none; color: #2c3e50; font-weight: bold; transition: 0.3s; }
            .nav-menu a:hover { color: #f0788c; }

            .main-content { flex: 1; padding: 40px; }
            .katalog-title { color: #2c3e50; margin-bottom: 30px; border-left: 5px solid #ff8da1; padding-left: 10px; font-size: 1.5em; }
            
            .katalog-container { 
                display: flex; 
                flex-wrap: wrap; 
                gap: 25px; 
                justify-content: flex-start;
                max-width: 95%;
                margin: 0 auto;
                padding: 0 100px;
            }
            
            .card-kue { width: 220px; background: #ffffff; padding: 15px; border: 1px solid #ffe3e8; border-radius: 12px; box-shadow: 0 4px 8px rgba(255, 141, 161, 0.1); text-align: center; transition: 0.3s; }
            .card-kue:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(255, 141, 161, 0.2); }
            .card-kue img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }
            .card-kue h4 { margin: 12px 0 8px 0; font-size: 1.1em; color: #333; height: 40px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
            
            .badge-po { background: #f3a6b5; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75em; display: inline-block; margin-bottom: 12px; }
            .badge-ready { background: #a8e6cf; color: #2c3e50; padding: 4px 10px; border-radius: 20px; font-size: 0.75em; display: inline-block; margin-bottom: 12px; }
            .stok-habis { color: #d9534f; font-weight: bold; font-size: 0.85em; margin-bottom: 12px; }

            .btn-detail { background: #ff8da1; color: white; border: none; padding: 10px 18px; border-radius: 25px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; transition: 0.3s; font-size: 0.9em; width: 80%; }
            .btn-detail:hover { background: #f0788c; }

            .data-kosong { background: #ffffff; padding: 30px; text-align: center; width: 100%; border-radius: 8px; border: 1px solid #ffe3e8; color: #777; }

            .footer { background: #ffffff; padding: 25px; text-align: center; border-top: 3px solid #ffccd5; width: 100%; box-sizing: border-box; }
            .footer p { margin: 0; color: #3a3032; font-weight: bold; font-size: 0.95em; }
            .footer-kontak { margin-top: 10px; display: flex; justify-content: center; gap: 20px; font-size: 0.85em; color: #555555; }
        </style>
    </head>
    <body>

        <div class="header">
            <div class="brand-container">
                <img src="<?= base_url('assets/images/logo.jpg'); ?>" class="logo-toko" alt="Logo Toko Kue">
                <div class="brand-text">
                    <h2>Mam Oppy Ossy Cake</h2>
                </div>
            </div>
            
            <div class="nav-menu">
                <a href="<?= base_url(); ?>">Home</a>
                <a href="<?= base_url('katalog'); ?>">Katalog</a>
                <a href="<?= base_url('tracking'); ?>">Lacak Pesanan</a>
                <?php if(session()->get('username')): ?>
                    <span style="margin-left: 20px; font-size: 0.9em; color: #777;">Hai, <b><?= esc(session()->get('nama_lengkap')); ?></b></span>
                    <form method="POST" action="<?= base_url('logout'); ?>" style="display:inline;"><?= csrf_field(); ?><button type="submit" style="color:red; border:0; background:transparent; cursor:pointer;">Logout</button></form>
                <?php else: ?>
                    <a href="<?= base_url('login'); ?>" style="color: #ff8da1;">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="main-content">
            <div class="katalog-title"><?= esc($judul_halaman); ?></div>
            
            <div class="katalog-container">
                <?php if (count($katalog) > 0): ?>
                    <?php foreach ($katalog as $kue): ?>
                        <div class="card-kue">
                            <img src="<?= esc(\App\Libraries\NeonStorage::productImageUrl($kue['foto']), 'attr'); ?>" alt="<?= esc($kue['nama_kue'], 'attr'); ?>">
                            
                            <h4><?= esc($kue['nama_kue']); ?></h4>
                            
                            <?php if ($kue['jenis_produk'] == 'po'): ?>
                                <span class="badge-po">Pre-Order (Kustom)</span>
                            <?php else: ?>
                                <?php if ($kue['stok'] <= 0): ?>
                                    <span class="badge-ready" style="background:#eaeaea;">Habis</span>
                                    <div class="stok-habis">Stok Habis</div>
                                <?php else: ?>
                                    <span class="badge-ready">Ready (Stok: <?= (int) $kue['stok']; ?>)</span>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <a class="btn-detail" href="<?= esc(base_url('detail_produk/' . (int) $kue['id_kue']), 'attr'); ?>">Lihat Detail</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class='data-kosong'>Belum ada data kue pada kategori ini.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer">
            <p>&copy; Mam Oppy Ossy Cake - Since 2011. All Rights Reserved.</p>
            <div class="footer-kontak">
                <span>WA: 0856-9475-4753</span>
                <span>IG: @mamoppyossycake</span>
            </div>
            <p>⚠️Proyek demonstrasi mahasiswa. Bukan situs resmi atau afiliasi toko</p>
        </div>

    </body>
</html>
