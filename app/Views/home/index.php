<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="gl-hero p-4 p-md-5 mb-4 mb-md-5">
    <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
        <div class="col-lg-8">
            <span class="gl-hero-eyebrow mb-3">
                <i class="bi bi-stars"></i> Komunitas &amp; Pelacak Backlog Game
            </span>
            <h1 class="gl-hero-title mb-3">Catat, mainkan, dan tuntaskan backlog game kamu.</h1>
            <p class="gl-hero-lead mb-4">
                Kelola daftar game yang ingin, sedang, dan sudah kamu tamatkan. Bagikan screenshot terbaik, tulis review, dan ikuti progres pemain lain.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('game') ?>" class="btn btn-light fw-semibold px-4 py-2 text-dark shadow-sm">
                    <i class="bi bi-grid-fill me-1"></i> Jelajahi Katalog
                </a>
                <?php if (session('logged_in')): ?>
                    <a href="<?= base_url(session('role') === 'admin' ? 'admin/dashboard' : 'user/dashboard') ?>"
                       class="btn btn-outline-light fw-semibold px-4 py-2">
                        <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline-light fw-semibold px-4 py-2">
                        <i class="bi bi-person-plus me-1"></i> Daftar Gratis
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block">
            <div class="gl-hero-glass p-4">
                <div class="small text-uppercase fw-semibold mb-3" style="color: #c7d2fe; letter-spacing: 0.08em;">
                    <i class="bi bi-graph-up-arrow me-1"></i> Ringkasan Cepat
                </div>
                <div class="row g-3">
                    <?php
                    $heroCount = 0;
                    foreach ($statistik as $label => $nilai):
                        if ($heroCount >= 4) break;
                        $heroCount++;
                    ?>
                        <div class="col-6">
                            <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.06);">
                                <div class="fs-4 fw-bold text-white lh-1 mb-1"><?= number_format((int) $nilai) ?></div>
                                <div class="small" style="color: rgba(226,232,240,0.78);"><?= esc($label) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KPI Stat Cards -->
<?php
$statMeta = [
    'Pemain'  => ['bi-people-fill', 'bg-soft-primary'],
    'Game'    => ['bi-controller', 'bg-soft-info'],
    'Backlog' => ['bi-collection-play-fill', 'bg-soft-success'],
    'Artikel' => ['bi-journal-richtext', 'bg-soft-warning'],
];
?>
<section class="row g-3 mb-5" aria-label="Statistik platform">
    <?php foreach ($statistik as $label => $nilai):
        [$ikon, $bgClass] = $statMeta[$label] ?? ['bi-bar-chart-fill', 'bg-soft-slate'];
    ?>
        <div class="col-6 col-md-3">
            <div class="gl-stat-card d-flex align-items-center gap-3">
                <div class="gl-stat-icon <?= $bgClass ?>" aria-hidden="true">
                    <i class="bi <?= $ikon ?>"></i>
                </div>
                <div>
                    <div class="gl-stat-value"><?= number_format((int) $nilai) ?></div>
                    <div class="gl-stat-label"><?= esc($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<!-- Popular Games Grid -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="gl-section-title"><i class="bi bi-fire"></i> Game Populer</h2>
        <a href="<?= base_url('game') ?>" class="btn btn-sm btn-outline-primary">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <?php if (! $populer): ?>
        <div class="gl-empty">
            <div class="gl-empty-icon"><i class="bi bi-controller"></i></div>
            <h3 class="h6 fw-bold">Belum ada game di katalog</h3>
            <p class="small text-body-secondary mb-0">Game populer akan muncul setelah ditambahkan ke katalog.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($populer as $idx => $g): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card gl-card-hover h-100">
                        <div class="gl-media-wrap">
                            <span class="gl-rank-badge">#<?= $idx + 1 ?></span>
                            <?= tampil_gambar($g['cover'], 'cover', $g['judul'], 'cover-img') ?>
                        </div>
                        <div class="card-body p-2 d-flex flex-column">
                            <a class="stretched-link fw-semibold text-decoration-none text-reset small mb-1 text-truncate"
                               href="<?= base_url('game/' . $g['id']) ?>" title="<?= esc($g['judul'], 'attr') ?>">
                                <?= esc($g['judul']) ?>
                            </a>
                            <div class="small text-body-secondary mt-auto d-flex justify-content-between align-items-center gap-1" style="font-size: 0.76rem;">
                                <span class="text-truncate"><?= esc($g['genre']) ?></span>
                                <span class="text-nowrap fw-semibold">
                                    <i class="bi bi-people-fill"></i> <?= (int) $g['jumlah_pemain'] ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Activity & Articles -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="gl-section-title"><i class="bi bi-clock-history"></i> Aktivitas Backlog Terbaru</h2>
        </div>
        <div class="gl-card overflow-hidden">
            <?php if (! $terbaru): ?>
                <div class="p-4 text-center text-body-secondary small">
                    <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                    Belum ada aktivitas backlog terbaru.
                </div>
            <?php else: ?>
                <?php foreach ($terbaru as $b): ?>
                    <div class="gl-feed-item d-flex justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <div class="avatar-sm img-placeholder img-placeholder-avatar flex-shrink-0" aria-hidden="true">
                                <?= esc(mb_strtoupper(mb_substr($b['pemain'], 0, 1))) ?>
                            </div>
                            <div class="min-w-0">
                                <div class="small text-truncate">
                                    <a class="fw-semibold text-decoration-none" href="<?= base_url('pemain/' . $b['user_id']) ?>">
                                        <?= esc($b['pemain']) ?>
                                    </a>
                                    <span class="text-body-secondary mx-1">&middot;</span>
                                    <a class="fw-semibold text-decoration-none text-reset" href="<?= base_url('game/' . $b['game_id']) ?>">
                                        <?= esc($b['judul']) ?>
                                    </a>
                                </div>
                                <div class="text-body-secondary" style="font-size: 0.76rem;">
                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($b['updated_at'])) ?>
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0"><?= badge_status($b['status']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="gl-section-title"><i class="bi bi-journal-text"></i> Artikel Terbaru</h2>
            <a href="<?= base_url('artikel') ?>" class="small fw-semibold text-decoration-none">
                Semua artikel <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <?php if (! $artikel): ?>
            <div class="gl-card p-4 text-center text-body-secondary small">
                <i class="bi bi-journal-x fs-3 d-block mb-2 opacity-50"></i>
                Belum ada artikel yang diterbitkan.
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($artikel as $a): ?>
                    <article class="card gl-card-hover position-relative">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h3 class="h6 fw-bold mb-0">
                                    <a class="stretched-link text-decoration-none text-reset" href="<?= base_url('artikel/' . $a['id']) ?>">
                                        <?= esc($a['judul']) ?>
                                    </a>
                                </h3>
                                <?php if (! empty($a['judul_game'])): ?>
                                    <span class="gl-chip flex-shrink-0"><?= esc($a['judul_game']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="small text-body-secondary mb-2">
                                <i class="bi bi-person me-1"></i><?= esc($a['penulis']) ?>
                                <span class="mx-1">&middot;</span>
                                <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($a['created_at'])) ?>
                            </div>
                            <p class="small text-body-secondary mb-0"><?= esc(ringkas($a['isi'], 135)) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
