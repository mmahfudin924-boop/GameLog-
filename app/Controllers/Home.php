<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use App\Models\BacklogModel;
use App\Models\GameModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    // Dashboard publik
    public function index()
    {
        $game    = new GameModel();
        $backlog = new BacklogModel();

        return view('home/index', [
            'title'     => 'Dashboard',
            'statistik' => [
                'Pemain'  => (new UserModel())->countAll(),
                'Game'    => $game->countAll(),
                'Backlog' => $backlog->countAll(),
                'Artikel' => (new ArtikelModel())->countAll(),
            ],
            'populer' => $game->populer(6),
            'terbaru' => $backlog->terbaru(6),
            'artikel' => (new ArtikelModel())->semua(3),
        ]);
    }

    // Katalog game dengan pencarian, filter, dan paginasi
    public function game()
    {
        $model = new GameModel();

        $q        = trim((string) $this->request->getGet('q'));
        $genre    = (string) $this->request->getGet('genre');
        $platform = (string) $this->request->getGet('platform');

        $daftarGenre    = $model->daftarGenre();
        $daftarPlatform = $model->daftarPlatform();
        if (! in_array('HP', $daftarPlatform, true)) {
            $daftarPlatform[] = 'HP';
        }

        $games = $model->cari($q ?: null, $genre ?: null, $platform ?: null)->paginate(12);

        return view('home/game', [
            'title'          => 'Katalog Game',
            'games'          => $games,
            'pager'          => $model->pager,
            'q'              => $q,
            'genre'          => $genre,
            'platform'       => $platform,
            'daftarGenre'    => $daftarGenre,
            'daftarPlatform' => $daftarPlatform,
        ]);
    }

    public function detailGame(int $id)
    {
        $game = (new GameModel())->find($id);
        if (! $game) {
            throw PageNotFoundException::forPageNotFound();
        }

        $pemain = (new BacklogModel())
            ->select('backlog.status, backlog.rating, users.id AS user_id, users.nama')
            ->join('users', 'users.id = backlog.user_id')
            ->where('backlog.game_id', $id)
            ->orderBy('users.nama')
            ->findAll();

        return view('home/detail_game', [
            'title'  => $game['judul'],
            'game'   => $game,
            'pemain' => $pemain,
        ]);
    }
}