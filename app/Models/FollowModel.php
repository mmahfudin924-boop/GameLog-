<?php

namespace App\Models;

use CodeIgniter\Model;

// Tabel follows memakai primary key gabungan, jadi operasi tulis
// memakai method khusus di bawah, bukan save()/update().
class FollowModel extends Model
{
    protected $table         = 'follows';
    protected $primaryKey    = 'follower_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['follower_id', 'following_id'];

    public function sudahFollow(int $follower, int $following): bool
    {
        return $this->where(['follower_id' => $follower, 'following_id' => $following])
            ->countAllResults() > 0;
    }

    // false jika follow diri sendiri atau sudah follow
    public function follow(int $follower, int $following): bool
    {
    if ($follower === $following || $this->sudahFollow($follower, $following)) {
        return false;
    }
    return (bool) $this->insert(['follower_id' => $follower, 'following_id' => $following], false);
    }
    
    public function unfollow(int $follower, int $following): bool
    {
        return $this->builder()
            ->where(['follower_id' => $follower, 'following_id' => $following])
            ->delete();
    }

    public function jumlahFollower(int $userId): int
    {
        return $this->where('following_id', $userId)->countAllResults();
    }

    public function jumlahFollowing(int $userId): int
    {
        return $this->where('follower_id', $userId)->countAllResults();
    }

    // ID semua user yang di-follow (untuk feed aktivitas)
    public function idYangDifollow(int $userId): array
    {
        return array_column(
            $this->select('following_id')->where('follower_id', $userId)->findAll(),
            'following_id'
        );
    }
}