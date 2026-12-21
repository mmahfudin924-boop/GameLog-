<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\BacklogModel;
use App\Models\GameModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Backlog extends BaseController
{
    private function aturan(): array
    {
        return [
            'status'    => 'required|in_list[backlog,playing,completed,dropped]',
            'prioritas' => 'required|in_list[1,2,3,4,5]',
            'rating'    => 'permit_empty|is_natural_no_zero|less_than_equal_to[10]',
            'catatan'   => 'permit_empty|max_length[1000]',
        ];
    }

    private function pesan(): array
    {
        return [
            'game_id'   => ['required' => 'Pilih game terlebih dahulu.', 'is_not_unique' => 'Game tidak ditemukan.'],
            'status'    => ['required' => 'Status wajib dipilih.', 'in_list' => 'Status tidak valid.'],
            'prioritas' => ['required' => 'Prioritas wajib dipilih.', 'in_list' => 'Prioritas harus 1 sampai 5.'],
            'rating'    => ['is_natural_no_zero' => 'Rating harus angka 1 sampai 10.', 'less_than_equal_to' => 'Rating maksimal 10.'],
            'catatan'   => ['max_length' => 'Catatan maksimal 1000 karakter.'],
        ];
    }

    private function dataForm(): array
    {
        $rating = $this->request->getPost('rating');

        return [
            'status'    => $this->request->getPost('status'),
            'prioritas' => (int) $this->request->getPost('prioritas'),
            'rating'    => ($rating === '' || $rating === null) ? null : (int) $rating,
            'catatan'   => $this->request->getPost('catatan'),
        ];
    }

    // Ambil backlog milik user yang login; 404 jika bukan miliknya
    private function milik(int $id): array
    {
        $row = (new BacklogModel())->where('user_id', (int) session()->get('user_id'))->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $row;
    }

    public function index()
    {
        $status = (string) $this->request->getGet('status');

        return view('user/backlog/index', [
            'title'  => 'Backlog Saya',
            'status' => $status,
            'daftar' => (new BacklogModel())->milikUser((int) session()->get('user_id'), $status ?: null),
        ]);
    }

    public function tambah()
    {
        return view('user/backlog/form', [
            'title'     => 'Tambah ke Backlog',
            'mode'      => 'tambah',
            'row'       => [],
            'games'     => (new GameModel())->orderBy('judul')->findAll(),
            'gamePilih' => (int) $this->request->getGet('game'),
        ]);
    }

    public function simpan()
    {
        $uid   = (int) session()->get('user_id');
        $rules = $this->aturan() + ['game_id' => 'required|is_natural_no_zero|is_not_unique[games.id]'];

        if (! $this->validate($rules, $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gameId  = (int) $this->request->getPost('game_id');
        $backlog = new BacklogModel();

        if ($backlog->sudahAda($uid, $gameId)) {
            return redirect()->back()->withInput()->with('error', 'Game ini sudah ada di backlog kamu.');
        }

        $backlog->insert(['user_id' => $uid, 'game_id' => $gameId] + $this->dataForm());

        return redirect()->to('/user/backlog')->with('success', 'Game ditambahkan ke backlog.');
    }

    public function edit(int $id)
    {
        $row = $this->milik($id);

        return view('user/backlog/form', [
            'title'     => 'Edit Backlog',
            'mode'      => 'edit',
            'row'       => $row,
            'games'     => (new GameModel())->orderBy('judul')->findAll(),
            'gamePilih' => (int) $row['game_id'],
        ]);
    }

    public function update(int $id)
    {
        $this->milik($id);

        if (! $this->validate($this->aturan(), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new BacklogModel())->update($id, $this->dataForm());

        return redirect()->to('/user/backlog')->with('success', 'Backlog diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->milik($id);
        (new BacklogModel())->delete($id);

        return redirect()->to('/user/backlog')->with('success', 'Game dihapus dari backlog.');
    }
}