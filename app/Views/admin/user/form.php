<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<?php
$edit        = $mode === 'edit';
$aksi        = $edit ? 'admin/user/update/' . $row['id'] : 'admin/user/simpan';
$v           = static fn (string $k, $d = '') => esc((string) (old($k, $d, false) ?? $d), 'attr');
$pilihRole   = (string) old('role', $row['role'] ?? 'user', false);
$diriSendiri = $edit && (int) $row['id'] === (int) session('user_id');
$avatarUrl   = $edit ? url_gambar($row['avatar'] ?? null, 'avatar') : null;
?>

<div class="mx-auto" style="max-width: 680px;">
    <div class="mb-4">
        <a href="<?= base_url('admin/user') ?>" class="small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelola User
        </a>
        <h1 class="h2 gl-page-title mt-2 mb-1"><?= $edit ? 'Edit User' : 'Tambah User' ?></h1>
        <p class="text-body-secondary mb-0">Lengkapi data akun, role akses, dan avatar pengguna.</p>
    </div>

    <div class="gl-card p-4 p-md-5">
        <form action="<?= base_url($aksi) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 rounded-3 mb-4"
                 style="background: var(--gl-surface-subtle); border: 1px dashed var(--gl-border-strong);">
                <div class="flex-shrink-0">
                    <img id="adminAvatarPreview"
                         src="<?= $avatarUrl ? esc($avatarUrl, 'attr') : '' ?>"
                         alt="Preview avatar"
                         class="avatar-img <?= $avatarUrl ? '' : 'd-none' ?>">
                    <?php if (! $avatarUrl): ?>
                        <div id="adminAvatarFallback">
                            <?= tampil_gambar(null, 'avatar', $row['nama'] ?? 'User', 'avatar-img') ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-grow-1">
                    <label for="avatar" class="form-label mb-1"><?= $edit ? 'Ganti Avatar (opsional)' : 'Avatar (opsional)' ?></label>
                    <input type="file" id="avatar" name="avatar" class="form-control form-control-sm"
                           accept="image/png,image/jpeg,image/webp"
                           data-preview-target="#adminAvatarPreview"
                           data-file-feedback="#adminAvatarFeedback">
                    <div id="adminAvatarFeedback" class="form-text">PNG, JPG, atau WEBP, maksimal 2 MB.</div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" id="nama" name="nama" class="form-control" maxlength="100" value="<?= $v('nama', $row['nama'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="role" class="form-label">Role</label>
                    <select id="role" name="role" class="form-select" <?= $diriSendiri ? 'disabled' : '' ?>>
                        <option value="user" <?= $pilihRole === 'user' ? 'selected' : '' ?>>user</option>
                        <option value="admin" <?= $pilihRole === 'admin' ? 'selected' : '' ?>>admin</option>
                    </select>
                    <?php if ($diriSendiri): ?>
                        <div class="form-text">Role akunmu sendiri tidak dapat diubah.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" maxlength="150" value="<?= $v('email', $row['email'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    <?= $edit ? 'Password Baru <span class="text-body-secondary fw-normal">(kosongkan jika tidak diganti)</span>' : 'Password' ?>
                </label>
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control" minlength="6"
                           autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Lihat password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="bio" class="form-label mb-1">Bio</label>
                    <span id="adminBioCount" class="small text-body-secondary">0 / 500</span>
                </div>
                <textarea id="bio" name="bio" rows="3" class="form-control" maxlength="500"
                          data-char-count="#adminBioCount"><?= $v('bio', $row['bio'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Simpan
                </button>
                <a class="btn btn-outline-secondary" href="<?= base_url('admin/user') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const inp = document.getElementById('avatar');
    const fb = document.getElementById('adminAvatarFallback');
    if (inp && fb) {
        inp.addEventListener('change', () => {
            if (inp.files && inp.files[0]) fb.classList.add('d-none');
        });
    }
</script>
<?= $this->endSection() ?>
