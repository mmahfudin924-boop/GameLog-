<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Galeri Saya</h1>
        <p class="text-body-secondary mb-0">Kelola koleksi screenshot yang telah kamu unggah.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('user/galeri/tambah') ?>">
        <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Screenshot
    </a>
</div>

<?php if (! $galeri): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-images"></i></div>
        <h2 class="h5 fw-bold mb-1">Belum ada screenshot</h2>
        <p class="small text-body-secondary mb-3">Unggah tangkapan layar momen terbaik dari game favoritmu!</p>
        <a class="btn btn-primary btn-sm" href="<?= base_url('user/galeri/tambah') ?>">+ Unggah Pertama</a>
    </div>
<?php else: ?>
    <div class="row g-3 g-md-4">
        <?php foreach ($galeri as $g):
            $imgUrl = url_gambar($g['gambar'], 'galeri');
        ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card gl-card-hover h-100">
                    <div class="gl-media-wrap <?= $imgUrl ? 'gl-gallery-card' : '' ?>"
                         <?php if ($imgUrl): ?>
                             data-lightbox-src="<?= esc($imgUrl, 'attr') ?>"
                             data-lightbox-caption="<?= esc($g['caption'] ?: 'Screenshot', 'attr') ?>"
                             data-lightbox-meta="<?= esc($g['judul_game'] ?? '', 'attr') ?>"
                             role="button" tabindex="0"
                         <?php endif; ?>>
                        <?= tampil_gambar($g['gambar'], 'galeri', $g['caption'] ?: 'Screenshot', 'cover-img') ?>
                        <?php if ($imgUrl): ?>
                            <div class="gl-gallery-overlay">
                                <span class="gl-zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <p class="mb-2 small fw-medium"><?= esc($g['caption'] ?: '(tanpa caption)') ?></p>
                        <?php if ($g['judul_game']): ?>
                            <div class="mt-auto"><span class="gl-chip" style="font-size: 0.7rem;"><?= esc($g['judul_game']) ?></span></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2 p-2" style="border-color: var(--gl-border) !important;">
                        <a class="btn btn-sm btn-outline-primary flex-grow-1" href="<?= base_url('user/galeri/edit/' . $g['id']) ?>">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="<?= base_url('user/galeri/hapus/' . $g['id']) ?>" method="post"
                              data-confirm="Hapus screenshot ini dari galeri?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus screenshot">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
