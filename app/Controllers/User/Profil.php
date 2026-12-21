<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserLinkModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Profil extends BaseController
{
    public function edit()
    {
        $uid = (int) session()->get('user_id');

        return view('user/profil', [
            'title'      => 'Edit Profil',
            'user'       => (new UserModel())->find($uid),
            'links'      => (new UserLinkModel())->grupMilikUser($uid),
            'presetLink' => UserLinkModel::daftarPreset(),
        ]);
    }

    public function update()
    {
        $uid   = (int) session()->get('user_id');
        $users = new UserModel();
        $user  = $users->find($uid);

        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'email'      => "required|valid_email|max_length[150]|is_unique[users.email,id,{$uid}]",
            'bio'        => 'permit_empty|max_length[500]',
            'avatar'     => 'is_image[avatar]|mime_in[avatar,image/png,image/jpeg,image/webp]|max_size[avatar,2048]',
            'password'   => 'permit_empty|min_length[6]',
            'konfirmasi' => 'matches[password]',
        ];
        $pesan = [
            'nama'       => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
            'email'      => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah dipakai akun lain.'],
            'avatar'     => ['is_image' => 'File harus berupa gambar.', 'mime_in' => 'Format avatar harus PNG, JPG, atau WEBP.', 'max_size' => 'Ukuran avatar maksimal 2 MB.'],
            'password'   => ['min_length' => 'Password baru minimal 6 karakter.'],
            'konfirmasi' => ['matches' => 'Konfirmasi password tidak sama.'],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ganti password wajib memasukkan password lama
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $lama = (string) $this->request->getPost('password_lama');
            if (! password_verify($lama, $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password lama salah.');
            }
        }

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'bio'   => $this->request->getPost('bio'),
        ];

        $avatarBaru = simpan_upload($this->request->getFile('avatar'), 'avatar');
        if ($avatarBaru) {
            hapus_upload($user['avatar'], 'avatar');
            $data['avatar'] = $avatarBaru;
        }

        if ($password !== '') {
            $data['password'] = $password; // di-hash otomatis oleh UserModel
        }

        $users->update($uid, $data);
        session()->set('nama', $data['nama']);

        return redirect()->to('/user/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function simpanLink()
    {
        $uid       = (int) session()->get('user_id');
        $linkModel = new UserLinkModel();

        if (! $linkModel->db->tableExists('user_links')) {
            return redirect()->to('/user/profil')->with('error', 'Tabel user_links belum tersedia. Jalankan php spark migrate terlebih dahulu.');
        }

        $rules = [
            'kategori'      => 'required|in_list[platform,medsos]',
            'nama_platform' => 'required|max_length[50]',
            'label'         => 'permit_empty|max_length[80]',
            'url'           => 'required|max_length[255]',
        ];
        $pesan = [
            'kategori'      => ['required' => 'Kategori wajib dipilih.', 'in_list' => 'Kategori tidak valid.'],
            'nama_platform' => ['required' => 'Pilih platform atau media sosial.'],
            'label'         => ['max_length' => 'Label/username maksimal 80 karakter.'],
            'url'           => ['required' => 'Link URL wajib diisi.', 'max_length' => 'URL maksimal 255 karakter.'],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->to('/user/profil#tautan-sosial')->withInput()->with('errors', $this->validator->getErrors());
        }

        $kategori = (string) $this->request->getPost('kategori');
        $platform = (string) $this->request->getPost('nama_platform');
        $preset   = UserLinkModel::daftarPreset();

        if (! isset($preset[$kategori][$platform])) {
            return redirect()->to('/user/profil#tautan-sosial')->withInput()->with('error', 'Platform yang dipilih tidak valid.');
        }

        $url = UserLinkModel::normalisasiUrl((string) $this->request->getPost('url'));
        if ($url === null) {
            return redirect()->to('/user/profil#tautan-sosial')->withInput()->with('error', 'Format URL tidak valid. Gunakan tautan http:// atau https://.');
        }

        // Batasi agar tidak spam (maks 20 tautan per akun)
        $jumlah = $linkModel->where('user_id', $uid)->countAllResults();
        if ($jumlah >= 20) {
            return redirect()->to('/user/profil#tautan-sosial')->with('error', 'Maksimal 20 tautan per profil.');
        }

        $label = trim((string) $this->request->getPost('label'));

        $linkModel->insert([
            'user_id'       => $uid,
            'kategori'      => $kategori,
            'nama_platform' => $platform,
            'label'         => $label !== '' ? $label : null,
            'url'           => $url,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/user/profil#tautan-sosial')->with('success', 'Tautan ' . $preset[$kategori][$platform]['nama'] . ' berhasil ditambahkan.');
    }

    public function hapusLink(int $id)
    {
        $uid       = (int) session()->get('user_id');
        $linkModel = new UserLinkModel();

        if (! $linkModel->db->tableExists('user_links')) {
            return redirect()->to('/user/profil')->with('error', 'Tabel user_links belum tersedia.');
        }

        $row = $linkModel->where('user_id', $uid)->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        $linkModel->delete($id);

        return redirect()->to('/user/profil#tautan-sosial')->with('success', 'Tautan berhasil dihapus.');
    }
}
