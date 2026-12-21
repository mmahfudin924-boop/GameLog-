<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center py-md-4">
    <div class="col-xl-8 col-lg-9">
        <div class="gl-card gl-auth-card">
            <div class="row g-0">
                <!-- Left Brand Side -->
                <div class="col-md-5 gl-auth-side p-4 p-lg-5 d-none d-md-flex flex-column justify-content-between">
                    <div>
                        <span class="gl-hero-eyebrow mb-3">
                            <i class="bi bi-controller"></i> GameLog
                        </span>
                        <h2 class="h4 fw-bold text-white mb-2">Selamat datang kembali!</h2>
                        <p class="small mb-0" style="color: rgba(226,232,240,0.82); line-height: 1.7;">
                            Lanjutkan mencatat progres game, unggah screenshot terbaru, dan baca review dari pemain yang kamu ikuti.
                        </p>
                    </div>
                    <div class="small pt-4" style="color: rgba(226,232,240,0.72);">
                        <i class="bi bi-shield-check me-1"></i> Sesi terlindungi &amp; terenkripsi
                    </div>
                </div>

                <!-- Right Form Side -->
                <div class="col-md-7 p-4 p-lg-5">
                    <h1 class="h3 gl-page-title mb-1">Login</h1>
                    <p class="small text-body-secondary mb-4">Masuk dengan email dan password akunmu.</p>

                    <form action="<?= base_url('login/proses') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control"
                                       placeholder="nama@email.com" value="<?= esc(old('email'), 'attr') ?>" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control"
                                       placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Lihat password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button class="btn btn-primary py-2" type="submit">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </button>
                        </div>
                    </form>

                    <p class="small text-center text-body-secondary mb-0">
                        Belum punya akun?
                        <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
