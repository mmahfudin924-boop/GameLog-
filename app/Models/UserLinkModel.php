<?php

namespace App\Models;

use CodeIgniter\Model;

class UserLinkModel extends Model
{
    protected $table         = 'user_links';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'kategori', 'nama_platform', 'label', 'url', 'created_at'];

    // Daftar preset platform game dan media sosial (ikon Bootstrap Icons + warna aksen)
    public static function daftarPreset(): array
    {
        return [
            'platform' => [
                'steam'       => ['nama' => 'Steam',       'icon' => 'bi-steam',         'color' => '#1b2838', 'placeholder' => 'https://steamcommunity.com/id/username'],
                'epic'        => ['nama' => 'Epic Games',  'icon' => 'bi-controller',    'color' => '#2f2f2f', 'placeholder' => 'https://store.epicgames.com/u/username'],
                'playstation' => ['nama' => 'PlayStation', 'icon' => 'bi-playstation',   'color' => '#00439c', 'placeholder' => 'https://psnprofiles.com/username'],
                'xbox'        => ['nama' => 'Xbox',        'icon' => 'bi-xbox',          'color' => '#107c10', 'placeholder' => 'https://www.xbox.com/play/user/gamertag'],
                'nintendo'    => ['nama' => 'Nintendo',    'icon' => 'bi-nintendo-switch','color' => '#e60012', 'placeholder' => 'https://my.nintendo.com/'],
                'battlenet'   => ['nama' => 'Battle.net',  'icon' => 'bi-joystick',      'color' => '#00aeff', 'placeholder' => 'https://battle.net/'],
                'riot'        => ['nama' => 'Riot Games',  'icon' => 'bi-trophy-fill',   'color' => '#d13639', 'placeholder' => 'https://tracker.gg/valorant/profile/...'],
                'gog'         => ['nama' => 'GOG',         'icon' => 'bi-disc-fill',     'color' => '#78387b', 'placeholder' => 'https://www.gog.com/u/username'],
                'other_game'  => ['nama' => 'Platform Lain','icon' => 'bi-link-45deg',   'color' => '#4f46e5', 'placeholder' => 'https://contoh.com/profil'],
            ],
            'medsos' => [
                'discord'   => ['nama' => 'Discord',   'icon' => 'bi-discord',   'color' => '#5865f2', 'placeholder' => 'https://discord.com/users/id'],
                'instagram' => ['nama' => 'Instagram', 'icon' => 'bi-instagram', 'color' => '#e1306c', 'placeholder' => 'https://instagram.com/username'],
                'twitter'   => ['nama' => 'X / Twitter','icon' => 'bi-twitter-x','color' => '#111827', 'placeholder' => 'https://x.com/username'],
                'youtube'   => ['nama' => 'YouTube',   'icon' => 'bi-youtube',   'color' => '#ff0000', 'placeholder' => 'https://youtube.com/@channel'],
                'twitch'    => ['nama' => 'Twitch',    'icon' => 'bi-twitch',    'color' => '#9146ff', 'placeholder' => 'https://twitch.tv/username'],
                'tiktok'    => ['nama' => 'TikTok',    'icon' => 'bi-tiktok',    'color' => '#111827', 'placeholder' => 'https://tiktok.com/@username'],
                'facebook'  => ['nama' => 'Facebook',  'icon' => 'bi-facebook',  'color' => '#1877f2', 'placeholder' => 'https://facebook.com/username'],
                'github'    => ['nama' => 'GitHub',    'icon' => 'bi-github',    'color' => '#24292e', 'placeholder' => 'https://github.com/username'],
                'website'   => ['nama' => 'Website',   'icon' => 'bi-globe2',    'color' => '#0ea5e9', 'placeholder' => 'https://websitekamu.com'],
            ],
        ];
    }

    // Ambil metadata ikon & warna dari key preset
    public static function infoPreset(string $kategori, string $key): array
    {
        $preset = self::daftarPreset();

        return $preset[$kategori][$key] ?? [
            'nama'  => ucfirst(str_replace('_', ' ', $key)),
            'icon'  => $kategori === 'platform' ? 'bi-controller' : 'bi-link-45deg',
            'color' => '#4f46e5',
        ];
    }

    // Validasi dan normalisasi URL (hanya izinkan http/https)
    public static function normalisasiUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // Jika user mengetik tanpa skema (misal: steamcommunity.com/id/abc), tambahkan https://
        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return $url;
    }

    // Semua link milik user, urut berdasarkan kategori lalu ID
    public function milikUser(int $userId): array
    {
        if (! $this->db->tableExists($this->table)) {
            return [];
        }

        return $this->where('user_id', $userId)
            ->orderBy('kategori', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    // Link milik user dikelompokkan: ['platform' => [...], 'medsos' => [...]]
    public function grupMilikUser(int $userId): array
    {
        $grup = ['platform' => [], 'medsos' => []];
        foreach ($this->milikUser($userId) as $row) {
            $kat = ($row['kategori'] === 'medsos') ? 'medsos' : 'platform';
            $grup[$kat][] = $row;
        }

        return $grup;
    }
}
