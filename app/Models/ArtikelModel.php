<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtikelModel extends Model
{
    protected $table         = 'artikel';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'game_id', 'judul', 'isi', 'gambar'];

    private function dasar()
    {
        return $this->select('artikel.*, users.nama AS penulis, users.avatar AS avatar_penulis, games.judul AS judul_game')
            ->join('users', 'users.id = artikel.user_id')
            ->join('games', 'games.id = artikel.game_id', 'left');
    }

    public function semua(?int $limit = null): array
    {
        return $this->dasar()->orderBy('artikel.created_at', 'DESC')->findAll($limit ?? 0);
    }

    public function detail(int $id): ?array
    {
        return $this->dasar()->where('artikel.id', $id)->first();
    }

    public function milikUser(int $userId): array
    {
        return $this->dasar()->where('artikel.user_id', $userId)
            ->orderBy('artikel.created_at', 'DESC')->findAll();
    }
}