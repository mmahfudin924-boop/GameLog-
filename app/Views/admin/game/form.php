<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<?php
$edit   = $mode === 'edit';
$aksi   = $edit ? 'admin/game/update/' . $row['id'] : 'admin/game/simpan';
$v      = static fn (string $k, $d = '') => esc((string) (old($k, $d, false) ?? $d), 'attr');
$imgUrl = $edit ? url_gambar($row['cover'] ?? null, 'cover') : null;
?>

<div class="mx-auto" style="max-width: 720px;">
    <div class="mb-4">
        <a href="<?= base_url('admin/game') ?>" class="small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelola Game
        </a>
        <h1 class="h2 gl-page-title mt-2 mb-1"><?= $edit ? 'Edit Game' : 'Tambah Game' ?></h1>
        <p class="text-body-secondary mb-0">Lengkapi informasi detail game untuk ditampilkan di katalog publik.</p>
    </div>

    <div class="gl-card p-4 p-md-5">
        <form action="<?= base_url($aksi) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Game</label>
                <input type="text" id="judul" name="judul" class="form-control" maxlength="150" value="<?= $v('judul', $row['judul'] ?? '') ?>" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label for="genre" class="form-label">Genre</label>
                    <input type="text" id="genre" name="genre" class="form-control" maxlength="60" placeholder="RPG, Action, Indie..." value="<?= $v('genre', $row['genre'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="platform" class="form-label">Platform</label>
                    <input type="text" id="platform" name="platform" list="platformList" class="form-control" maxlength="60" placeholder="PC, PS5, Switch, HP / Mobile..." value="<?= $v('platform', $row['platform'] ?? '') ?>" required>
                    <datalist id="platformList">
                        <option value="PC">
                        <option value="PS5">
                        <option value="PS4">
                        <option value="Xbox">
                        <option value="Nintendo Switch">
                        <option value="HP / Mobile">
                        <option value="Android">
                        <option value="iOS">
                    </datalist>
                </div>
                <div class="col-md-3">
                    <label for="tahun" class="form-label">Tahun Rilis</label>
                    <input type="number" id="tahun" name="tahun" class="form-control" min="1970" max="<?= (int) date('Y') + 2 ?>" value="<?= $v('tahun', $row['tahun'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="deskripsi" class="form-label mb-1">Deskripsi / Sinopsis</label>
                    <span id="deskCount" class="small text-body-secondary">0 / 3000</span>
                </div>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control" maxlength="3000"
                          data-char-count="#deskCount"
                          placeholder="Ringkasan cerita atau fitur utama game..."><?= $v('deskripsi', $row['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="cover" class="form-label">
                    <?= $edit ? 'Ganti Cover <span class="text-body-secondary fw-normal">(opsional)</span>' : 'Cover Game <span class="text-body-secondary fw-normal">(opsional)</span>' ?>
                </label>
                <div class="gl-upload-preview mb-2 <?= $imgUrl ? '' : 'd-none' ?>" data-preview-wrap style="max-width: 280px;">
                    <img id="coverPreview" src="<?= $imgUrl ? esc($imgUrl, 'attr') : '' ?>" alt="Preview cover game">
                </div>
                <input type="file" id="cover" name="cover" class="form-control"
                       accept="image/png,image/jpeg,image/webp"
                       data-preview-target="#coverPreview"
                       data-file-feedback="#coverFeedback">
                <div id="coverFeedback" class="form-text">PNG, JPG, atau WEBP, maksimal 2 MB.</div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Game
                </button>
                <a class="btn btn-outline-secondary" href="<?= base_url('admin/game') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
