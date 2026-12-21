<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<?php
$edit      = $mode === 'edit';
$aksi      = $edit ? 'user/galeri/update/' . $row['id'] : 'user/galeri/simpan';
$v         = static fn (string $k, $d = '') => esc((string) (old($k, $d, false) ?? $d), 'attr');
$pilihGame = (string) old('game_id', $row['game_id'] ?? '', false);
$imgUrl    = $edit ? url_gambar($row['gambar'] ?? null, 'galeri') : null;
?>

<div class="mx-auto" style="max-width: 680px;">
    <div class="mb-4">
        <a href="<?= base_url('user/galeri') ?>" class="small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Galeri Saya
        </a>
        <h1 class="h2 gl-page-title mt-2 mb-1"><?= $edit ? 'Edit Screenshot' : 'Unggah Screenshot' ?></h1>
        <p class="text-body-secondary mb-0">Bagikan tangkapan layar terbaik dari game yang kamu mainkan.</p>
    </div>

    <div class="gl-card p-4 p-md-5">
        <form action="<?= base_url($aksi) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="gambar" class="form-label"><?= $edit ? 'Ganti Gambar (opsional)' : 'Pilih Gambar Screenshot' ?></label>
                <div class="gl-upload-preview mb-2 <?= $imgUrl ? '' : 'd-none' ?>" data-preview-wrap>
                    <img id="galeriPreview" src="<?= $imgUrl ? esc($imgUrl, 'attr') : '' ?>" alt="Preview screenshot">
                </div>
                <input type="file" id="gambar" name="gambar" class="form-control"
                       accept="image/png,image/jpeg,image/webp"
                       data-preview-target="#galeriPreview"
                       data-file-feedback="#galeriFileFeedback"
                       <?= $edit ? '' : 'required' ?>>
                <div id="galeriFileFeedback" class="form-text">Format PNG, JPG, atau WEBP, maksimal 2 MB.</div>
            </div>

            <div class="mb-3">
                <label for="game_id" class="form-label">Game <span class="text-body-secondary fw-normal">(opsional)</span></label>
                <select id="game_id" name="game_id" class="form-select">
                    <option value="">-- Tanpa game terkait --</option>
                    <?php foreach ($games as $g): ?>
                        <option value="<?= (int) $g['id'] ?>" <?= $pilihGame === (string) $g['id'] ? 'selected' : '' ?>>
                            <?= esc($g['judul']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="caption" class="form-label mb-1">Caption</label>
                    <span id="captionCount" class="small text-body-secondary">0 / 255</span>
                </div>
                <input type="text" id="caption" name="caption" class="form-control" maxlength="255"
                       data-char-count="#captionCount"
                       placeholder="Deskripsi singkat tentang momen di screenshot ini"
                       value="<?= $v('caption', $row['caption'] ?? '') ?>">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Simpan
                </button>
                <a class="btn btn-outline-secondary" href="<?= base_url('user/galeri') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
