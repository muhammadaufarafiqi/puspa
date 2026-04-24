<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table      = 'anggota';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'no_identitas', 'jenis_identitas',
        'no_hp', 'alamat', 'foto_identitas', 'status'
    ];
    protected $useTimestamps = true;

    public function getAnggotaAktif()
    {
        return $this->where('status', 'aktif')->findAll();
    }

    public function getAnggotaDenganPeminjaman()
    {
        return $this->db->table('anggota a')
            ->select('a.*, COUNT(p.id) as total_pinjam,
                SUM(CASE WHEN p.status = "dipinjam" THEN 1 ELSE 0 END) as sedang_pinjam')
            ->join('peminjaman p', 'p.anggota_id = a.id', 'left')
            ->groupBy('a.id')
            ->orderBy('a.nama', 'ASC')
            ->get()->getResultArray();
    }
}