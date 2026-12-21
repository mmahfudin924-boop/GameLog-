<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // Arahkan user yang sudah login ke dashboard masing-masing
    private function sudahLogin()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/user/dashboard');
        }
        return null;
    }

    public function register()
    {
        if ($r = $this->sudahLogin()) {
            return $r;
        }
        return view('auth/register', ['title' => 'Register']);
    }

    public function simpanRegister()
    {
        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'email'      => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'   => 'required|min_length[6]',
            'konfirmasi' => 'required|matches[password]',
        ];
        $pesan = [
            'nama'       => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
            'email'      => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah terdaftar.'],
            'password'   => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 6 karakter.'],
            'konfirmasi' => ['required' => 'Konfirmasi password wajib diisi.', 'matches' => 'Konfirmasi password tidak sama.'],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Role dipaksa 'user'; password di-hash otomatis oleh UserModel
        (new UserModel())->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'user',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function login()
    {
        if ($r = $this->sudahLogin()) {
            return $r;
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function prosesLogin()
    {
        $throttler = \Config\Services::throttler();
        $key       = 'login_' . md5((string) $this->request->getIPAddress());
        if ($throttler->check($key, 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.');
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->findByEmail($email);

        // Pesan sengaja sama agar tidak membocorkan apakah email terdaftar
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
        ]);

        return redirect()
            ->to($user['role'] === 'admin' ? '/admin/dashboard' : '/user/dashboard')
            ->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->remove(['logged_in', 'user_id', 'nama', 'role']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Anda sudah logout.');
    }

    public function lupaPassword()
    {
        if ($r = $this->sudahLogin()) {
            return $r;
        }
        return view('auth/lupa_password', ['title' => 'Lupa Password']);
    }

    public function kirimResetPassword()
    {
        $email = trim((string) $this->request->getPost('email'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Format email tidak valid.');
        }

        $user = (new UserModel())->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            cache()->save('reset_token_' . $token, (int) $user['id'], 900);
            $link = base_url('reset-password/' . $token);

            if (ENVIRONMENT === 'development') {
                return redirect()->to('/lupa-password')->with('success', 'Link reset password (mode dev): ' . $link);
            }
        }

        return redirect()->to('/lupa-password')->with('success', 'Jika email terdaftar, instruksi reset password telah dikirim.');
    }

    public function resetPassword(string $token)
    {
        if ($r = $this->sudahLogin()) {
            return $r;
        }

        $userId = cache()->get('reset_token_' . $token);
        if (! $userId) {
            return redirect()->to('/lupa-password')->with('error', 'Token reset password tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth/reset_password', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function prosesResetPassword(string $token)
    {
        $userId = cache()->get('reset_token_' . $token);
        if (! $userId) {
            return redirect()->to('/lupa-password')->with('error', 'Token reset password tidak valid atau sudah kedaluwarsa.');
        }

        $rules = [
            'password'   => 'required|min_length[6]',
            'konfirmasi' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->update((int) $userId, [
            'password' => (string) $this->request->getPost('password'),
        ]);
        cache()->delete('reset_token_' . $token);

        return redirect()->to('/login')->with('success', 'Password berhasil diperbarui. Silakan login.');
    }
}