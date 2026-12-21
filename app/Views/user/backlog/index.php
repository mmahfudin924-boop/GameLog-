<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Backlog Saya</h1>
        <p class="text-body-secondary mb-0">Kelola daftar game, prioritas, status bermain, dan rating pribadimu.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('user/backlog/tambah') ?>">
        <i class="bi bi-plus-lg me-1"></i> Tambah Game
    </a>
</div>

<!-- Status Filter Tabs -->
<div class="gl-card p-2 mb-4">
    <nav class="gl-panel-nav" aria-label="Filter status backlog">
        <a class="nav-link <?= $status === '' ? 'active' : '' ?>" href="<?= base_url('user/backlog') ?>">
            <i class="bi bi-collection"></i> Semua
        </a>
        <?php foreach ([
            'backlog'   => ['Backlog', 'bi-bookmark'],
            'playing'   => ['Playing', 'bi-play-circle'],
            'completed' => ['Completed', 'bi-check-circle'],
            'dropped'   => ['Dropped', 'bi-x-circle'],
        ] as $k => [$l, $icon]): ?>
            <a class="nav-link <?= $status === $k ? 'active' : '' ?>" href="<?= base_url('user/backlog?status=' . $k) ?>">
                <i class="bi <?= $icon ?>"></i> <?= $l ?>
            </a>
        <?php endforeach; ?>
    </nav>
</div>

<?php if (! $daftar): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-list-check"></i></div>
        <h2 class="h5 fw-bold mb-1">Belum ada game di daftar ini</h2>
        <p class="small text-body-secondary mb-3">Jelajahi katalog game atau tambahkan game baru ke backlog kamu.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="<?= base_url('user/backlog/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Game</a>
            <a href="<?= base_url('game') ?>" class="btn btn-outline-secondary btn-sm">Jelajahi Katalog</a>
        </div>
    </div>
<?php else: ?>
    <div class="gl-table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Game</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Rating</th>
                        <th>Catatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($daftar as $b): ?>
                    <tr>
                        <td>
                            <a class="fw-semibold text-decoration-none" href="<?= base_url('game/' . $b['game_id']) ?>">
                                <?= esc($b['judul']) ?>
                            </a>
                            <div class="small text-body-secondary"><?= esc($b['genre']) ?> &middot; <?= esc($b['platform']) ?></div>
                        </td>
                        <td><?= badge_status($b['status']) ?></td>
                        <td>
                            <div class="gl-prio-dots" title="Prioritas <?= (int) $b['prioritas'] ?> (1 tertinggi)">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="gl-prio-dot <?= $i <= (6 - (int) $b['prioritas']) ? 'filled' : '' ?>"></span>
                                <?php endfor; ?>
                                <span class="small text-body-secondary ms-1"><?= (int) $b['prioritas'] ?></span>
                            </div>
                        </td>
                        <td>
                            <?php if ($b['rating'] !== null): ?>
                                <span class="gl-rating-badge"><i class="bi bi-star-fill"></i> <?= (int) $b['rating'] ?>/10</span>
                            <?php else: ?>
                                <span class="text-body-secondary small">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-body-secondary"><?= esc(ringkas($b['catatan'] ?? '', 60)) ?: '-' ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= base_url('user/backlog/edit/' . $b['id']) ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="<?= base_url('user/backlog/hapus/' . $b['id']) ?>" method="post" class="d-inline"
                                  data-confirm="Hapus game <?= esc($b['judul'], 'attr') ?> dari backlog kamu?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
