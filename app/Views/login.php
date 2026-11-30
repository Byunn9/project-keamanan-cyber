<!DOCTYPE html>
<html>
    <head>
        <title>Login - Mam Oppy Ossy</title>
        <style {csp-style-nonce}>
            body { font-family: Arial, sans-serif; margin: 0; background-color: #fff5f7; display: flex; justify-content: center; align-items: center; height: 100vh; } 
            .box-auth { background: #ffffff; padding: 30px; border: 1px solid #ffe3e8; border-radius: 12px; width: 100%; max-width: 380px; box-shadow: 0 4px 15px rgba(255, 141, 161, 0.12); box-sizing: border-box; } 
            .box-auth h2 { text-align: center; margin-top: 0; margin-bottom: 20px; color: #3a3032; font-size: 1.5em; } 
            .box-auth label { font-size: 0.9em; color: #555555; font-weight: bold; } 
            .box-auth input[type="text"], .box-auth input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ffccd5; border-radius: 6px; box-sizing: border-box; margin-top: 5px; margin-bottom: 15px; background-color: #fffcfd; } 
            .box-auth input:focus { border-color: #ff8da1; outline: none; background-color: #ffffff; } 
            .password-field { position: relative; margin: 5px 0 15px; }
            .box-auth .password-field input { width: 100%; padding: 10px 46px 10px 10px; margin: 0; }
            .password-toggle { position: absolute; top: 50%; right: 8px; transform: translateY(-50%); display: grid; place-items: center; width: 34px; height: 34px; padding: 5px; border: 0; border-radius: 6px; background: transparent; color: #786a6d; cursor: pointer; }
            .password-toggle:hover, .password-toggle:focus-visible { background: #fff0f3; color: #bd5368; outline: 2px solid #ffccd5; }
            .password-toggle svg { width: 21px; height: 21px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
            .password-toggle .eye-slash { display: none; }
            .password-toggle.is-visible .eye-slash { display: block; }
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
            
            <?php
                $loginError = session()->getFlashdata('error');
                $loginSuccess = session()->getFlashdata('success');
                echo view('partials/flash_notice', [
                    'message' => $loginError ?: $loginSuccess,
                    'type' => $loginError ? 'error' : 'success',
                ]);
            ?>

            <form method="POST" action="<?= base_url('login'); ?>">
                <?= csrf_field(); ?>
                <label>Username:</label>
                <input type="text" name="username" autocomplete="username" placeholder="Masukkan username" required>
                
                <label>Password:</label>
                <div class="password-field">
                    <input id="loginPassword" type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
                    <button class="password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" data-password-toggle="loginPassword">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.7-7 10-7 10 7 10 7-3.7 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="eye-slash" d="M3 3 21 21"/></svg>
                    </button>
                </div>
                
                <button type="submit" class="btn-submit">Masuk</button>
            </form>
            <p>Belum punya akun? <a href="<?= base_url('register'); ?>">Daftar di sini</a></p>
        </div>
        <script {csp-script-nonce}>
            document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.passwordToggle);
                const shouldShow = input.type === 'password';
                input.type = shouldShow ? 'text' : 'password';
                button.classList.toggle('is-visible', shouldShow);
                button.setAttribute('aria-pressed', String(shouldShow));
                button.setAttribute('aria-label', shouldShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            });
        </script>
    </body>
</html>
