<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GameModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Game extends BaseController
{
    private function aturan(): array
    {
        $maks = (int) date('Y') + 2;

        return [
            'judul'     => 'required|min_length[2]|max_length[150]',
            'genre'     => 'required|max_length[60]',
            'platform'  => 'required|max_length[60]',
            'tahun'     => "permit_empty|is_natural_no_zero|greater_than_equal_to[1970]|less_than_equal_to[{$maks}]",
            'deskripsi' => 'permit_empty|max_length[3000]',
            'cover'     => 'is_image[cover]|mime_in[cover,image/png,image/jpeg,image/webp]|max_size[cover,2048]',
        ];
    }

    private function pesan(): array
    {
        return [
            'judul'    => ['required' => 'Judul wajib diisi.', 'min_length' => 'Judul minimal 2 karakter.'],
            'genre'    => ['required' => 'Genre wajib diisi.'],
            'platform' => ['required' => 'Platform wajib diisi.'],
            'tahun'    => ['is_natural_no_zero' => 'Tahun harus berupa angka.', 'greater_than_equal_to' => 'Tahun minimal 1970.', 'less_than_equal_to' => 'Tahun terlalu jauh ke depan.'],
            'cover'    => ['is_image' => 'File harus berupa gambar.', 'mime_in' => 'Format cover harus PNG, JPG, atau WEBP.', 'max_size' => 'Ukuran cover maksimal 2 MB.'],
        ];
    }

    private function dataForm(): array
    {
        $tahun = $this->request->getPost('tahun');

        return [
            'judul'     => $this->request->getPost('judul'),
            'genre'     => $this->request->getPost('genre'),
            'platform'  => $this->request->getPost('platform'),
            'tahun'     => ($tahun === '' || $tahun === null) ? null : (int) $tahun,
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];
    }

    private function cari(int $id): array
    {
        $game = (new GameModel())->find($id);
        if (! $game) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $game;
    }

    public function index()
    {
        $model = new GameModel();
        $q     = trim((string) $this->request->getGet('q'));

        if ($q !== '') {
            $model->groupStart()->like('judul', $q)->orLike('genre', $q)->orLike('platform', $q)->groupEnd();
        }

        return view('admin/game/index', [
            'title' => 'Kelola Game',
            'games' => $model->orderBy('judul')->paginate(10),
            'pager' => $model->pager,
            'q'     => $q,
        ]);
    }

    public function tambah()
    {
        return view('admin/game/form', ['title' => 'Tambah Game', 'mode' => 'tambah', 'row' => []]);
    }

    public function simpan()
    {
        if (! $this->validate($this->aturan(), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new GameModel())->insert($this->dataForm() + [
            'cover' => simpan_upload($this->request->getFile('cover'), 'cover'),
        ]);

        return redirect()->to('/admin/game')->with('success', 'Game ditambahkan ke katalog.');
    }

    public function edit(int $id)
    {
        return view('admin/game/form', ['title' => 'Edit Game', 'mode' => 'edit', 'row' => $this->cari($id)]);
    }

    public function update(int $id)
    {
        $game = $this->cari($id);

        if (! $this->validate($this->aturan(), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->dataForm();

        $baru = simpan_upload($this->request->getFile('cover'), 'cover');
        if ($baru) {
            hapus_upload($game['cover'], 'cover');
            $data['cover'] = $baru;
        }

        (new GameModel())->update($id, $data);

        return redirect()->to('/admin/game')->with('success', 'Game diperbarui.');
    }

    public function hapus(int $id)
    {
        $game = $this->cari($id);
        hapus_upload($game['cover'], 'cover');

        // Backlog yang memuat game ini ikut terhapus (CASCADE);
        // artikel dan galeri hanya dikosongkan relasi game-nya (SET NULL).
        (new GameModel())->delete($id);

        return redirect()->to('/admin/game')->with('success', 'Game dihapus dari katalog.');
    }
}