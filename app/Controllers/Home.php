<?php

namespace App\Controllers;
use App\Models\BukuModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new BukuModel();
        $data['buku'] = $model->findAll();

        return view('home', $data);
    }
}