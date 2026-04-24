<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AnggotaModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $anggotaModel;
    protected $session;

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->anggotaModel = new AnggotaModel();
        $this->session      = session();
    }

    public function login()
    {
        // Jika sudah login, langsung lempar ke dashboard masing-masing
        if ($this->session->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/login');
    }

    public function prosesLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user     = $this->userModel->findByEmail($email);

        // 1. Validasi keberadaan user dan password
        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Email atau password salah!');
        }

        // 2. LOGIC PENGAMAN: Jika anggota_id di tabel user kosong, cari manual di tabel anggota
        $anggotaId = $user['anggota_id'];
        if (empty($anggotaId)) {
            $anggota = $this->anggotaModel->where('nama', $user['nama'])->first();
            $anggotaId = $anggota ? $anggota['id'] : null;
        }

        // 3. Set Session
        $this->session->set([
            'logged_in'  => true,
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'anggota_id' => $anggotaId, // Sekarang ID ini lebih terjamin isinya
        ]);

        return $this->redirectByRole();
    }

    public function register()
    {
        if ($this->session->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/register');
    }

    public function prosesRegister()
    {
        $email = $this->request->getPost('email');

        // Cek apakah email sudah ada
        if ($this->userModel->where('email', $email)->first()) {
            return redirect()->back()->with('error', 'Email sudah terdaftar!');
        }

        // 1. Simpan ke tabel Anggota dulu untuk dapat ID
        $anggotaId = $this->anggotaModel->insert([
            'nama'            => $this->request->getPost('nama'),
            'no_identitas'    => $this->request->getPost('no_identitas'),
            'jenis_identitas' => $this->request->getPost('jenis_identitas'),
            'no_hp'           => $this->request->getPost('no_hp'),
            'alamat'          => $this->request->getPost('alamat'),
            'status'          => 'aktif',
        ]);

        // 2. Simpan ke tabel User dan hubungkan dengan anggota_id
        $this->userModel->insert([
            'nama'       => $this->request->getPost('nama'),
            'email'      => $email,
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'       => 'anggota',
            'anggota_id' => $anggotaId,
            'status'     => 'aktif',
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }

    private function redirectByRole()
    {
        $role = $this->session->get('user_role');
        if ($role === 'admin') {
            return redirect()->to('/admin');
        }
        return redirect()->to('/member');
    }
}