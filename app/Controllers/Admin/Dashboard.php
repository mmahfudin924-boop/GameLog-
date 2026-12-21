<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\BacklogModel;
use App\Models\GaleriModel;
use App\Models\GameModel;
use App\Models\KomentarModel;
use App\Models\KontakModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $users   = new UserModel();
        $backlog = new BacklogModel();

        // Pertumbuhan user: isi 12 bulan terakhir, bulan tanpa data bernilai 0
        $dataBulan = array_column($users->pertumbuhanBulanan(), 'jumlah', 'bulan');
        $bulan     = [];
        for ($i = 11; $i >= 0; $i--) {
            $kunci          = date('Y-m', strtotime("first day of -{$i} months"));
            $bulan[$kunci]  = (int) ($dataBulan[$kunci] ?? 0);
        }

        return view('admin/dashboard', [
            'title'     => 'Dashboard Admin',
            'statistik' => [
                'User'     => $users->countAll(),
                'Game'     => (new GameModel())->countAll(),
                'Backlog'  => $backlog->countAll(),
                'Artikel'  => (new ArtikelModel())->countAll(),
                'Galeri'   => (new GaleriModel())->countAll(),
                'Komentar' => (new KomentarModel())->countAll(),
                'Pesan'    => (new KontakModel())->countAll(),
            ],
            'status'    => $backlog->hitungStatusSemua(),
            'genre'     => $backlog->genrePopuler(8),
            'bulan'     => $bulan,
            'userBaru'  => $users->select('id, nama, email, role, created_at')->orderBy('id', 'DESC')->findAll(5),
            'pesanBaru' => (new KontakModel())->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}