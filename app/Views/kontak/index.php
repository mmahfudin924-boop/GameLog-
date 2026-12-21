<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-4 justify-content-center align-items-stretch">
    <div class="col-lg-4">
        <div class="gl-hero p-4 p-md-5 h-100 d-flex flex-column">
            <div class="position-relative" style="z-index: 1;">
                <span class="gl-hero-eyebrow mb-3">
                    <i class="bi bi-envelope-heart"></i> Hubungi Kami
                </span>
                <h1 class="h3 fw-bold text-white mb-3">Ada saran atau request game baru?</h1>
                <p class="small mb-4" style="color: rgba(226,232,240,0.85); line-height: 1.7;">
                    Kirim pertanyaan, masukan fitur, laporan bug, atau usulan penambahan judul game ke katalog kami.
                </p>

                <div class="d-grid gap-3 mt-2">
                    <div class="d-flex align-items-start gap-3">
                        <span class="gl-stat-icon bg-white bg-opacity-10 text-white" style="width: 38px; height: 38px; font-size: 1rem;">
                            <i class="bi bi-controller"></i>
                        </span>
                        <div>
                            <div class="fw-semibold small text-white">Request Game</div>
                            <div class="small" style="color: rgba(226,232,240,0.75);">Sebutkan judul, genre &amp; platform.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="gl-stat-icon bg-white bg-opacity-10 text-white" style="width: 38px; height: 38px; font-size: 1rem;">
                            <i class="bi bi-bug"></i>
                        </span>
                        <div>
                            <div class="fw-semibold small text-white">Laporan Kendala</div>
                            <div class="small" style="color: rgba(226,232,240,0.75);">Tim admin akan meninjau secepatnya.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="gl-stat-icon bg-white bg-opacity-10 text-white" style="width: 38px; height: 38px; font-size: 1rem;">
                            <i class="bi bi-shield-check"></i>
                        </span>
                        <div>
                            <div class="fw-semibold small text-white">Privasi Aman</div>
                            <div class="small" style="color: rgba(226,232,240,0.75);">Email hanya digunakan untuk menanggapi pesan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="gl-card p-4 p-md-5 h-100">
            <h2 class="h4 fw-bold mb-1">Kirim Pesan</h2>
            <p class="small text-body-secondary mb-4">Lengkapi formulir berikut dan pesanmu akan langsung diterima admin.</p>

            <form action="<?= base_url('kontak/kirim') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           minlength="3" maxlength="100"
                           placeholder="Masukkan nama kamu" value="<?= esc(old('nama'), 'attr') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           maxlength="150"
                           placeholder="nama@email.com" value="<?= esc(old('email'), 'attr') ?>" required>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="pesan" class="form-label mb-1">Pesan</label>
                        <span id="pesanCount" class="small text-body-secondary">0 / 2000</span>
                    </div>
                    <textarea id="pesan" name="pesan" rows="5" class="form-control" minlength="10" maxlength="2000"
                              data-char-count="#pesanCount"
                              placeholder="Tuliskan pesan, saran, atau game yang ingin ditambahkan..." required><?= esc(old('pesan')) ?></textarea>
                    <div class="form-text">Minimal 10 karakter.</div>
                </div>
                <button class="btn btn-primary w-100 py-2" type="submit">
                    <i class="bi bi-send me-1"></i> Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
