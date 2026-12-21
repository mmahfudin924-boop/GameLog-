<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('game') ?>" class="text-decoration-none">Katalog Game</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($game['judul']) ?></li>
    </ol>
</nav>

<!-- Game Hero Card -->
<div class="gl-card overflow-hidden mb-4">
    <div class="row g-0">
        <div class="col-md-5 col-lg-4">
            <?= tampil_gambar($game['cover'], 'cover', $game['judul'], 'cover-img-detail') ?>
        </div>
        <div class="col-md-7 col-lg-8 p-4 p-lg-5 d-flex flex-column">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="gl-chip"><i class="bi bi-tag-fill text-primary"></i> <?= esc($game['genre']) ?></span>
                <span class="gl-chip"><i class="bi bi-display text-info"></i> <?= esc($game['platform']) ?></span>
                <?php if (! empty($game['tahun'])): ?>
                    <span class="gl-chip"><i class="bi bi-calendar3"></i> <?= esc($game['tahun']) ?></span>
                <?php endif; ?>
            </div>

            <h1 class="h2 gl-page-title mb-3"><?= esc($game['judul']) ?></h1>

            <?php if (! empty($game['deskripsi'])): ?>
                <p class="text-body-secondary mb-4" style="line-height: 1.75;">
                    <?= nl2br(esc($game['deskripsi'])) ?>
                </p>
            <?php else: ?>
                <p class="text-body-secondary fst-italic mb-4">Belum ada deskripsi untuk game ini.</p>
            <?php endif; ?>

            <?php
            $jmlPemain = count($pemain);
            $ratings = array_filter(array_column($pemain, 'rating'), static fn ($r) => $r !== null);
            $rataRating = $ratings ? round(array_sum($ratings) / count($ratings), 1) : null;
            ?>
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pt-3 border-top" style="border-color: var(--gl-border) !important;">
                <div class="d-flex align-items-center gap-2">
                    <span class="gl-stat-icon bg-soft-primary" style="width: 38px; height: 38px; font-size: 1rem;">
                        <i class="bi bi-people-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-1"><?= $jmlPemain ?></div>
                        <div class="small text-body-secondary">Pemain melacak</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="gl-stat-icon bg-soft-warning" style="width: 38px; height: 38px; font-size: 1rem;">
                        <i class="bi bi-star-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-1"><?= $rataRating !== null ? $rataRating . '/10' : '-' ?></div>
                        <div class="small text-body-secondary">Rating rata-rata</div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-auto">
                <?php if (session('logged_in')): ?>
                    <a href="<?= base_url('user/backlog/tambah?game=' . $game['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-bookmark-plus me-1"></i> Tambah ke Backlog
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Menambahkan
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('game') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Players Tracking This Game -->
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="gl-section-title"><i class="bi bi-people"></i> Pemain yang Memainkan / Melacak (<?= $jmlPemain ?>)</h2>
    </div>

    <?php if (! $pemain): ?>
        <div class="gl-empty">
            <div class="gl-empty-icon"><i class="bi bi-controller"></i></div>
            <h3 class="h6 fw-bold mb-1">Belum ada pemain</h3>
            <p class="small text-body-secondary mb-0">Jadilah yang pertama menambahkan game ini ke backlog kamu.</p>
        </div>
    <?php else: ?>
        <div class="gl-table-card">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Pemain</th>
                            <th>Status</th>
                            <th class="text-end">Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pemain as $p): ?>
                            <tr>
                                <td>
                                    <a href="<?= base_url('pemain/' . $p['user_id']) ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none fw-semibold">
                                        <span class="avatar-xs img-placeholder img-placeholder-avatar" aria-hidden="true">
                                            <?= esc(mb_strtoupper(mb_substr($p['nama'], 0, 1))) ?>
                                        </span>
                                        <span><?= esc($p['nama']) ?></span>
                                    </a>
                                </td>
                                <td><?= badge_status($p['status']) ?></td>
                                <td class="text-end">
                                    <?php if ($p['rating'] !== null): ?>
                                        <span class="gl-rating-badge"><i class="bi bi-star-fill"></i> <?= (int) $p['rating'] ?>/10</span>
                                    <?php else: ?>
                                        <span class="text-body-secondary small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>
