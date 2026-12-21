<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<?php $persen = $total > 0 ? round($status['completed'] / $total * 100) : 0; ?>

<!-- Welcome Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Halo, <?= esc(session('nama')) ?>!</h1>
        <p class="text-body-secondary mb-0">Ringkasan progres backlog game dan aktivitas akunmu.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('pemain/' . session('user_id')) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-person-badge me-1"></i> Profil Publik
        </a>
        <a href="<?= base_url('user/backlog/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Game
        </a>
    </div>
</div>

<!-- Clickable Status KPI Cards -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        'backlog'   => ['Backlog', 'secondary', 'bi-bookmark-fill', 'bg-soft-slate'],
        'playing'   => ['Playing', 'primary', 'bi-play-circle-fill', 'bg-soft-primary'],
        'completed' => ['Completed', 'success', 'bi-check-circle-fill', 'bg-soft-success'],
        'dropped'   => ['Dropped', 'danger', 'bi-x-circle-fill', 'bg-soft-danger'],
    ];
    foreach ($kartu as $kunci => [$label, $warna, $ikon, $bgClass]): ?>
        <div class="col-6 col-md-3">
            <a href="<?= base_url('user/backlog?status=' . $kunci) ?>" class="text-decoration-none">
                <div class="gl-stat-card gl-top-accent-<?= $warna ?> d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="gl-stat-label mb-1"><?= $label ?></div>
                        <div class="gl-stat-value"><?= (int) $status[$kunci] ?></div>
                    </div>
                    <div class="gl-stat-icon <?= $bgClass ?>" aria-hidden="true">
                        <i class="bi <?= $ikon ?>"></i>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Progress + Secondary Stats -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="gl-card p-4 h-100 d-flex flex-column justify-content-center">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-bold"><i class="bi bi-trophy-fill text-warning me-1"></i> Progres Tamat</div>
                <span class="badge rounded-pill bg-soft-success fs-6"><?= $persen ?>%</span>
            </div>
            <div class="progress mb-2" style="height: 12px; border-radius: 999px;"
                 role="progressbar" aria-label="Progres game tamat"
                 aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar bg-success" style="width: <?= $persen ?>%; border-radius: 999px;"></div>
            </div>
            <div class="small text-body-secondary">
                <strong><?= $status['completed'] ?></strong> dari <strong><?= $total ?></strong> game di backlog sudah kamu tamatkan.
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="row g-3 h-100">
            <div class="col-6 col-sm-3 col-lg-6">
                <a href="<?= base_url('user/artikel') ?>" class="text-decoration-none">
                    <div class="gl-stat-card d-flex align-items-center gap-3 py-3">
                        <div class="gl-stat-icon bg-soft-warning" style="width: 38px; height: 38px; font-size: 1rem;">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 lh-1" style="color: var(--gl-text);"><?= (int) $jmlArtikel ?></div>
                            <div class="gl-stat-label">Artikel</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-sm-3 col-lg-6">
                <a href="<?= base_url('user/galeri') ?>" class="text-decoration-none">
                    <div class="gl-stat-card d-flex align-items-center gap-3 py-3">
                        <div class="gl-stat-icon bg-soft-info" style="width: 38px; height: 38px; font-size: 1rem;">
                            <i class="bi bi-images"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 lh-1" style="color: var(--gl-text);"><?= (int) $jmlGaleri ?></div>
                            <div class="gl-stat-label">Screenshot</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-sm-3 col-lg-6">
                <div class="gl-stat-card d-flex align-items-center gap-3 py-3">
                    <div class="gl-stat-icon bg-soft-primary" style="width: 38px; height: 38px; font-size: 1rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4 lh-1"><?= (int) $jmlFollower ?></div>
                        <div class="gl-stat-label">Follower</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-3 col-lg-6">
                <a href="<?= base_url('user/feed') ?>" class="text-decoration-none">
                    <div class="gl-stat-card d-flex align-items-center gap-3 py-3">
                        <div class="gl-stat-icon bg-soft-success" style="width: 38px; height: 38px; font-size: 1rem;">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 lh-1" style="color: var(--gl-text);"><?= (int) $jmlFollowing ?></div>
                            <div class="gl-stat-label">Mengikuti</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Currently Playing -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="gl-section-title"><i class="bi bi-play-circle"></i> Sedang Dimainkan</h2>
    <a class="small fw-semibold text-decoration-none" href="<?= base_url('user/backlog?status=playing') ?>">
        Kelola semua <i class="bi bi-arrow-right"></i>
    </a>
</div>

<?php if (! $sedangMain): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-controller"></i></div>
        <h3 class="h6 fw-bold mb-1">Belum ada game berstatus Playing</h3>
        <p class="small text-body-secondary mb-3">Tambahkan game yang sedang kamu mainkan agar progresnya mudah dipantau.</p>
        <a href="<?= base_url('user/backlog/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Game
        </a>
    </div>
<?php else: ?>
    <div class="gl-card overflow-hidden">
        <?php foreach ($sedangMain as $b): ?>
            <a class="gl-feed-item d-flex flex-wrap justify-content-between align-items-center gap-2 text-decoration-none text-reset"
               href="<?= base_url('user/backlog/edit/' . $b['id']) ?>">
                <div class="d-flex align-items-center gap-3">
                    <span class="gl-stat-icon bg-soft-primary" style="width: 38px; height: 38px; font-size: 1rem;">
                        <i class="bi bi-play-fill"></i>
                    </span>
                    <div>
                        <div class="fw-semibold"><?= esc($b['judul']) ?></div>
                        <div class="small text-body-secondary"><?= esc($b['platform']) ?></div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="gl-prio-dots" title="Prioritas <?= (int) $b['prioritas'] ?>">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="gl-prio-dot <?= $i <= (6 - (int) $b['prioritas']) ? 'filled' : '' ?>"></span>
                        <?php endfor; ?>
                    </div>
                    <span class="small fw-semibold text-primary">Edit <i class="bi bi-chevron-right"></i></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
