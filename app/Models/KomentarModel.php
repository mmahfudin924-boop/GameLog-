<?php

namespace App\Models;

use CodeIgniter\Model;

class KomentarModel extends Model
{
    protected $table         = 'komentar';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'artikel_id', 'isi'];

    public function byArtikel(int $artikelId): array
    {
        return $this->select('komentar.*, users.nama AS penulis, users.avatar')
            ->join('users', 'users.id = komentar.user_id')
            ->where('komentar.artikel_id', $artikelId)
            ->orderBy('komentar.created_at', 'ASC')
            ->findAll();
    }

    // Daftar untuk moderasi admin
    public function untukModerasi(): array
    {
        return $this->select('komentar.*, users.nama AS penulis, artikel.judul AS judul_artikel')
            ->join('users', 'users.id = komentar.user_id')
            ->join('artikel', 'artikel.id = komentar.artikel_id')
            ->orderBy('komentar.created_at', 'DESC')
            ->findAll();
    }
}