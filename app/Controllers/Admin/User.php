<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\GaleriModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class User extends BaseController
{
    private function pesan(): array
    {
        return [
            'nama'     => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
            'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah dipakai akun lain.'],
            'role'     => ['required' => 'Role wajib dipilih.', 'in_list' => 'Role tidak valid.'],
            'password' => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 6 karakter.'],
            'bio'      => ['max_length' => 'Bio maksimal 500 karakter.'],
            'avatar'   => ['is_image' => 'File harus berupa gambar.', 'mime_in' => 'Format avatar harus PNG, JPG, atau WEBP.', 'max_size' => 'Ukuran avatar maksimal 2 MB.'],
        ];
    }

    private function cari(int $id): array
    {
        $user = (new UserModel())->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $user;
    }

    public function index()
    {
        $model = new UserModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('id, nama, email, role, avatar, created_at');
        if ($q !== '') {
            $model->groupStart()->like('nama', $q)->orLike('email', $q)->groupEnd();
        }

        return view('admin/user/index', [
            'title' => 'Kelola User',
            'users' => $model->orderBy('id', 'DESC')->paginate(10),
            'pager' => $model->pager,
            'q'     => $q,
        ]);
    }

    public function tambah()
    {
        return view('admin/user/form', ['title' => 'Tambah User', 'mode' => 'tambah', 'row' => []]);
    }

    public function simpan()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,user]',
            'bio'      => 'permit_empty|max_length[500]',
            'avatar'   => 'is_image[avatar]|mime_in[avatar,image/png,image/jpeg,image/webp]|max_size[avatar,2048]',
        ];

        if (! $this->validate($rules, $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // di-hash oleh UserModel
            'role'     => $this->request->getPost('role'),
            'bio'      => $this->request->getPost('bio'),
            'avatar'   => simpan_upload($this->request->getFile('avatar'), 'avatar'),
        ]);

        return redirect()->to('/admin/user')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/user/form', ['title' => 'Edit User', 'mode' => 'edit', 'row' => $this->cari($id)]);
    }

    public function update(int $id)
    {
        $user = $this->cari($id);

        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]",
            'role'     => 'required|in_list[admin,user]',
            'password' => 'permit_empty|min_length[6]',
            'bio'      => 'permit_empty|max_length[500]',
            'avatar'   => 'is_image[avatar]|mime_in[avatar,image/png,image/jpeg,image/webp]|max_size[avatar,2048]',
        ];

        if (! $this->validate($rules, $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role'  => $this->request->getPost('role'),
            'bio'   => $this->request->getPost('bio'),
        ];

        // Admin tidak boleh menurunkan role dirinya sendiri (agar tidak terkunci)
        $diriSendiri = $id === (int) session()->get('user_id');
        if ($diriSendiri) {
            $data['role'] = $user['role'];
        }

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password'] = $password;
        }

        $avatarBaru = simpan_upload($this->request->getFile('avatar'), 'avatar');
        if ($avatarBaru) {
            hapus_upload($user['avatar'], 'avatar');
            $data['avatar'] = $avatarBaru;
        }

        (new UserModel())->update($id, $data);

        if ($diriSendiri) {
            session()->set('nama', $data['nama']);
        }

        return redirect()->to('/admin/user')->with('success', 'Data user diperbarui.');
    }

    public function hapus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/user')->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $user = $this->cari($id);

        // Baris galeri dan artikel ikut terhapus oleh database (CASCADE),
        // tetapi file gambarnya harus dihapus manual.
        foreach ((new GaleriModel())->where('user_id', $id)->findAll() as $g) {
            hapus_upload($g['gambar'], 'galeri');
        }
        foreach ((new ArtikelModel())->where('user_id', $id)->findAll() as $a) {
            hapus_upload($a['gambar'], 'artikel');
        }
        hapus_upload($user['avatar'], 'avatar');

        (new UserModel())->delete($id);

        return redirect()->to('/admin/user')->with('success', 'User dan seluruh datanya dihapus.');
    }
}