<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<?php
$edit = $mode === 'edit';
$aksi = $edit ? 'user/backlog/update/' . $row['id'] : 'user/backlog/simpan';
$v    = static fn (string $k, $d = '') => esc((string) (old($k, $d, false) ?? $d), 'attr');
$pilihStatus = (string) old('status', $row['status'] ?? 'backlog', false);
$pilihPrio   = (string) old('prioritas', $row['prioritas'] ?? 3, false);
$pilihGame   = (string) old('game_id', $gamePilih ?: '', false);
?>

<div class="mx-auto" style="max-width: 680px;">
    <div class="mb-4">
        <a href="<?= base_url('user/backlog') ?>" class="small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Backlog
        </a>
        <h1 class="h2 gl-page-title mt-2 mb-1"><?= $edit ? 'Edit Backlog' : 'Tambah ke Backlog' ?></h1>
        <p class="text-body-secondary mb-0">Atur status bermain, prioritas, rating, dan catatan pribadimu.</p>
    </div>

    <div class="gl-card p-4 p-md-5">
        <form action="<?= base_url($aksi) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="game_id" class="form-label">Game</label>
                <?php if ($edit): ?>
                    <?php foreach ($games as $g): if ((int) $g['id'] === (int) $row['game_id']): ?>
                        <input type="text" class="form-control" value="<?= esc($g['judul'], 'attr') ?> (<?= esc($g['platform'], 'attr') ?>)" disabled>
                    <?php endif; endforeach; ?>
                <?php else: ?>
                    <select id="game_id" name="game_id" class="form-select" required>
                        <option value="">-- Pilih game dari katalog --</option>
                        <?php foreach ($games as $g): ?>
                            <option value="<?= (int) $g['id'] ?>" <?= $pilihGame === (string) $g['id'] ? 'selected' : '' ?>>
                                <?= esc($g['judul']) ?> (<?= esc($g['platform']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select" required>
                        <?php foreach (['backlog' => 'Backlog', 'playing' => 'Playing', 'completed' => 'Completed', 'dropped' => 'Dropped'] as $k => $l): ?>
                            <option value="<?= $k ?>" <?= $pilihStatus === $k ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="prioritas" class="form-label">Prioritas</label>
                    <select id="prioritas" name="prioritas" class="form-select" required>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>" <?= $pilihPrio === (string) $i ? 'selected' : '' ?>>
                                <?= $i ?><?= $i === 1 ? ' (tertinggi)' : ($i === 5 ? ' (terendah)' : '') ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="rating" class="form-label">Rating (1–10)</label>
                    <input type="number" id="rating" name="rating" class="form-control" min="1" max="10"
                           placeholder="Opsional" value="<?= $v('rating', $row['rating'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="catatan" class="form-label mb-1">Catatan Pribadi</label>
                    <span id="catatanCount" class="small text-body-secondary">0 / 1000</span>
                </div>
                <textarea id="catatan" name="catatan" rows="4" class="form-control" maxlength="1000"
                          data-char-count="#catatanCount"
                          placeholder="Tulis progres terakhir, kesan, atau target bermain..."><?= $v('catatan', $row['catatan'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Simpan
                </button>
                <a class="btn btn-outline-secondary" href="<?= base_url('user/backlog') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
