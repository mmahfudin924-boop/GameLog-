<?php

namespace App\Controllers;

use App\Models\GaleriModel;

class Galeri extends BaseController
{
    public function index()
    {
        return view('galeri/index', [
            'title'  => 'Galeri',
            'galeri' => (new GaleriModel())->semua(24),
        ]);
    }
}