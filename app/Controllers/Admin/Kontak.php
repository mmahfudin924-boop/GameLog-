<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KontakModel;

class Kontak extends BaseController
{
    public function index()
    {
        $model = new KontakModel();

        return view('admin/kontak/index', [
            'title' => 'Pesan Masuk',
            'pesan' => $model->orderBy('id', 'DESC')->paginate(10),
            'pager' => $model->pager,
        ]);
    }

    public function hapus(int $id)
    {
        (new KontakModel())->delete($id);

        return redirect()->to('/admin/kontak')->with('success', 'Pesan dihapus.');
    }
}