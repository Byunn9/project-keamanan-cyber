<?php

namespace App\Controllers;

class Auth extends BaseController
{
    private const LOGIN_MAX_ATTEMPTS = 5;

    public function login()
    {
        if (request()->getMethod() === 'POST') {
            $db = \Config\Database::connect();
            $username = trim((string) $this->request->getPost('username'));
            $password = (string) $this->request->getPost('password');
            $ipAddress = $this->request->getIPAddress();
            $usernameHash = hash('sha256', strtolower($username));

            // Bersihkan catatan lama agar tabel pembatasan tidak terus membesar.
            $db->query("DELETE FROM login_attempts
                WHERE window_started_at < CURRENT_TIMESTAMP - INTERVAL '1 day'
                AND (blocked_until IS NULL OR blocked_until <= CURRENT_TIMESTAMP)");

            $blocked = $db->query(
                'SELECT 1 FROM login_attempts WHERE ip_address = ? AND username_hash = ? AND blocked_until > CURRENT_TIMESTAMP',
                [$ipAddress, $usernameHash]
            )->getRowArray();

            if ($blocked) {
                session()->setFlashdata('error', 'Terlalu banyak percobaan login. Silakan coba lagi setelah 15 menit.');
                return redirect()->to(base_url('login'));
            }

            $query = $db->query('SELECT * FROM users WHERE username = ?', [$username]);
            $data = $query->getRowArray();

            if ($data && password_verify($password, $data['password'])) {
                $db->query('DELETE FROM login_attempts WHERE ip_address = ? AND username_hash = ?', [$ipAddress, $usernameHash]);
                session()->regenerate(true);
                $sessionData = [
                    'id_user'      => $data['id_user'],
                    'username'     => $data['username'],
                    'nama_lengkap' => $data['nama_lengkap'],
                    'role'         => $data['role']
                ];
                session()->set($sessionData);

                if ($data['role'] == 'admin') {
                    return redirect()->to(base_url('admin/dashboard'));
                } else {
                    return redirect()->to(base_url());
                }
            } else {
                $db->query(
                    "INSERT INTO login_attempts (ip_address, username_hash, attempts, window_started_at, blocked_until)
                    VALUES (?, ?, 1, CURRENT_TIMESTAMP, NULL)
                    ON CONFLICT (ip_address, username_hash) DO UPDATE SET
                        attempts = CASE
                            WHEN login_attempts.window_started_at <= CURRENT_TIMESTAMP - INTERVAL '15 minutes' THEN 1
                            ELSE login_attempts.attempts + 1
                        END,
                        window_started_at = CASE
                            WHEN login_attempts.window_started_at <= CURRENT_TIMESTAMP - INTERVAL '15 minutes' THEN CURRENT_TIMESTAMP
                            ELSE login_attempts.window_started_at
                        END,
                        blocked_until = CASE
                            WHEN login_attempts.window_started_at <= CURRENT_TIMESTAMP - INTERVAL '15 minutes' THEN NULL
                            WHEN login_attempts.attempts + 1 >= ? THEN CURRENT_TIMESTAMP + INTERVAL '15 minutes'
                            ELSE NULL
                        END",
                    [$ipAddress, $usernameHash, self::LOGIN_MAX_ATTEMPTS]
                );

                $rateLimited = $db->query(
                    'SELECT 1 FROM login_attempts WHERE ip_address = ? AND username_hash = ? AND blocked_until > CURRENT_TIMESTAMP',
                    [$ipAddress, $usernameHash]
                )->getRowArray();

                session()->setFlashdata(
                    'error',
                    $rateLimited
                        ? 'Terlalu banyak percobaan login. Silakan coba lagi setelah 15 menit.'
                        : 'Username atau Password salah!'
                );
                return redirect()->back();
            }
        }

        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

    public function register()
    {
        if (request()->getMethod() === 'POST') {
            $db = \Config\Database::connect();
            
            $username = trim((string) $this->request->getPost('username'));
            $password = (string) $this->request->getPost('password');
            $nama_lengkap = trim((string) $this->request->getPost('nama_lengkap'));
            $no_hp = trim((string) $this->request->getPost('no_hp'));
            $alamat = trim((string) ($this->request->getPost('alamat') ?? ''));
            $role = 'pelanggan';

            $rules = [
                'username' => 'required|min_length[3]|max_length[50]|alpha_numeric_punct',
                'password' => 'required|min_length[8]|max_length[72]',
                'nama_lengkap' => 'required|min_length[2]|max_length[100]',
                'no_hp' => 'permit_empty|max_length[15]',
                'alamat' => 'permit_empty|max_length[500]',
            ];

            $passwordHasStrongMix = preg_match('/[a-z]/', $password) === 1
                && preg_match('/[A-Z]/', $password) === 1
                && preg_match('/[0-9]/', $password) === 1
                && preg_match('/[^A-Za-z0-9]/', $password) === 1;

            if (! $this->validateData([
                'username' => $username,
                'password' => $password,
                'nama_lengkap' => $nama_lengkap,
                'no_hp' => $no_hp,
                'alamat' => $alamat,
            ], $rules) || ! $passwordHasStrongMix) {
                session()->setFlashdata('error', 'Data registrasi tidak valid. Kata sandi harus minimal 8 karakter dan memuat huruf besar, huruf kecil, angka, serta simbol.');
                return redirect()->back()->withInput();
            }

            $cek_user = $db->query("SELECT * FROM users WHERE username = ?", [$username])->getRow();

            if ($cek_user) {
                session()->setFlashdata('error', 'Username sudah digunakan, cari nama lain!');
                return redirect()->back();
            } else {
                $query = "INSERT INTO users (username, password, nama_lengkap, no_hp, alamat, role) VALUES (?, ?, ?, ?, ?, ?)";
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $execute = $db->query($query, [$username, $passwordHash, $nama_lengkap, $no_hp, $alamat, $role]);

                if ($execute) {
                    session()->setFlashdata('success', 'Registrasi Berhasil! Silakan Login.');
                    return redirect()->to(base_url('login'));
                } else {
                    session()->setFlashdata('error', 'Registrasi Gagal! Periksa koneksi database.');
                    return redirect()->back();
                }
            }
        }

        return view('register');
    }
}
