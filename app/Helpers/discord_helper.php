<?php

// Kirim notifikasi embed ke channel Discord lewat webhook.
// Gagal dikirim tidak boleh merusak website, jadi hasilnya hanya true/false.
if (! function_exists('discord_kirim')) {
    function discord_kirim(string $judul, string $deskripsi, string $url = '', int $warna = 0x5865F2): bool
    {
        $webhook = (string) env('discord.webhook');
        if ($webhook === '') {
            return false;
        }

        $embed = [
            'title'       => mb_strimwidth($judul, 0, 250, '...'),
            'description' => mb_strimwidth($deskripsi, 0, 300, '...'),
            'color'       => $warna,
            'timestamp'   => date('c'),
        ];
        if ($url !== '') {
            $embed['url'] = $url;
        }

        try {
            $res = \Config\Services::curlrequest(['timeout' => 3, 'http_errors' => false])
                ->post($webhook, ['json' => [
                    'username'         => 'Backlog Game',
                    'embeds'           => [$embed],
                    // Mencegah @everyone atau @role dari isi artikel yang diketik user
                    'allowed_mentions' => ['parse' => []],
                ]]);

            return $res->getStatusCode() >= 200 && $res->getStatusCode() < 300;
        } catch (\Throwable $e) {
            log_message('error', 'Discord webhook gagal: ' . $e->getMessage());
            return false;
        }
    }
}
