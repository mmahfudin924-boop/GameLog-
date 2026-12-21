<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\GameModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Artikel extends BaseController
{
    private function aturan(): array
    {
        return [
            'judul'   => 'required|min_length[5]|max_length[200]',
            'isi'     => 'required|min_length[20]',
            'game_id' => 'permit_empty|is_not_unique[games.id]',
            'gambar'  => 'is_image[gambar]|mime_in[gambar,image/png,image/jpeg,image/webp]|max_size[gambar,2048]',
        ];
    }

    private function pesan(): array
    {
        return [
            'judul'   => ['required' => 'Judul wajib diisi.', 'min_length' => 'Judul minimal 5 karakter.'],
            'isi'     => ['required' => 'Isi artikel wajib diisi.', 'min_length' => 'Isi artikel minimal 20 karakter.'],
            'game_id' => ['is_not_unique' => 'Game tidak ditemukan.'],
            'gambar'  => ['is_image' => 'File harus berupa gambar.', 'mime_in' => 'Format gambar harus PNG, JPG, atau WEBP.', 'max_size' => 'Ukuran gambar maksimal 2 MB.'],
        ];
    }

    private function gameId(): ?int
    {
        $g = $this->request->getPost('game_id');
        return ($g === '' || $g === null) ? null : (int) $g;
    }

    private function cari(int $id): array
    {
        $row = (new ArtikelModel())->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $row;
    }

    public function index()
    {
        $model = new ArtikelModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('artikel.*, users.nama AS penulis, games.judul AS judul_game')
            ->join('users', 'users.id = artikel.user_id')
            ->join('games', 'games.id = artikel.game_id', 'left');

        if ($q !== '') {
            $model->groupStart()->like('artikel.judul', $q)->orLike('users.nama', $q)->groupEnd();
        }

        return view('admin/artikel/index', [
            'title'   => 'Kelola Artikel',
            'artikel' => $model->orderBy('artikel.created_at', 'DESC')->paginate(10),
            'pager'   => $model->pager,
            'q'       => $q,
        ]);
    }

    public function tambah()
    {
        return view('admin/artikel/form', [
            'title' => 'Tambah Artikel',
            'mode'  => 'tambah',
            'row'   => [],
            'games' => (new GameModel())->orderBy('judul')->findAll(),
        ]);
    }

    public function simpan()
    {
        if (! $this->validate($this->aturan(), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ArtikelModel())->insert([
            'user_id' => (int) session()->get('user_id'), // penulis = admin yang login
            'game_id' => $this->gameId(),
            'judul'   => $this->request->getPost('judul'),
            'isi'     => $this->request->getPost('isi'),
            'gambar'  => simpan_upload($this->request->getFile('gambar'), 'artikel'),
        ]);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/artikel/form', [
            'title' => 'Edit Artikel',
            'mode'  => 'edit',
            'row'   => $this->cari($id),
            'games' => (new GameModel())->orderBy('judul')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $row = $this->cari($id);

        if (! $this->validate($this->aturan(), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'game_id' => $this->gameId(),
            'judul'   => $this->request->getPost('judul'),
            'isi'     => $this->request->getPost('isi'),
        ];

        $baru = simpan_upload($this->request->getFile('gambar'), 'artikel');
        if ($baru) {
            hapus_upload($row['gambar'], 'artikel');
            $data['gambar'] = $baru;
        }

        (new ArtikelModel())->update($id, $data);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel diperbarui.');
    }

    public function hapus(int $id)
    {
        $row = $this->cari($id);
        hapus_upload($row['gambar'], 'artikel');
        (new ArtikelModel())->delete($id); // komentarnya ikut terhapus (CASCADE)

        return redirect()->to('/admin/artikel')->with('success', 'Artikel dihapus.');
    }
}