<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table         = 'notifikasi';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'judul', 'pesan', 'tipe', 'dibaca'];

    public function kirim($userId, $judul, $pesan, $tipe = 'info')
    {
        return $this->insert([
            'user_id' => $userId,
            'judul'   => $judul,
            'pesan'   => $pesan,
            'tipe'    => $tipe,
        ]);
    }

    public function getByUser($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('id', 'DESC')
                    ->limit(20)
                    ->findAll();
    }

    public function countBelumDibaca($userId)
    {
        return $this->where('user_id', $userId)->where('dibaca', 0)->countAllResults();
    }

    public function tandaiDibaca($userId)
    {
        return $this->where('user_id', $userId)->set('dibaca', 1)->update();
    }
}