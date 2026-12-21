<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<?php
$edit      = $mode === 'edit';
$aksi      = $edit ? 'user/artikel/update/' . $row['id'] : 'user/artikel/simpan';
$v         = static fn (string $k, $d = '') => esc((string) (old($k, $d, false) ?? $d), 'attr');
$pilihGame = (string) old('game_id', $row['game_id'] ?? '', false);
$imgUrl    = $edit ? url_gambar($row['gambar'] ?? null, 'artikel') : null;
?>

<div class="mx-auto" style="max-width: 800px;">
    <div class="mb-4">
        <a href="<?= base_url('user/artikel') ?>" class="small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Artikel Saya
        </a>
        <h1 class="h2 gl-page-title mt-2 mb-1"><?= $edit ? 'Edit Artikel' : 'Tulis Artikel' ?></h1>
        <p class="text-body-secondary mb-0">Bagikan ulasan, opini, atau panduan bermain untuk komunitas.</p>
    </div>

    <div class="gl-card p-4 p-md-5">
        <form action="<?= base_url($aksi) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="judul" class="form-label mb-1">Judul Artikel</label>
                    <span id="judulCount" class="small text-body-secondary">0 / 200</span>
                </div>
                <input type="text" id="judul" name="judul" class="form-control" maxlength="200"
                       data-char-count="#judulCount"
                       placeholder="Misal: Review Jujur Setelah 60 Jam Bermain..."
                       value="<?= $v('judul', $row['judul'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="game_id" class="form-label">Game yang Dibahas <span class="text-body-secondary fw-normal">(opsional)</span></label>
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
                <label for="isi" class="form-label">Isi Artikel</label>
                <textarea id="isi" name="isi" rows="10" class="form-control"
                          placeholder="Tuliskan artikel atau review kamu secara lengkap..." required><?= $v('isi', $row['isi'] ?? '') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="gambar" class="form-label">
                    <?= $edit ? 'Ganti Gambar Sampul <span class="text-body-secondary fw-normal">(opsional)</span>' : 'Gambar Sampul <span class="text-body-secondary fw-normal">(opsional)</span>' ?>
                </label>
                <div class="gl-upload-preview mb-2 <?= $imgUrl ? '' : 'd-none' ?>" data-preview-wrap>
                    <img id="artikelPreview" src="<?= $imgUrl ? esc($imgUrl, 'attr') : '' ?>" alt="Preview gambar artikel">
                </div>
                <input type="file" id="gambar" name="gambar" class="form-control"
                       accept="image/png,image/jpeg,image/webp"
                       data-preview-target="#artikelPreview"
                       data-file-feedback="#artikelFileFeedback">
                <div id="artikelFileFeedback" class="form-text">PNG, JPG, atau WEBP, maksimal 2 MB.</div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Artikel
                </button>
                <a class="btn btn-outline-secondary" href="<?= base_url('user/artikel') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
