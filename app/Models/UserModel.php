<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // created_at & updated_at diisi otomatis oleh MySQL
    protected $allowedFields = ['nama', 'email', 'password', 'role', 'bio', 'avatar'];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    // Hash password otomatis. Jika kosong saat update, password tidak diubah.
    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password']) && $data['data']['password'] !== '') {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    // Profil publik: tanpa password dan email
    public function profilPublik(int $id): ?array
    {
        return $this->select('id, nama, bio, avatar, created_at')->find($id);
    }

    // Jumlah user per role (dashboard admin)
    public function countByRole(): array
    {
        $hasil = ['admin' => 0, 'user' => 0];
        $rows  = $this->select('role, COUNT(*) AS jumlah')->groupBy('role')->findAll();
        foreach ($rows as $r) {
            $hasil[$r['role']] = (int) $r['jumlah'];
        }
        return $hasil;
    }

    // Pertumbuhan user per bulan, 12 bulan terakhir (grafik admin)
    public function pertumbuhanBulanan(): array
    {
    return $this->select("DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS jumlah")
        ->where('created_at >=', date('Y-m-d', strtotime('first day of -11 months')))
        ->groupBy('bulan')
        ->orderBy('bulan', 'ASC')
        ->findAll();
    }
}