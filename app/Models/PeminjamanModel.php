<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table         = 'peminjaman';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'kode_pinjam', 'anggota_id', 'buku_id',
        'tgl_pinjam', 'tgl_kembali_rencana', 'tgl_kembali_aktual',
        'jaminan', 'keterangan_jaminan', 'status', 'denda', 'catatan'
    ];

    /**
     * Mengambil semua data peminjaman dengan JOIN lengkap.
     * Digunakan untuk list utama dan detail peminjaman.
     */
    public function getPeminjamanLengkap($id = null)
    {
        $builder = $this->db->table('peminjaman p')
            ->select('p.*, a.nama as nama_anggota, a.no_identitas, a.jenis_identitas,
                a.no_hp, b.judul as judul_buku, b.judul, b.penulis, k.nama_kategori,
                DATEDIFF(p.tgl_kembali_rencana, CURDATE()) as sisa_hari')
            ->join('anggota a', 'a.id = p.anggota_id')
            ->join('buku b', 'b.id = p.buku_id')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->orderBy('p.id', 'DESC');

        if ($id) {
            return $builder->where('p.id', $id)->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Mengambil data yang sedang dipinjam (Status: dipinjam).
     * Digunakan untuk widget "Peminjaman Aktif" di dashboard.
     */
    public function getPeminjamanAktif()
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, a.nama as nama_anggota, b.judul as judul_buku, b.judul,
                DATEDIFF(p.tgl_kembali_rencana, CURDATE()) as sisa_hari')
            ->join('anggota a', 'a.id = p.anggota_id')
            ->join('buku b', 'b.id = p.buku_id')
            ->where('p.status', 'dipinjam')
            ->orderBy('p.tgl_kembali_rencana', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Mengambil request baru dari member (Status: menunggu).
     * Digunakan untuk notifikasi konfirmasi admin.
     */
    public function getRequestMenunggu()
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, a.nama as nama_anggota, a.no_hp, b.judul as judul_buku, b.judul,
                b.stok_tersedia, k.nama_kategori')
            ->join('anggota a', 'a.id = p.anggota_id')
            ->join('buku b', 'b.id = p.buku_id')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->where('p.status', 'menunggu')
            ->orderBy('p.id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Mengambil riwayat pinjam per anggota.
     * Solusi agar halaman riwayat member tidak error "judul".
     */
    public function getPeminjamanByAnggota($anggotaId)
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, b.judul as judul_buku, b.judul, b.penulis, k.nama_kategori,
                DATEDIFF(p.tgl_kembali_rencana, CURDATE()) as sisa_hari')
            ->join('buku b', 'b.id = p.buku_id')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->where('p.anggota_id', $anggotaId)
            ->orderBy('p.id', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Membuat kode otomatis PJM-0001 dst.
     */
    public function generateKode()
    {
        $last = $this->orderBy('id', 'DESC')->first();
        $num  = $last ? (intval(substr($last['kode_pinjam'], 4)) + 1) : 1;
        return 'PJM-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Logika hitung denda keterlambatan (Rp 1.000 per hari).
     */
    public function hitungDenda($tglRencana, $tglAktual)
    {
        $selisih = (strtotime($tglAktual) - strtotime($tglRencana)) / 86400;
        return $selisih > 0 ? (int)$selisih * 1000 : 0;
    }
}