<?php

use CodeIgniter\HTTP\Files\UploadedFile;

// Simpan file upload gambar ke public/uploads/<folder>/ dengan nama acak.
// Mengembalikan nama file, atau null jika file tidak valid / bukan gambar.
if (! function_exists('simpan_upload')) {
    function simpan_upload(?UploadedFile $file, string $folder, int $maxSizeKb = 4096): ?string
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (! in_array($file->getMimeType(), $allowedMimes, true)) {
            return null;
        }

        if ($file->getSizeByUnit('kb') > $maxSizeKb) {
            return null;
        }

        $nama = $file->getRandomName();
        $file->move(FCPATH . 'uploads/' . $folder, $nama);

        return $nama;
    }
}

// Hapus file lama dari public/uploads/<folder>/
if (! function_exists('hapus_upload')) {
    function hapus_upload(?string $nama, string $folder): void
    {
        if (! $nama) {
            return;
        }

        $path = FCPATH . 'uploads/' . $folder . '/' . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}