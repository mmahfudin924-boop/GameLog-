<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use App\Models\KomentarModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Artikel extends BaseController
{
    public function index()
    {
        return view('artikel/index', [
            'title'   => 'Artikel',
            'artikel' => (new ArtikelModel())->semua(),
        ]);
    }

    public function detail(int $id)
    {
        $artikel = (new ArtikelModel())->detail($id);
        if (! $artikel) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('artikel/detail', [
            'title'    => $artikel['judul'],
            'artikel'  => $artikel,
            'komentar' => (new KomentarModel())->byArtikel($id),
        ]);
    }
}