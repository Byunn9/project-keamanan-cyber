<!DOCTYPE html>
<html>
    <head>
        <title>Login - Mam Oppy Ossy</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; background-color: #fff5f7; display: flex; justify-content: center; align-items: center; height: 100vh; } 
            .box-auth { background: #ffffff; padding: 30px; border: 1px solid #ffe3e8; border-radius: 12px; width: 100%; max-width: 380px; box-shadow: 0 4px 15px rgba(255, 141, 161, 0.12); box-sizing: border-box; } 
            .box-auth h2 { text-align: center; margin-top: 0; margin-bottom: 20px; color: #3a3032; font-size: 1.5em; } 
            .box-auth label { font-size: 0.9em; color: #555555; font-weight: bold; } 
            .box-auth input[type="text"], .box-auth input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ffccd5; border-radius: 6px; box-sizing: border-box; margin-top: 5px; margin-bottom: 15px; background-color: #fffcfd; } 
            .box-auth input:focus { border-color: #ff8da1; outline: none; background-color: #ffffff; } 
            .box-auth .btn-submit { background: #ff8da1; color: white; border: none; padding: 12px; border-radius: 25px; cursor: pointer; width: 100%; font-size: 1em; font-weight: bold; transition: 0.3s; } 
            .box-auth .btn-submit:hover { background: #f0788c; } 
            .box-auth p { text-align: center; margin-bottom: 0; margin-top: 15px; font-size: 0.85em; color: #7f8c8d; } 
            .box-auth p a { color: #f0788c; text-decoration: none; font-weight: bold; } 
            .box-auth p a:hover { text-decoration: underline; } 
        </style>
    </head>
    <body>
        <div class="box-auth">
            <h2>Login Pengguna</h2>
            
            <?php if (session()->getFlashdata('error')): ?>
                <script>alert(<?= json_encode((string) session()->getFlashdata('error'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);</script>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('success')): ?>
                <script>alert(<?= json_encode((string) session()->getFlashdata('success'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);</script>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('login'); ?>">
                <?= csrf_field(); ?>
                <label>Username:</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
                
                <label>Password:</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
                
                <button type="submit" class="btn-submit">Masuk</button>
            </form>
            <p>Belum punya akun? <a href="<?= base_url('register'); ?>">Daftar di sini</a></p>
        </div>
    </body>
</html>
