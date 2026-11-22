<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (request()->getMethod() === 'POST') {
            $db = \Config\Database::connect();
            $username = trim((string) $this->request->getPost('username'));
            $password = (string) $this->request->getPost('password');

            $query = $db->query('SELECT * FROM users WHERE username = ?', [$username]);
            $data = $query->getRowArray();

            if ($data && password_verify($password, $data['password'])) {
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
                session()->setFlashdata('error', 'Username atau Password salah!');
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

            if (! $this->validateData([
                'username' => $username,
                'password' => $password,
                'nama_lengkap' => $nama_lengkap,
                'no_hp' => $no_hp,
                'alamat' => $alamat,
            ], $rules)) {
                session()->setFlashdata('error', 'Data registrasi tidak valid. Periksa kembali isian dan gunakan kata sandi minimal 8 karakter.');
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
