<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<?php
$v = static fn (string $k, $d = '') => esc((string) (old($k, $d, false) ?? $d), 'attr');
$avatarUrl = url_gambar($user['avatar'], 'avatar');
?>

<div class="mb-4">
    <h1 class="h2 gl-page-title mb-1">Edit Profil</h1>
    <p class="text-body-secondary mb-0">Perbarui foto avatar, informasi akun, bio publik, atau password.</p>
</div>

<form action="<?= base_url('user/profil/update') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row g-4">
        <!-- Left: Account Info -->
        <div class="col-lg-7">
            <div class="gl-card p-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-person-vcard text-primary me-1"></i> Informasi Akun</h2>

                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 rounded-3 mb-4"
                     style="background: var(--gl-surface-subtle); border: 1px dashed var(--gl-border-strong);">
                    <div class="flex-shrink-0">
                        <img id="avatarPreview"
                             src="<?= $avatarUrl ? esc($avatarUrl, 'attr') : '' ?>"
                             alt="<?= esc($user['nama'], 'attr') ?>"
                             class="avatar-img <?= $avatarUrl ? '' : 'd-none' ?>">
                        <?php if (! $avatarUrl): ?>
                            <div id="avatarFallback">
                                <?= tampil_gambar(null, 'avatar', $user['nama'], 'avatar-img') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-grow-1">
                        <label for="avatar" class="form-label mb-1">Ganti Avatar</label>
                        <input type="file" id="avatar" name="avatar" class="form-control form-control-sm"
                               accept="image/png,image/jpeg,image/webp"
                               data-preview-target="#avatarPreview"
                               data-file-feedback="#avatarFeedback">
                        <div id="avatarFeedback" class="form-text">PNG, JPG, atau WEBP, maksimal 2 MB.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" value="<?= $v('nama', $user['nama']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= $v('email', $user['email']) ?>" required>
                </div>

                <div class="mb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="bio" class="form-label mb-1">Bio Publik</label>
                        <span id="bioCount" class="small text-body-secondary">0 / 500</span>
                    </div>
                    <textarea id="bio" name="bio" rows="3" class="form-control" maxlength="500"
                              data-char-count="#bioCount"
                              placeholder="Ceritakan genre game favoritmu..."><?= $v('bio', $user['bio'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- Right: Password Card -->
        <div class="col-lg-5">
            <div class="gl-card p-4 h-100 d-flex flex-column">
                <h2 class="h6 fw-bold mb-1"><i class="bi bi-shield-lock text-primary me-1"></i> Ganti Password</h2>
                <p class="small text-body-secondary mb-3">Kosongkan bagian ini jika tidak ingin mengganti password.</p>

                <div class="mb-3">
                    <label for="password_lama" class="form-label">Password Lama</label>
                    <div class="input-group">
                        <input type="password" id="password_lama" name="password_lama" class="form-control" autocomplete="current-password">
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password_lama" aria-label="Lihat password lama">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control" minlength="6"
                               autocomplete="new-password"
                               data-password-strength="#pwStrengthBar"
                               data-strength-label="#pwStrengthLabel">
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Lihat password baru">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="gl-strength-bar mt-2"><div id="pwStrengthBar"></div></div>
                    <div id="pwStrengthLabel" class="form-text">Minimal 6 karakter.</div>
                </div>

                <div class="mb-4">
                    <label for="konfirmasi" class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="konfirmasi" name="konfirmasi" class="form-control"
                               autocomplete="new-password" data-match-password="#password">
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password="#konfirmasi" aria-label="Lihat konfirmasi password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div id="glMatchHint" class="form-text"></div>
                </div>

                <div class="mt-auto d-grid gap-2">
                    <button class="btn btn-primary py-2" type="submit">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                    <a href="<?= base_url('user/dashboard') ?>" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Tautan Platform Game & Media Sosial -->
<?php
$oldKat = (string) old('kategori', 'platform', false);
if (! isset($presetLink[$oldKat])) $oldKat = 'platform';
$oldPlat = (string) old('nama_platform', '', false);
$allLinks = array_merge($links['platform'] ?? [], $links['medsos'] ?? []);
?>
<section id="tautan-sosial" class="mt-4">
    <div class="gl-card p-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1">
                    <i class="bi bi-link-45deg text-primary me-1 fs-5 align-middle"></i>
                    Tautan Platform Game &amp; Media Sosial
                </h2>
                <p class="small text-body-secondary mb-0">
                    Tambahkan profil Steam, Epic Games, PlayStation, Discord, Instagram, dan lainnya agar dapat dilihat pemain lain.
                </p>
            </div>
            <a href="<?= base_url('pemain/' . session('user_id')) ?>" class="btn btn-outline-primary btn-sm align-self-start align-self-sm-auto text-nowrap">
                <i class="bi bi-eye me-1"></i> Lihat Profil Publik
            </a>
        </div>

        <!-- Form Tambah Tautan -->
        <form action="<?= base_url('user/profil/link/simpan') ?>" method="post" class="p-3 rounded-3 mb-4"
              style="background: var(--gl-surface-subtle); border: 1px solid var(--gl-border);">
            <?= csrf_field() ?>
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="linkKategori" class="form-label small mb-1">Kategori</label>
                    <select id="linkKategori" name="kategori" class="form-select form-select-sm" required>
                        <option value="platform" <?= $oldKat === 'platform' ? 'selected' : '' ?>>Platform Game</option>
                        <option value="medsos" <?= $oldKat === 'medsos' ? 'selected' : '' ?>>Media Sosial</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="linkPlatform" class="form-label small mb-1">Platform / Medsos</label>
                    <select id="linkPlatform" name="nama_platform" class="form-select form-select-sm" required>
                        <?php foreach ($presetLink[$oldKat] as $k => $info): ?>
                            <option value="<?= esc($k, 'attr') ?>" <?= $oldPlat === $k ? 'selected' : '' ?>>
                                <?= esc($info['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="linkLabel" class="form-label small mb-1">Username / Label <span class="text-body-secondary fw-normal">(opsional)</span></label>
                    <input type="text" id="linkLabel" name="label" class="form-control form-control-sm" maxlength="80"
                           placeholder="misal: @namapemain" value="<?= esc((string) old('label', '', false), 'attr') ?>">
                </div>
                <div class="col-md-3">
                    <label for="linkUrl" class="form-label small mb-1">Link URL</label>
                    <input type="text" inputmode="url" id="linkUrl" name="url" class="form-control form-control-sm" maxlength="255"
                           placeholder="https://steamcommunity.com/id/username"
                           value="<?= esc((string) old('url', '', false), 'attr') ?>" required>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary btn-sm" title="Tambah tautan">
                        <i class="bi bi-plus-lg"></i><span class="d-md-none ms-1">Tambah</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Daftar Tautan Tersimpan -->
        <?php if (! $allLinks): ?>
            <div class="text-center py-4 px-3 rounded-3 small text-body-secondary"
                 style="border: 1px dashed var(--gl-border-strong);">
                <i class="bi bi-globe2 fs-3 d-block mb-2 opacity-50"></i>
                Belum ada tautan ditambahkan. Mulai tambahkan akun Steam, Epic Games, atau media sosialmu di atas.
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach (['platform' => ['Platform Game', 'bi-controller'], 'medsos' => ['Media Sosial', 'bi-share']] as $kat => [$judulKat, $ikonKat]): ?>
                    <div class="col-md-6">
                        <div class="small fw-bold text-uppercase text-body-secondary mb-2" style="letter-spacing: 0.05em;">
                            <i class="bi <?= $ikonKat ?> me-1"></i> <?= $judulKat ?> (<?= count($links[$kat] ?? []) ?>)
                        </div>
                        <?php if (empty($links[$kat])): ?>
                            <div class="small text-body-secondary fst-italic p-2 rounded-3" style="background: var(--gl-surface-subtle);">
                                Belum ada tautan <?= strtolower($judulKat) ?>.
                            </div>
                        <?php else: ?>
                            <div class="d-grid gap-2">
                                <?php foreach ($links[$kat] as $lnk):
                                    $info = \App\Models\UserLinkModel::infoPreset($kat, $lnk['nama_platform']);
                                ?>
                                    <div class="gl-link-row d-flex align-items-center justify-content-between gap-2 p-2 px-3 rounded-3">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            <span class="gl-link-icon flex-shrink-0" style="background: <?= esc($info['color'], 'attr') ?>;" aria-hidden="true">
                                                <i class="bi <?= esc($info['icon'], 'attr') ?>"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <div class="small fw-semibold text-truncate">
                                                    <?= esc($info['nama']) ?>
                                                    <?php if (! empty($lnk['label'])): ?>
                                                        <span class="text-body-secondary fw-normal">&middot; <?= esc($lnk['label']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <a href="<?= esc($lnk['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer"
                                                   class="text-body-secondary text-decoration-none d-block text-truncate" style="font-size: 0.76rem;">
                                                    <?= esc($lnk['url']) ?> <i class="bi bi-box-arrow-up-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <form action="<?= base_url('user/profil/link/hapus/' . $lnk['id']) ?>" method="post" class="flex-shrink-0"
                                              data-confirm="Hapus tautan <?= esc($info['nama'], 'attr') ?> ini dari profilmu?">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus tautan">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const avInput = document.getElementById('avatar');
    const avFallback = document.getElementById('avatarFallback');
    if (avInput && avFallback) {
        avInput.addEventListener('change', () => {
            if (avInput.files && avInput.files[0]) {
                avFallback.classList.add('d-none');
            }
        });
    }

    // Dynamic platform options & URL placeholder based on category
    const presetLink = <?= json_encode($presetLink, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const katEl = document.getElementById('linkKategori');
    const platEl = document.getElementById('linkPlatform');
    const urlEl = document.getElementById('linkUrl');

    function updatePlaceholder() {
        if (!katEl || !platEl || !urlEl) return;
        const item = presetLink[katEl.value] && presetLink[katEl.value][platEl.value];
        if (item && item.placeholder) {
            urlEl.placeholder = item.placeholder;
        }
    }

    if (katEl && platEl) {
        katEl.addEventListener('change', () => {
            const list = presetLink[katEl.value] || {};
            platEl.innerHTML = '';
            Object.entries(list).forEach(([key, info]) => {
                const opt = document.createElement('option');
                opt.value = key;
                opt.textContent = info.nama;
                platEl.appendChild(opt);
            });
            updatePlaceholder();
        });
        platEl.addEventListener('change', updatePlaceholder);
        updatePlaceholder();
    }
</script>
<?= $this->endSection() ?>
