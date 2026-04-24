<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;
use App\Models\AnggotaModel;
use App\Models\PeminjamanModel;
use App\Models\NotifikasiModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    protected $bukuModel;
    protected $kategoriModel;
    protected $anggotaModel;
    protected $peminjamanModel;
    protected $notifModel;
    protected $userModel;

    public function __construct()
    {
        $this->bukuModel       = new BukuModel();
        $this->kategoriModel   = new KategoriModel();
        $this->anggotaModel    = new AnggotaModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->notifModel      = new NotifikasiModel();
        $this->userModel       = new UserModel();
    }

    // =============================================
    // DASHBOARD
    // =============================================
    public function index()
    {
        $buku       = $this->bukuModel->getBukuDenganKategori();
        $peminjaman = $this->peminjamanModel->getPeminjamanAktif();
        $request    = $this->peminjamanModel->getRequestMenunggu();

        $data = [
            'buku'             => $buku,
            'total_buku'       => count($buku),
            'total_stok'       => array_sum(array_column($buku, 'stok_total')),
            'total_kategori'   => count(array_unique(array_column($buku, 'nama_kategori'))),
            'total_dipinjam'   => count($peminjaman),
            'total_request'    => count($request),
            'peminjaman_aktif' => $peminjaman,
            'request_masuk'    => $request,
        ];

        return view('admin/dashboard', $data);
    }

    // =============================================
    // CRUD BUKU
    // =============================================
    public function tambahBuku()
    {
        $data['kategori'] = $this->kategoriModel->findAll();
        return view('admin/buku_form', $data);
    }

    public function simpanBuku()
    {
        $this->bukuModel->insert([
            'judul'         => $this->request->getPost('judul'),
            'penulis'       => $this->request->getPost('penulis'),
            'penerbit'      => $this->request->getPost('penerbit'),
            'tahun'         => $this->request->getPost('tahun'),
            'stok_total'    => $this->request->getPost('stok'),
            'stok_tersedia' => $this->request->getPost('stok'),
            'kategori_id'   => $this->request->getPost('kategori_id'),
        ]);
        return redirect()->to('/admin')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function editBuku($id)
    {
        $data['buku']     = $this->bukuModel->getBukuDenganKategori($id);
        $data['kategori'] = $this->kategoriModel->findAll();
        return view('admin/buku_form', $data);
    }

    public function updateBuku($id)
    {
        $stokTotal    = $this->request->getPost('stok');
        $bukuLama     = $this->bukuModel->find($id);
        $selisih      = $stokTotal - $bukuLama['stok_total'];
        $stokTersedia = max(0, $bukuLama['stok_tersedia'] + $selisih);

        $this->bukuModel->update($id, [
            'judul'         => $this->request->getPost('judul'),
            'penulis'       => $this->request->getPost('penulis'),
            'penerbit'      => $this->request->getPost('penerbit'),
            'tahun'         => $this->request->getPost('tahun'),
            'stok_total'    => $stokTotal,
            'stok_tersedia' => $stokTersedia,
            'kategori_id'   => $this->request->getPost('kategori_id'),
        ]);
        return redirect()->to('/admin')->with('success', 'Buku berhasil diperbarui!');
    }

    public function hapusBuku($id)
    {
        $aktif = $this->peminjamanModel->where('buku_id', $id)
                    ->whereIn('status', ['dipinjam', 'menunggu'])->first();
        if ($aktif) {
            return redirect()->to('/admin')->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam atau ada request!');
        }
        $this->bukuModel->delete($id);
        return redirect()->to('/admin')->with('success', 'Buku berhasil dihapus!');
    }

    // =============================================
    // CRUD ANGGOTA
    // =============================================
    public function anggota()
    {
        $data['anggota'] = $this->anggotaModel->getAnggotaDenganPeminjaman();
        return view('admin/anggota', $data);
    }

    public function tambahAnggota()
    {
        return view('admin/anggota_form');
    }

    public function simpanAnggota()
    {
        $this->anggotaModel->insert([
            'nama'            => $this->request->getPost('nama'),
            'no_identitas'    => $this->request->getPost('no_identitas'),
            'jenis_identitas' => $this->request->getPost('jenis_identitas'),
            'no_hp'           => $this->request->getPost('no_hp'),
            'alamat'          => $this->request->getPost('alamat'),
        ]);
        return redirect()->to('/admin/anggota')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function editAnggota($id)
    {
        $data['anggota'] = $this->anggotaModel->find($id);
        return view('admin/anggota_form', $data);
    }

    public function updateAnggota($id)
    {
        $this->anggotaModel->update($id, [
            'nama'            => $this->request->getPost('nama'),
            'no_identitas'    => $this->request->getPost('no_identitas'),
            'jenis_identitas' => $this->request->getPost('jenis_identitas'),
            'no_hp'           => $this->request->getPost('no_hp'),
            'alamat'          => $this->request->getPost('alamat'),
        ]);
        return redirect()->to('/admin/anggota')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function hapusAnggota($id)
    {
        $aktif = $this->peminjamanModel->where('anggota_id', $id)
                    ->whereIn('status', ['dipinjam', 'menunggu'])->first();
        if ($aktif) {
            return redirect()->to('/admin/anggota')->with('error', 'Anggota tidak bisa dihapus karena masih meminjam buku!');
        }
        $this->anggotaModel->delete($id);
        return redirect()->to('/admin/anggota')->with('success', 'Anggota berhasil dihapus!');
    }

    // =============================================
    // PEMINJAMAN - hanya list + approve/tolak
    // =============================================
    public function peminjaman()
    {
        $data['peminjaman']   = $this->peminjamanModel->getPeminjamanLengkap();
        $data['total_request'] = count($this->peminjamanModel->getRequestMenunggu());
        return view('admin/peminjaman', $data);
    }

    public function approvePinjam($id)
    {
        $pinjam = $this->peminjamanModel->find($id);
        if (!$pinjam || $pinjam['status'] !== 'menunggu') {
            return redirect()->to('/admin/peminjaman')->with('error', 'Request tidak valid!');
        }

        // Cek stok
        $buku = $this->bukuModel->find($pinjam['buku_id']);
        if (!$buku || $buku['stok_tersedia'] <= 0) {
            return redirect()->to('/admin/peminjaman')->with('error', 'Stok buku tidak tersedia!');
        }

        // Update status jadi dipinjam
        $this->peminjamanModel->update($id, ['status' => 'dipinjam']);
        $this->bukuModel->kurangiStok($pinjam['buku_id']);

        // Kirim notifikasi ke anggota
        $user = $this->userModel->where('anggota_id', $pinjam['anggota_id'])->first();
        if ($user) {
            $this->notifModel->kirim(
                $user['id'],
                '✅ Request Peminjaman Disetujui',
                'Request pinjam buku "' . $buku['judul'] . '" telah disetujui. Silakan ambil buku di perpustakaan.',
                'sukses'
            );
        }

        return redirect()->to('/admin/peminjaman')->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function tolakPinjam($id)
    {
        $pinjam = $this->peminjamanModel->find($id);
        if (!$pinjam || $pinjam['status'] !== 'menunggu') {
            return redirect()->to('/admin/peminjaman')->with('error', 'Request tidak valid!');
        }

        $this->peminjamanModel->update($id, ['status' => 'ditolak']);

        // Kirim notifikasi ke anggota
        $buku = $this->bukuModel->find($pinjam['buku_id']);
        $user = $this->userModel->where('anggota_id', $pinjam['anggota_id'])->first();
        if ($user) {
            $this->notifModel->kirim(
                $user['id'],
                '❌ Request Peminjaman Ditolak',
                'Maaf, request pinjam buku "' . $buku['judul'] . '" ditolak. Silakan hubungi petugas untuk informasi lebih lanjut.',
                'error'
            );
        }

        return redirect()->to('/admin/peminjaman')->with('success', 'Request berhasil ditolak.');
    }

    public function kembalikan($id)
    {
        $pinjam = $this->peminjamanModel->find($id);
        if (!$pinjam) return redirect()->to('/admin/peminjaman');

        $tglAktual = date('Y-m-d');
        $denda     = $this->peminjamanModel->hitungDenda($pinjam['tgl_kembali_rencana'], $tglAktual);

        $this->peminjamanModel->update($id, [
            'status'             => 'dikembalikan',
            'tgl_kembali_aktual' => $tglAktual,
            'denda'              => $denda,
        ]);
        $this->bukuModel->tambahStok($pinjam['buku_id']);

        // Notifikasi ke anggota
        $buku = $this->bukuModel->find($pinjam['buku_id']);
        $user = $this->userModel->where('anggota_id', $pinjam['anggota_id'])->first();
        if ($user) {
            $msg = 'Buku "' . $buku['judul'] . '" telah berhasil dikembalikan.';
            if ($denda > 0) {
                $msg .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
            }
            $this->notifModel->kirim($user['id'], '📚 Buku Berhasil Dikembalikan', $msg, 'info');
        }

        $msg = 'Buku berhasil dikembalikan!';
        if ($denda > 0) $msg .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');

        return redirect()->to('/admin/peminjaman')->with('success', $msg);
    }

  public function detailPeminjaman($id)
{
    $p = $this->peminjamanModel->getPeminjamanLengkap($id);

    if (!$p) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('admin/peminjaman_detail', [
        'p' => $p
    ]);
}

}