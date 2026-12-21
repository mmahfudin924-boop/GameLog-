<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="mb-4">
    <h1 class="h2 gl-page-title mb-1">Moderasi Galeri</h1>
    <p class="text-body-secondary mb-0">Tinjau dan hapus screenshot yang tidak sesuai dengan pedoman komunitas.</p>
</div>

<div class="gl-card p-3 mb-4">
    <form method="get" action="<?= base_url('admin/galeri') ?>" class="d-flex flex-wrap gap-2" style="max-width: 520px;">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-transparent border-end-0 text-body-secondary"><i class="bi bi-search"></i></span>
            <input type="search" name="q" class="form-control border-start-0 ps-0" placeholder="Cari caption atau pengunggah..." value="<?= esc($q, 'attr') ?>">
        </div>
        <button class="btn btn-primary px-3" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-secondary" href="<?= base_url('admin/galeri') ?>" title="Reset"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </form>
</div>

<?php if (! $galeri): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-images"></i></div>
        <h2 class="h5 fw-bold mb-1">Tidak ada gambar ditemukan</h2>
        <p class="small text-body-secondary mb-0">Belum ada screenshot atau tidak cocok dengan pencarian.</p>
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
                        <p class="mb-1 small fw-medium"><?= esc($g['caption'] ?: '(tanpa caption)') ?></p>
                        <div class="small text-body-secondary mt-auto">
                            <i class="bi bi-person me-1"></i><?= esc($g['pengunggah']) ?>
                            <?php if ($g['judul_game']): ?>
                                &middot; <?= esc($g['judul_game']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top p-2" style="border-color: var(--gl-border) !important;">
                        <form action="<?= base_url('admin/galeri/hapus/' . $g['id']) ?>" method="post"
                              data-confirm="Hapus screenshot ini dari galeri publik?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger w-100" type="submit">
                                <i class="bi bi-trash3 me-1"></i> Hapus Gambar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="mt-4"><?= $pager->links() ?></div>

<?= $this->endSection() ?>
