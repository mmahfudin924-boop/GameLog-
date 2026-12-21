<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Galeri extends BaseController
{
    public function index()
    {
        $model = new GaleriModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('galeri.*, users.nama AS pengunggah, games.judul AS judul_game')
            ->join('users', 'users.id = galeri.user_id')
            ->join('games', 'games.id = galeri.game_id', 'left');

        if ($q !== '') {
            $model->groupStart()->like('galeri.caption', $q)->orLike('users.nama', $q)->groupEnd();
        }

        return view('admin/galeri/index', [
            'title'  => 'Moderasi Galeri',
            'galeri' => $model->orderBy('galeri.created_at', 'DESC')->paginate(12),
            'pager'  => $model->pager,
            'q'      => $q,
        ]);
    }

    public function hapus(int $id)
    {
        $row = (new GaleriModel())->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        hapus_upload($row['gambar'], 'galeri');
        (new GaleriModel())->delete($id);

        return redirect()->to('/admin/galeri')->with('success', 'Gambar dihapus.');
    }
}