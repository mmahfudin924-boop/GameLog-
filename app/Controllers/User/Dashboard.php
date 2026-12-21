<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\BacklogModel;
use App\Models\FollowModel;
use App\Models\GaleriModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $uid     = (int) session()->get('user_id');
        $backlog = new BacklogModel();
        $follow  = new FollowModel();

        $status = $backlog->hitungStatusUser($uid);

        return view('user/dashboard', [
            'title'        => 'Dashboard Saya',
            'status'       => $status,
            'total'        => array_sum($status),
            'sedangMain'   => $backlog->milikUser($uid, 'playing'),
            'jmlArtikel'   => (new ArtikelModel())->where('user_id', $uid)->countAllResults(),
            'jmlGaleri'    => (new GaleriModel())->where('user_id', $uid)->countAllResults(),
            'jmlFollower'  => $follow->jumlahFollower($uid),
            'jmlFollowing' => $follow->jumlahFollowing($uid),
        ]);
    }
}