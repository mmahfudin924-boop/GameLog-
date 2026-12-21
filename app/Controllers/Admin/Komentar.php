<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KomentarModel;

class Komentar extends BaseController
{
    public function index()
    {
        $model = new KomentarModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('komentar.*, users.nama AS penulis, artikel.judul AS judul_artikel')
            ->join('users', 'users.id = komentar.user_id')
            ->join('artikel', 'artikel.id = komentar.artikel_id');

        if ($q !== '') {
            $model->groupStart()->like('komentar.isi', $q)->orLike('users.nama', $q)->groupEnd();
        }

        return view('admin/komentar/index', [
            'title'    => 'Moderasi Komentar',
            'komentar' => $model->orderBy('komentar.created_at', 'DESC')->paginate(10),
            'pager'    => $model->pager,
            'q'        => $q,
        ]);
    }

    public function hapus(int $id)
    {
        (new KomentarModel())->delete($id);

        return redirect()->to('/admin/komentar')->with('success', 'Komentar dihapus.');
    }
}