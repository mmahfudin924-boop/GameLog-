<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\GaleriModel;
use App\Models\GameModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Galeri extends BaseController
{
    private function pesan(): array
    {
        return [
            'gambar'  => [
                'uploaded' => 'Pilih gambar terlebih dahulu.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format gambar harus PNG, JPG, atau WEBP.',
                'max_size' => 'Ukuran gambar maksimal 2 MB.',
            ],
            'caption' => ['max_length' => 'Caption maksimal 255 karakter.'],
            'game_id' => ['is_not_unique' => 'Game tidak ditemukan.'],
        ];
    }

    private function milik(int $id): array
    {
        $row = (new GaleriModel())->where('user_id', (int) session()->get('user_id'))->find($id);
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
        return view('user/galeri/index', [
            'title'  => 'Galeri Saya',
            'galeri' => (new GaleriModel())->milikUser((int) session()->get('user_id')),
        ]);
    }

    public function tambah()
    {
        return view('user/galeri/form', [
            'title' => 'Unggah Screenshot',
            'mode'  => 'tambah',
            'row'   => [],
            'games' => (new GameModel())->orderBy('judul')->findAll(),
        ]);
    }

    public function simpan()
    {
        $rules = [
            'gambar'  => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/png,image/jpeg,image/webp]|max_size[gambar,2048]',
            'caption' => 'permit_empty|max_length[255]',
            'game_id' => 'permit_empty|is_not_unique[games.id]',
        ];

        if (! $this->validate($rules, $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = simpan_upload($this->request->getFile('gambar'), 'galeri');

        (new GaleriModel())->insert([
            'user_id' => (int) session()->get('user_id'),
            'game_id' => $this->gameId(),
            'gambar'  => $nama,
            'caption' => $this->request->getPost('caption'),
        ]);

        return redirect()->to('/user/galeri')->with('success', 'Screenshot berhasil diunggah.');
    }

    public function edit(int $id)
    {
        return view('user/galeri/form', [
            'title' => 'Edit Screenshot',
            'mode'  => 'edit',
            'row'   => $this->milik($id),
            'games' => (new GameModel())->orderBy('judul')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $row = $this->milik($id);

        $rules = [
            'gambar'  => 'is_image[gambar]|mime_in[gambar,image/png,image/jpeg,image/webp]|max_size[gambar,2048]',
            'caption' => 'permit_empty|max_length[255]',
            'game_id' => 'permit_empty|is_not_unique[games.id]',
        ];

        if (! $this->validate($rules, $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'game_id' => $this->gameId(),
            'caption' => $this->request->getPost('caption'),
        ];

        $baru = simpan_upload($this->request->getFile('gambar'), 'galeri');
        if ($baru) {
            hapus_upload($row['gambar'], 'galeri');
            $data['gambar'] = $baru;
        }

        (new GaleriModel())->update($id, $data);

        return redirect()->to('/user/galeri')->with('success', 'Screenshot diperbarui.');
    }

    public function hapus(int $id)
    {
        $row = $this->milik($id);
        hapus_upload($row['gambar'], 'galeri');
        (new GaleriModel())->delete($id);

        return redirect()->to('/user/galeri')->with('success', 'Screenshot dihapus.');
    }
}