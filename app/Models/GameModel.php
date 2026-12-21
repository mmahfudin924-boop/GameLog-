<?php

namespace App\Models;

use CodeIgniter\Model;

class GameModel extends Model
{
    protected $table         = 'games';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['judul', 'genre', 'platform', 'tahun', 'cover', 'deskripsi'];

    // Katalog dengan pencarian dan filter (semua parameter opsional)
    public function cari(?string $kata = null, ?string $genre = null, ?string $platform = null)
    {
        if ($kata) {
            $this->like('judul', $kata);
        }
        if ($genre) {
            $this->where('genre', $genre);
        }
        if ($platform) {
            $this->where('platform', $platform);
        }
        return $this->orderBy('judul', 'ASC');
    }

    public function daftarGenre(): array
    {
        return array_column($this->select('genre')->distinct()->orderBy('genre')->findAll(), 'genre');
    }

    public function daftarPlatform(): array
    {
        return array_column($this->select('platform')->distinct()->orderBy('platform')->findAll(), 'platform');
    }

    // Game paling banyak masuk backlog pemain
    public function populer(int $limit = 6): array
    {
        return $this->select('games.*, COUNT(backlog.id) AS jumlah_pemain')
            ->join('backlog', 'backlog.game_id = games.id', 'left')
            ->groupBy('games.id')
            ->orderBy('jumlah_pemain', 'DESC')
            ->orderBy('games.judul', 'ASC')
            ->findAll($limit);
    }
}