<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Artikel dan Review</h1>
        <p class="text-body-secondary mb-0">Ulasan mendalam, panduan, dan catatan bermain dari komunitas GameLog.</p>
    </div>
    <?php if (session('logged_in')): ?>
        <a href="<?= base_url('user/artikel/tambah') ?>" class="btn btn-primary btn-sm align-self-start align-self-md-auto">
            <i class="bi bi-pencil-square me-1"></i> Tulis Artikel
        </a>
    <?php endif; ?>
</div>

<?php if (! $artikel): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-journal-text"></i></div>
        <h2 class="h5 fw-bold mb-1">Belum ada artikel diterbitkan</h2>
        <p class="text-body-secondary small mb-3">Jadilah penulis pertama yang membagikan review atau opini game favoritmu.</p>
        <?php if (session('logged_in')): ?>
            <a href="<?= base_url('user/artikel/tambah') ?>" class="btn btn-primary btn-sm">Tulis Artikel Pertama</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($artikel as $a):
            $kata = str_word_count(strip_tags((string) $a['isi']));
            $menitBaca = max(1, (int) ceil($kata / 180));
        ?>
            <div class="col-md-6">
                <article class="card gl-card-hover h-100 overflow-hidden">
                    <?php if (! empty($a['gambar'])): ?>
                        <div class="gl-media-wrap">
                            <?= tampil_gambar($a['gambar'], 'artikel', $a['judul'], 'cover-img') ?>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <?php if (! empty($a['judul_game'])): ?>
                                <span class="gl-chip"><i class="bi bi-controller"></i> <?= esc($a['judul_game']) ?></span>
                            <?php endif; ?>
                            <span class="small text-body-secondary">
                                <i class="bi bi-clock me-1"></i><?= $menitBaca ?> menit baca
                            </span>
                        </div>

                        <h2 class="h5 fw-bold mb-2">
                            <a class="text-decoration-none text-reset stretched-link" href="<?= base_url('artikel/' . $a['id']) ?>">
                                <?= esc($a['judul']) ?>
                            </a>
                        </h2>

                        <p class="small text-body-secondary mb-3 flex-grow-1" style="line-height: 1.65;">
                            <?= esc(ringkas($a['isi'], 165)) ?>
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top position-relative" style="border-color: var(--gl-border) !important; z-index: 2;">
                            <div class="d-flex align-items-center gap-2 small">
                                <?= tampil_gambar($a['avatar_penulis'] ?? null, 'avatar', $a['penulis'], 'avatar-xs') ?>
                                <div>
                                    <a class="fw-semibold text-decoration-none" href="<?= base_url('pemain/' . $a['user_id']) ?>">
                                        <?= esc($a['penulis']) ?>
                                    </a>
                                    <span class="text-body-secondary"> &middot; <?= date('d M Y', strtotime($a['created_at'])) ?></span>
                                </div>
                            </div>
                            <span class="small fw-semibold text-primary">
                                Baca <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
