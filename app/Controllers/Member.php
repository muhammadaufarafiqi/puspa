<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\PeminjamanModel;
use App\Models\AnggotaModel;
use App\Models\UserModel;

class Member extends BaseController
{
    protected $bukuModel;
    protected $peminjamanModel;
    protected $anggotaModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->bukuModel       = new BukuModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->anggotaModel    = new AnggotaModel();
        $this->userModel       = new UserModel();
        $this->session         = session();
    }

    public function index()
    {
        $anggotaId = $this->session->get('anggota_id');
        
        // Menarik data lengkap dengan Judul & Kategori untuk keterangan dashboard
        $rawRiwayat = $anggotaId ? $this->peminjamanModel->select('peminjaman.*, buku.judul as judul_buku, kategori.nama_kategori')
                                    ->join('buku', 'buku.id = peminjaman.buku_id')
                                    ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                                    ->where('anggota_id', $anggotaId)
                                    ->findAll() : [];

        $riwayat = [];
        foreach ($rawRiwayat as $row) {
            if (isset($row['tgl_kembali_rencana'])) {
                $tglKembali = strtotime($row['tgl_kembali_rencana']);
                $hariIni    = strtotime(date('Y-m-d'));
                $row['sisa_hari'] = round(($tglKembali - $hariIni) / (60 * 60 * 24));
            } else {
                $row['sisa_hari'] = 0;
            }
            $riwayat[] = $row;
        }

        // Filter buku yang statusnya benar-benar 'dipinjam'
        $aktif = array_filter($riwayat, fn($p) => $p['status'] === 'dipinjam');
        
        $data = [
            'title'         => 'Dashboard Saya',
            'riwayat'       => $riwayat,
            'aktif'         => $aktif,
            'total_pinjam'  => count($riwayat),
            'sedang_pinjam' => count($aktif),
            'menunggu'      => count(array_filter($riwayat, fn($p) => $p['status'] === 'menunggu')),
            'buku_tersedia' => $this->bukuModel->where('stok_tersedia >', 0)->countAllResults(),
            'notifikasi'    => [], 
        ];

        return view('member/dashboard', $data);
    }

    public function formPinjam($id)
    {
        // Join kategori agar tidak error "Undefined array key nama_kategori"
        $buku = $this->bukuModel->select('buku.*, kategori.nama_kategori')
                                ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                                ->where('buku.id', $id)
                                ->first();

        if (!$buku) {
            return redirect()->to('/member/katalog')->with('error', 'Buku tidak ditemukan!');
        }

        $data = [
            'title' => 'Form Pinjam Buku',
            'buku'  => $buku
        ];

        return view('member/form_pinjam', $data);
    }

    public function simpanPinjam()
    {
        $bukuId = $this->request->getPost('buku_id');
        $tglPinjam = date('Y-m-d');
        $tglKembali = date('Y-m-d', strtotime('+7 days'));

        // 1. Simpan Transaksi ke Tabel Peminjaman
        $this->peminjamanModel->save([
            'kode_pinjam'          => 'PJM-' . strtoupper(substr(md5(time()), 0, 6)),
            'anggota_id'           => $this->session->get('anggota_id'),
            'buku_id'              => $bukuId,
            'tgl_pinjam'           => $tglPinjam,
            'tgl_kembali_rencana'  => $tglKembali,
            'status'               => 'menunggu'
        ]);

        // 2. LOGIKA STOK BERKURANG OTOMATIS
        $buku = $this->bukuModel->find($bukuId);
        if ($buku && $buku['stok_tersedia'] > 0) {
            $stokBaru = $buku['stok_tersedia'] - 1;
            $this->bukuModel->update($bukuId, ['stok_tersedia' => $stokBaru]);
        }

        return redirect()->to('/member')->with('success', 'Request terkirim & Stok buku berkurang!');
    }

    public function profil()
    {
        $userId = $this->session->get('user_id');
        $userData = $this->userModel->select('users.email, anggota.nama')
                                    ->join('anggota', 'anggota.id = users.anggota_id')
                                    ->where('users.id', $userId)
                                    ->first();
        return view('member/profil', ['user' => $userData, 'title' => 'Profil & Data Diri']);
    }

    public function updateProfil()
    {
        $userId    = $this->session->get('user_id');
        $anggotaId = $this->session->get('anggota_id');
        $nama      = $this->request->getPost('nama');
        $email     = $this->request->getPost('email');

        if (empty($nama) || empty($email)) {
            return redirect()->back()->with('error', 'Field tidak boleh kosong!');
        }

        $cek = $this->userModel->where('email', $email)->where('id !=', $userId)->first();
        if ($cek) return redirect()->back()->with('error', 'Email sudah dipakai!');

        $this->anggotaModel->update($anggotaId, ['nama' => $nama]);
        $this->userModel->update($userId, ['email' => $email]);

        return redirect()->to('/member/profil')->with('success', 'Update Berhasil!');
    }

    public function katalog()
    {
        return view('member/katalog', [
            'title' => 'Katalog Buku', 
            'buku'  => $this->bukuModel->getBukuDenganKategori()
        ]);
    }

    public function peminjaman()
    {
        $anggotaId = $this->session->get('anggota_id');
        
        // Join agar variabel 'judul' tersedia (Fix Error image_16817e.png)
        $riwayat = $anggotaId ? $this->peminjamanModel->select('peminjaman.*, buku.judul, kategori.nama_kategori')
                                        ->join('buku', 'buku.id = peminjaman.buku_id')
                                        ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                                        ->where('anggota_id', $anggotaId)
                                        ->orderBy('peminjaman.id', 'DESC')
                                        ->findAll() : [];
                                        
        return view('member/peminjaman', ['title' => 'Peminjaman Saya', 'riwayat' => $riwayat]);
    }
}