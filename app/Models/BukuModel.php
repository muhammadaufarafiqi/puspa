<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'judul', 'penulis', 'penerbit', 'tahun', 
        'stok_total', 'stok_tersedia', 'kategori_id'
    ];
    protected $useTimestamps    = false;

    /**
     * Mengambil data buku beserta nama kategorinya.
     * Digunakan untuk tampilan katalog (member) dan daftar buku (admin).
     */
    public function getBukuDenganKategori($id = null)
    {
        $builder = $this->db->table('buku')
            ->select('buku.*, kategori.nama_kategori, 
                (buku.stok_total - buku.stok_tersedia) as sedang_dipinjam')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left');

        if ($id) {
            return $builder->where('buku.id', $id)->get()->getRowArray();
        }

        return $builder->orderBy('buku.id', 'DESC')->get()->getResultArray();
    }

    /**
     * Mengurangi stok saat peminjaman disetujui (Approve).
     * Memastikan stok_tersedia tidak menjadi minus.
     */
    public function kurangiStok($id)
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->where('stok_tersedia >', 0)
            ->set('stok_tersedia', 'stok_tersedia - 1', false) // false agar SQL tidak menganggapnya string
            ->update();
    }

    /**
     * Menambah kembali stok saat buku dikembalikan (Return).
     * Memastikan stok_tersedia tidak melebihi stok_total asli.
     */
    public function tambahStok($id)
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->where('stok_tersedia < stok_total', null, false)
            ->set('stok_tersedia', 'stok_tersedia + 1', false)
            ->update();
    }
}