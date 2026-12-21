<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Galeri Screenshot</h1>
        <p class="text-body-secondary mb-0">Momen terbaik yang dibagikan para pemain dari petualangan game mereka.</p>
    </div>
    <?php if (session('logged_in')): ?>
        <a href="<?= base_url('user/galeri/tambah') ?>" class="btn btn-primary btn-sm align-self-start align-self-md-auto">
            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Screenshot
        </a>
    <?php endif; ?>
</div>

<?php if (! $galeri): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-images"></i></div>
        <h2 class="h5 fw-bold mb-1">Belum ada screenshot di galeri</h2>
        <p class="text-body-secondary small mb-3">Unggah screenshot favoritmu untuk dibagikan kepada komunitas.</p>
        <?php if (session('logged_in')): ?>
            <a href="<?= base_url('user/galeri/tambah') ?>" class="btn btn-primary btn-sm">Unggah Pertama</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row g-3 g-md-4">
        <?php foreach ($galeri as $g):
            $imgUrl = url_gambar($g['gambar'], 'galeri');
            $meta = 'oleh ' . $g['pengunggah'] . ($g['judul_game'] ? ' · ' . $g['judul_game'] : '');
        ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card gl-card-hover h-100">
                    <div class="gl-media-wrap <?= $imgUrl ? 'gl-gallery-card' : '' ?>"
                         <?php if ($imgUrl): ?>
                             data-lightbox-src="<?= esc($imgUrl, 'attr') ?>"
                             data-lightbox-caption="<?= esc($g['caption'] ?: 'Screenshot', 'attr') ?>"
                             data-lightbox-meta="<?= esc($meta, 'attr') ?>"
                             role="button" tabindex="0" aria-label="Perbesar screenshot"
                         <?php endif; ?>>
                        <?= tampil_gambar($g['gambar'], 'galeri', $g['caption'] ?: 'Screenshot', 'cover-img') ?>
                        <?php if ($imgUrl): ?>
                            <div class="gl-gallery-overlay">
                                <span class="gl-zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <?php if ($g['caption']): ?>
                            <p class="small fw-medium mb-2"><?= esc($g['caption']) ?></p>
                        <?php endif; ?>
                        <div class="small text-body-secondary mt-auto d-flex flex-wrap align-items-center justify-content-between gap-1">
                            <a class="text-decoration-none fw-semibold text-truncate" href="<?= base_url('pemain/' . $g['user_id']) ?>">
                                <i class="bi bi-person me-1"></i><?= esc($g['pengunggah']) ?>
                            </a>
                            <?php if ($g['judul_game']): ?>
                                <span class="gl-chip" style="font-size: 0.7rem;"><?= esc($g['judul_game']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
