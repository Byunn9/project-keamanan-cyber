<!DOCTYPE html>
<html>
    <head>
        <title>Mam Oppy Ossy Cake and Dessert Box</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style {csp-style-nonce}>
            body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #fff5f7; color: #3a3032; }
            
            /* Navbar Header Style */
            .header { display: flex; justify-content: space-between; align-items: center; padding: 10px 40px; background: #ffffff; border-bottom: 3px solid #ffccd5; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
            .brand-container { display: flex; align-items: center; gap: 15px; }
            .logo-toko { width: 50px; height: 50px; object-fit: contain; border-radius: 50%; }
            .brand-text h2 { margin: 0; font-size: 1.3em; color: #f0788c; }
            .nav-menu a { margin-left: 20px; text-decoration: none; color: #2c3e50; font-weight: bold; transition: 0.3s; }
            .nav-menu a:hover { color: #f0788c; }

            /* Hero Section - Latar Belakang Gambar Kue Samar Pink */
            .hero-section { 
                position: relative; 
                height: 60vh; 
                background-image: url('<?= base_url('assets/images/banner.png'); ?>'); 
                background-size: cover; 
                background-position: center; 
                display: flex; 
                justify-content: center; 
                align-items: center; 
                text-align: center;
            }
            /* Efek Overlay Samar Pink */
            .hero-overlay { 
                position: absolute; 
                top: 0; left: 0; right: 0; bottom: 0; 
                background: rgba(255, 240, 243, 0.85); 
                z-index: 1;
            }
            .hero-content { position: relative; z-index: 2; max-width: 600px; padding: 20px; }
            .hero-content h1 { font-size: 2.8em; color: #f0788c; margin: 0 0 10px 0; font-family: 'Georgia', serif; }
            .hero-content p { font-size: 1.2em; color: #555; margin-bottom: 25px; }
            .btn-cta { background: #ff8da1; color: white; border: none; padding: 12px 30px; border-radius: 25px; cursor: pointer; text-decoration: none; font-weight: bold; font-size: 1.1em; transition: 0.3s; display: inline-block; box-shadow: 0 4px 15px rgba(255, 141, 161, 0.4); }
            .btn-cta:hover { background: #f0788c; transform: translateY(-2px); }

            /* Tentang Toko Section */
            .about-section { padding: 50px 40px; text-align: center; background: #ffffff; }
            .about-section h2 { color: #f0788c; margin-bottom: 15px; }
            .about-section p { max-width: 800px; margin: 0 auto; line-height: 1.6; color: #666; }

            /* Section 3 Kategori Utama Ke Samping */
            .categories-section { padding: 60px 40px; text-align: center; }
            .categories-section h2 { color: #2c3e50; margin-bottom: 40px; }
            
            /* Kontainer flex ke samping */
            .categories-container { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; }
            
            /* Card Kategori */
            .card-category { width: 280px; background: #ffffff; padding: 20px; border: 1px solid #ffe3e8; border-radius: 12px; box-shadow: 0 4px 8px rgba(255, 141, 161, 0.1); text-align: center; transition: 0.3s; }
            .card-category:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(255, 141, 161, 0.2); }
            .card-category img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; }
            .card-category h3 { margin: 15px 0 15px 0; color: #333; font-size: 1.3em; }
            
            /* Button Lihat Detail Kategori */
            .btn-category-detail { background: #ff8da1; color: white; border: none; padding: 10px 20px; border-radius: 25px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; transition: 0.3s; width: 80%; }
            .btn-category-detail:hover { background: #f0788c; }

            /* Banner Ketentuan Pengambilan */
            .rules-banner { background: #ffeef1; border: 2px dashed #ff8da1; padding: 20px; text-align: center; border-radius: 12px; margin: 0 40px 40px 40px; font-weight: bold; color: #c44d61; }

            /* Footer Style */
            .footer { background: #ffffff; padding: 25px; text-align: center; border-top: 3px solid #ffccd5; }
            .footer p { margin: 0; color: #3a3032; font-weight: bold; font-size: 0.95em; }
            .footer-kontak { margin-top: 10px; display: flex; justify-content: center; gap: 20px; font-size: 0.85em; color: #555555; }
        </style>
    </head>
    <body>

        <!-- Bagian Navigasi -->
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

        <!-- Hero Section Berlatar Pink Samar -->
        <div class="hero-section">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Premium Cake and Dessert Box</h1>
                <p>Membuat setiap momen manis Anda menjadi kustomisasi mahakarya yang lezat sejak tahun 2011.</p>
                <a href="#categories-section" class="btn-cta">Lihat Kategori Produk</a>
            </div>
        </div>

        <!-- Tentang Toko -->
        <div class="about-section">
            <h2>Tentang Mam Oppy Ossy</h2><br>
            <p>Beroperasi sejak tahun 2011, Mam Oppy Ossy Cake and Dessert Box hadir untuk melengkapi setiap momen berharga Anda melalui kelezatan kue yang autentik. Kami menyediakan berbagai varian kue premium mulai dari kue kustom estetik hingga Hampers dan Kue Kering berkualitas tinggi.<br><br>Pembuatan kue kustom berbasis Pre-Order yang dapat disesuaikan sepenuhnya dengan desain impian Anda. Seluruh produk kami dibuat secara higienis menggunakan bahan-bahan pilihan demi menjaga kualitas rasa terbaik. Semua pesanan dapat dilakukan dengan mudah secara online dan diambil langsung di toko untuk memastikan produk tetap dalam kondisi sempurna.</p>
        </div>

        <!-- Section 3 Kategori Utama Utama Ke Samping -->
        <div class="categories-section" id="categories-section">
            <h2>Pilihan Kategori Produk</h2>
            
            <div class="categories-container">
                <!-- Card Kategori 1 -->
                <div class="card-category">
                    <img src="<?= base_url('assets/images/card_kustom.jpg'); ?>" alt="Kustom Cake">
                    <h3>Kustom Cake</h3>
                    <a class="btn-category-detail" href="<?= base_url('katalog?kategori=Kustom Cake'); ?>">Lihat Detail</a>
                </div>

                <!-- Card Kategori 2 -->
                <div class="card-category">
                    <img src="<?= base_url('assets/images/hampers.jpg'); ?>" alt="Hampers">
                    <h3>Hampers</h3>
                    <a class="btn-category-detail" href="<?= base_url('katalog?kategori=Hampers'); ?>">Lihat Detail</a>
                </div>

                <!-- Card Kategori 3 -->
                <div class="card-category">
                    <img src="<?= base_url('assets/images/card_kue_kering.jpg'); ?>" alt="Kue Kering">
                    <h3>Kue Kering</h3>
                    <a class="btn-category-detail" href="<?= base_url('katalog?kategori=Kue Kering'); ?>">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Banner Ketentuan Toko -->
        <div class="rules-banner">
            INFORMASI PENTING: Semua sistem pemesanan kue bersifat kustom/ready stok dan pengambilan HANYA bisa dilakukan langsung di toko (Tidak Melayani Pengantaran Mandiri).
        </div>

        <!-- Bagian Footer -->
        <div class="footer">
            <p>&copy; Mam Oppy Ossy Cake - Since 2011. All Rights Reserved.</p>
            <div class="footer-kontak">
                <span>WA: 0856-9475-4753</span>
                <span>IG: @mamoppyossycake</span>
            </div>
            <p> ⚠️Proyek demonstrasi mahasiswa. Bukan situs resmi atau afiliasi toko</p>
        </div>

    </body>
</html>
