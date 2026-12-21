<?php

namespace App\Models;

use CodeIgniter\Model;

class GaleriModel extends Model
{
    protected $table         = 'galeri';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'game_id', 'gambar', 'caption'];

    private function dasar()
    {
        return $this->select('galeri.*, users.nama AS pengunggah, games.judul AS judul_game')
            ->join('users', 'users.id = galeri.user_id')
            ->join('games', 'games.id = galeri.game_id', 'left');
    }

    public function semua(?int $limit = null): array
    {
        return $this->dasar()->orderBy('galeri.created_at', 'DESC')->findAll($limit ?? 0);
    }

    public function milikUser(int $userId): array
    {
        return $this->dasar()->where('galeri.user_id', $userId)
            ->orderBy('galeri.created_at', 'DESC')->findAll();
    }
}