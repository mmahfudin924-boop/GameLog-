<?php

namespace App\Models;

use CodeIgniter\Model;

class BacklogModel extends Model
{
    public const STATUS = ['backlog', 'playing', 'completed', 'dropped'];

    protected $table         = 'backlog';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // updated_at diurus MySQL (ON UPDATE)
    protected $allowedFields = ['user_id', 'game_id', 'status', 'prioritas', 'rating', 'catatan'];

    // Backlog milik satu user, lengkap dengan data game
    public function milikUser(int $userId, ?string $status = null): array
    {
        $this->select('backlog.*, games.judul, games.genre, games.platform, games.cover')
            ->join('games', 'games.id = backlog.game_id')
            ->where('backlog.user_id', $userId);

        if ($status && in_array($status, self::STATUS, true)) {
            $this->where('backlog.status', $status);
        }

        return $this->orderBy('backlog.prioritas', 'ASC')
            ->orderBy('backlog.updated_at', 'DESC')
            ->findAll();
    }

    public function sudahAda(int $userId, int $gameId): bool
    {
        return $this->where(['user_id' => $userId, 'game_id' => $gameId])->countAllResults() > 0;
    }

    // Jumlah per status untuk satu user (keempat status selalu ada)
    public function hitungStatusUser(int $userId): array
    {
        $hasil = array_fill_keys(self::STATUS, 0);
        $rows  = $this->select('status, COUNT(*) AS jumlah')
            ->where('user_id', $userId)->groupBy('status')->findAll();
        foreach ($rows as $r) {
            $hasil[$r['status']] = (int) $r['jumlah'];
        }
        return $hasil;
    }

    // Jumlah per status untuk seluruh pengguna (grafik admin)
    public function hitungStatusSemua(): array
    {
        $hasil = array_fill_keys(self::STATUS, 0);
        $rows  = $this->select('status, COUNT(*) AS jumlah')->groupBy('status')->findAll();
        foreach ($rows as $r) {
            $hasil[$r['status']] = (int) $r['jumlah'];
        }
        return $hasil;
    }

    // Genre terpopuler berdasarkan jumlah backlog (grafik admin)
    public function genrePopuler(int $limit = 8): array
    {
        return $this->select('games.genre, COUNT(*) AS jumlah')
            ->join('games', 'games.id = backlog.game_id')
            ->groupBy('games.genre')
            ->orderBy('jumlah', 'DESC')
            ->findAll($limit);
    }

    // Aktivitas backlog terbaru dari semua pemain (dashboard tamu)
    public function terbaru(int $limit = 8): array
    {
        return $this->select('backlog.*, users.nama AS pemain, games.judul, games.cover')
            ->join('users', 'users.id = backlog.user_id')
            ->join('games', 'games.id = backlog.game_id')
            ->orderBy('backlog.updated_at', 'DESC')
            ->findAll($limit);
    }
}