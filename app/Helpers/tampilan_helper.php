<?php

// Badge pill modern untuk status backlog
if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $label = [
            'backlog'   => 'Backlog',
            'playing'   => 'Playing',
            'completed' => 'Completed',
            'dropped'   => 'Dropped',
        ];
        $kelas = in_array($status, ['backlog', 'playing', 'completed', 'dropped'], true)
            ? $status
            : 'backlog';

        return '<span class="badge rounded-pill badge-status badge-status-' . $kelas . '">'
            . '<span class="badge-status-dot" aria-hidden="true"></span>'
            . esc($label[$status] ?? ucfirst($status))
            . '</span>';
    }
}

// Tampilkan gambar dari public/uploads/<folder>/, atau placeholder modern jika kosong
if (! function_exists('tampil_gambar')) {
    function tampil_gambar(?string $file, string $folder, string $alt = '', string $class = '', string $ikon = '🎮'): string
    {
        if ($file && is_file(FCPATH . 'uploads/' . $folder . '/' . $file)) {
            return '<img src="' . base_url('uploads/' . $folder . '/' . rawurlencode($file)) . '"'
                . ' class="' . esc($class, 'attr') . '" alt="' . esc($alt, 'attr') . '" loading="lazy">';
        }

        // Gunakan ikon Bootstrap yang rapi sesuai konteks folder
        if ($folder === 'avatar') {
            $inisial = mb_strtoupper(mb_substr(trim($alt), 0, 1));
            $konten  = $inisial !== '' ? esc($inisial) : '<i class="bi bi-person-fill" aria-hidden="true"></i>';

            return '<div class="img-placeholder img-placeholder-avatar ' . esc($class, 'attr') . '" role="img" aria-label="' . esc($alt, 'attr') . '">'
                . $konten . '</div>';
        }

        $iconClass = match ($folder) {
            'cover'   => 'bi-controller',
            'galeri'  => 'bi-image',
            'artikel' => 'bi-journal-richtext',
            default   => 'bi-grid-fill',
        };

        return '<div class="img-placeholder ' . esc($class, 'attr') . '" role="img" aria-label="' . esc($alt, 'attr') . '">'
            . '<i class="bi ' . $iconClass . '" aria-hidden="true"></i>'
            . '</div>';
    }
}

// Helper URL gambar jika file ada (berguna untuk fitur lightbox)
if (! function_exists('url_gambar')) {
    function url_gambar(?string $file, string $folder): ?string
    {
        if ($file && is_file(FCPATH . 'uploads/' . $folder . '/' . $file)) {
            return base_url('uploads/' . $folder . '/' . rawurlencode($file));
        }

        return null;
    }
}

// Potong teks untuk ringkasan (hasilnya tetap harus di-esc di view)
if (! function_exists('ringkas')) {
    function ringkas(string $teks, int $panjang = 120): string
    {
        return mb_strimwidth(strip_tags($teks), 0, $panjang, '...');
    }
}
