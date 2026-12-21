<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center py-md-4">
    <div class="col-xl-9 col-lg-10">
        <div class="gl-card gl-auth-card">
            <div class="row g-0">
                <!-- Left Brand Side -->
                <div class="col-md-5 gl-auth-side p-4 p-lg-5 d-none d-md-flex flex-column justify-content-between">
                    <div>
                        <span class="gl-hero-eyebrow mb-3">
                            <i class="bi bi-stars"></i> Bergabung Gratis
                        </span>
                        <h2 class="h4 fw-bold text-white mb-3">Mulai kelola backlog game kamu hari ini.</h2>
                        <ul class="list-unstyled small d-grid gap-2 mb-0" style="color: rgba(226,232,240,0.85);">
                            <li><i class="bi bi-check-circle-fill text-info me-2"></i> Catat status &amp; prioritas game</li>
                            <li><i class="bi bi-check-circle-fill text-info me-2"></i> Tulis review &amp; artikel game</li>
                            <li><i class="bi bi-check-circle-fill text-info me-2"></i> Bagikan screenshot ke galeri</li>
                            <li><i class="bi bi-check-circle-fill text-info me-2"></i> Ikuti aktivitas pemain lain</li>
                        </ul>
                    </div>
                    <div class="small pt-4" style="color: rgba(226,232,240,0.72);">
                        Gratis selamanya untuk proyek &amp; komunitas.
                    </div>
                </div>

                <!-- Right Form Side -->
                <div class="col-md-7 p-4 p-lg-5">
                    <h1 class="h3 gl-page-title mb-1">Buat Akun</h1>
                    <p class="small text-body-secondary mb-4">Isi data berikut untuk membuat akun pemain baru.</p>

                    <form action="<?= base_url('register/simpan') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-person"></i></span>
                                <input type="text" id="nama" name="nama" class="form-control"
                                       placeholder="Nama panggilan atau lengkap" value="<?= esc(old('nama'), 'attr') ?>" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control"
                                       placeholder="nama@email.com" value="<?= esc(old('email'), 'attr') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control"
                                       minlength="6" placeholder="Minimal 6 karakter"
                                       data-password-strength="#regStrengthBar"
                                       data-strength-label="#regStrengthLabel" required>
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Lihat password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="gl-strength-bar mt-2"><div id="regStrengthBar"></div></div>
                            <div id="regStrengthLabel" class="form-text">Minimal 6 karakter.</div>
                        </div>

                        <div class="mb-4">
                            <label for="konfirmasi" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-shield-lock"></i></span>
                                <input type="password" id="konfirmasi" name="konfirmasi" class="form-control"
                                       placeholder="Ulangi password" data-match-password="#password" required>
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#konfirmasi" aria-label="Lihat konfirmasi password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div id="glMatchHint" class="form-text"></div>
                        </div>

                        <div class="d-grid mb-3">
                            <button class="btn btn-primary py-2" type="submit">
                                <i class="bi bi-person-plus me-1"></i> Daftar Akun
                            </button>
                        </div>
                    </form>

                    <p class="small text-center text-body-secondary mb-0">
                        Sudah punya akun?
                        <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
