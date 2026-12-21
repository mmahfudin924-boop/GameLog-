<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\GameModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Artikel extends BaseController
{
    private function pesan(): array
    {
        return [
            'judul'   => ['required' => 'Judul wajib diisi.', 'min_length' => 'Judul minimal 5 karakter.'],
            'isi'     => ['required' => 'Isi artikel wajib diisi.', 'min_length' => 'Isi artikel minimal 20 karakter.'],
            'game_id' => ['is_not_unique' => 'Game tidak ditemukan.'],
            'gambar'  => [
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format gambar harus PNG, JPG, atau WEBP.',
                'max_size' => 'Ukuran gambar maksimal 2 MB.',
            ],
        ];
    }

    private function aturan(): array
    {
        return [
            'judul'   => 'required|min_length[5]|max_length[200]',
            'isi'     => 'required|min_length[20]',
            'game_id' => 'permit_empty|is_not_unique[games.id]',
            'gambar'  => 'is_image[gambar]|mime_in[gambar,image/png,image/jpeg,image/webp]|max_size[gambar,2048]',
        ];
    }

    private function milik(int $id): array
    {
        $row = (new ArtikelModel())->where('user_id', (int) session()->get('user_id'))->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $row;
    }

    private function gameId(): ?int
    {
        $g = $this->request->getPost('game_id');
        return ($g === '' || $g === null) ? null : (int) $g;
    }

    public function index()
    {
        return view('user/artikel/index', [
            'title'   => 'Artikel Saya',
            'artikel' => (new ArtikelModel())->milikUser((int) session()->get('user_id')),
        ]);
    }

    public function tambah()
    {
        return view('user/artikel/form', [
            'title' => 'Tulis Artikel',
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

        $model = new ArtikelModel();
        $model->insert([
            'user_id' => (int) session()->get('user_id'),
            'game_id' => $this->gameId(),
            'judul'   => $this->request->getPost('judul'),
            'isi'     => $this->request->getPost('isi'),
            'gambar'  => simpan_upload($this->request->getFile('gambar'), 'artikel'),
        ]);

        // Kabari komunitas di Discord
        discord_kirim(
            'Artikel baru: ' . $this->request->getPost('judul'),
            'oleh ' . session()->get('nama') . "\n" . ringkas((string) $this->request->getPost('isi'), 200),
            base_url('artikel/' . $model->getInsertID()),
            0x57F287
        );

        return redirect()->to('/user/artikel')->with('success', 'Artikel berhasil dipublikasikan.');
    }

    public function edit(int $id)
    {
        return view('user/artikel/form', [
            'title' => 'Edit Artikel',
            'mode'  => 'edit',
            'row'   => $this->milik($id),
            'games' => (new GameModel())->orderBy('judul')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $row = $this->milik($id);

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

        return redirect()->to('/user/artikel')->with('success', 'Artikel diperbarui.');
    }

    public function hapus(int $id)
    {
        $row = $this->milik($id);
        hapus_upload($row['gambar'], 'artikel');
        (new ArtikelModel())->delete($id);

        return redirect()->to('/user/artikel')->with('success', 'Artikel dihapus.');
    }
}