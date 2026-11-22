<!DOCTYPE html>
<html>
    <head>
        <title>Daftar Akun - Mam Oppy Ossy</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; background-color: #fff5f7; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; box-sizing: border-box; } 
            .box-auth { background: #ffffff; padding: 30px; border: 1px solid #ffe3e8; border-radius: 12px; width: 100%; max-width: 440px; box-shadow: 0 4px 15px rgba(255, 141, 161, 0.12); box-sizing: border-box; } 
            .box-auth h3 { text-align: center; margin-top: 0; margin-bottom: 20px; color: #3a3032; font-size: 1.5em; } 
            .box-auth label { font-size: 0.9em; color: #555555; font-weight: bold; } 
            .box-auth input[type="text"], .box-auth input[type="password"], .box-auth textarea { width: 100%; padding: 10px; border: 1px solid #ffccd5; border-radius: 6px; box-sizing: border-box; margin-top: 5px; margin-bottom: 15px; background-color: #fffcfd; font-family: Arial, sans-serif; } 
            .box-auth textarea { resize: none; height: 80px; }
            .box-auth input:focus, .box-auth textarea:focus { border-color: #ff8da1; outline: none; background-color: #ffffff; } 
            .box-auth .btn-submit { background: #ff8da1; color: white; border: none; padding: 12px; border-radius: 25px; cursor: pointer; width: 100%; font-size: 1em; font-weight: bold; transition: 0.3s; margin-top: 5px; } 
            .box-auth .btn-submit:hover { background: #f0788c; } 
            .box-auth p { text-align: center; margin-bottom: 0; margin-top: 15px; font-size: 0.85em; color: #7f8c8d; } 
            .box-auth p a { color: #f0788c; text-decoration: none; font-weight: bold; } 
            .box-auth p a:hover { text-decoration: underline; } 
            .auth-notice { display: flex; align-items: flex-start; gap: 12px; padding: 13px 15px; margin: 0 0 20px; border: 1px solid #ffd0d4; border-left: 4px solid #e45c6b; border-radius: 9px; background: #fff5f6; color: #64333a; }
            .auth-notice-icon { flex: 0 0 26px; height: 26px; display: grid; place-items: center; border-radius: 50%; background: #ffe1e4; color: #c0394b; font-weight: 800; }
            .auth-notice strong { display: block; margin: 2px 0 4px; color: #9e3040; font-size: 0.95em; }
            .auth-notice p { margin: 0; text-align: left; color: #64333a; font-size: 0.9em; line-height: 1.45; }
        </style>
    </head>
    <body>
        <div class="box-auth">
            <h3>Daftar Akun Baru</h3>

            <?php if ($registerError = session()->getFlashdata('error')): ?>
                <div class="auth-notice" role="alert" aria-live="assertive">
                    <span class="auth-notice-icon" aria-hidden="true">!</span>
                    <div>
                        <strong>Pendaftaran belum berhasil</strong>
                        <p><?= esc($registerError); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('register'); ?>">
                <?= csrf_field(); ?>
                <label>Nama Lengkap:</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>

                <label>Nomor Handphone:</label>
                <input type="text" name="no_hp" placeholder="Contoh: 081234567xxx" required>

                <label>Username Baru:</label>
                <input type="text" name="username" placeholder="Buat username untuk login" required>

                <label>Password:</label>
                <input type="password" name="password" placeholder="Buat password keamanan" required>

                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>

            <p>Sudah punya akun? <a href="<?= base_url('login'); ?>">Login di sini</a></p>
        </div>
    </body>
</html>
