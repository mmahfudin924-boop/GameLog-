<?php

namespace App\Controllers;

use App\Models\KontakModel;

class Kontak extends BaseController
{
    public function index()
    {
        return view('kontak/index', ['title' => 'Contact Us']);
    }

    public function kirim()
    {
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'pesan' => 'required|min_length[10]',
        ];
        $pesan = [
            'nama'  => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
            'email' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
            'pesan' => ['required' => 'Pesan wajib diisi.', 'min_length' => 'Pesan minimal 10 karakter.'],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new KontakModel())->insert([
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'pesan' => $this->request->getPost('pesan'),
        ]);

        return redirect()->to('/kontak')->with('success', 'Pesan terkirim. Terima kasih!');
    }
}