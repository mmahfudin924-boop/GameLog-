<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use App\Models\BacklogModel;
use App\Models\FollowModel;
use App\Models\GaleriModel;
use App\Models\UserLinkModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Profil extends BaseController
{
    // Profil publik pemain: /pemain/(id)
    public function publik(int $id)
    {
        $pemain = (new UserModel())->profilPublik($id);
        if (! $pemain) {
            throw PageNotFoundException::forPageNotFound();
        }

        $follow  = new FollowModel();
        $idLogin = (int) session()->get('user_id');

        return view('profil/publik', [
            'title'        => $pemain['nama'],
            'pemain'       => $pemain,
            'links'        => (new UserLinkModel())->grupMilikUser($id),
            'backlog'      => (new BacklogModel())->milikUser($id),
            'artikel'      => (new ArtikelModel())->milikUser($id),
            'galeri'       => (new GaleriModel())->milikUser($id),
            'jmlFollower'  => $follow->jumlahFollower($id),
            'jmlFollowing' => $follow->jumlahFollowing($id),
            'bolehFollow'  => $idLogin > 0 && $idLogin !== $id,
            'sudahFollow'  => $idLogin > 0 ? $follow->sudahFollow($idLogin, $id) : false,
        ]);
    }
}
