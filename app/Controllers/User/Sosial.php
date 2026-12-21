<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\BacklogModel;
use App\Models\FollowModel;
use App\Models\KomentarModel;
use App\Models\UserModel;

class Sosial extends BaseController
{
    public function follow(int $id)
    {
        $uid = (int) session()->get('user_id');

        if ($uid === $id) {
            return redirect()->back()->with('error', 'Kamu tidak bisa mengikuti dirimu sendiri.');
        }
        if (! (new UserModel())->find($id)) {
            return redirect()->to('/')->with('error', 'Pemain tidak ditemukan.');
        }

        (new FollowModel())->follow($uid, $id);

        return redirect()->to('/pemain/' . $id)->with('success', 'Kamu sekarang mengikuti pemain ini.');
    }

    public function unfollow(int $id)
    {
        (new FollowModel())->unfollow((int) session()->get('user_id'), $id);

        return redirect()->to('/pemain/' . $id)->with('success', 'Berhenti mengikuti.');
    }

    public function komentar()
    {
        $rules = [
            'artikel_id' => 'required|is_natural_no_zero|is_not_unique[artikel.id]',
            'isi'        => 'required|max_length[1000]',
        ];
        $pesan = [
            'artikel_id' => ['is_not_unique' => 'Artikel tidak ditemukan.'],
            'isi'        => ['required' => 'Komentar tidak boleh kosong.', 'max_length' => 'Komentar maksimal 1000 karakter.'],
        ];

        $artikelId = (int) $this->request->getPost('artikel_id');

        if (! $this->validate($rules, $pesan)) {
            return redirect()->to('/artikel/' . $artikelId)->withInput()->with('errors', $this->validator->getErrors());
        }

        (new KomentarModel())->insert([
            'user_id'    => (int) session()->get('user_id'),
            'artikel_id' => $artikelId,
            'isi'        => $this->request->getPost('isi'),
        ]);

        return redirect()->to('/artikel/' . $artikelId)->with('success', 'Komentar terkirim.');
    }

    // Feed aktivitas dari pemain yang di-follow
    public function feed()
    {
        $ids       = (new FollowModel())->idYangDifollow((int) session()->get('user_id'));
        $aktivitas = [];
        $artikel   = [];

        if ($ids) {
            $aktivitas = (new BacklogModel())
                ->select('backlog.*, users.nama AS pemain, games.judul')
                ->join('users', 'users.id = backlog.user_id')
                ->join('games', 'games.id = backlog.game_id')
                ->whereIn('backlog.user_id', $ids)
                ->orderBy('backlog.updated_at', 'DESC')
                ->findAll(15);

            $artikel = (new ArtikelModel())
                ->select('artikel.*, users.nama AS penulis')
                ->join('users', 'users.id = artikel.user_id')
                ->whereIn('artikel.user_id', $ids)
                ->orderBy('artikel.created_at', 'DESC')
                ->findAll(10);
        }

        return view('user/feed', [
            'title'     => 'Feed',
            'punyaIkut' => ! empty($ids),
            'aktivitas' => $aktivitas,
            'artikel'   => $artikel,
        ]);
    }
}