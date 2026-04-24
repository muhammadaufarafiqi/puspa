<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    public function index()
    {
        $model = new BukuModel();

        $data['buku'] = $model->findAll();
        $data['title'] = "Daftar Buku";

        return view('buku/index', $data);
    }

    public function tambah()
    {
        return view('buku/tambah');
    }

    public function simpan()
    {
        $model = new BukuModel();

        $model->save([
            'judul' => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun' => $this->request->getPost('tahun'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'stok' => $this->request->getPost('stok')
        ]);

        return redirect()->to('/buku');
    }
}