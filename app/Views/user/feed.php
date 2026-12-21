<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<div class="mb-4">
    <h1 class="h2 gl-page-title mb-1">Feed Aktivitas</h1>
    <p class="text-body-secondary mb-0">Pantau pembaruan backlog dan artikel terbaru dari pemain yang kamu ikuti.</p>
</div>

<?php if (! $punyaIkut): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-people"></i></div>
        <h2 class="h5 fw-bold mb-1">Kamu belum mengikuti siapa pun</h2>
        <p class="small text-body-secondary mb-3 mx-auto" style="max-width: 440px;">
            Kunjungi profil pemain dari halaman Dashboard atau Katalog Game, lalu klik tombol <strong>Ikuti</strong> agar aktivitas mereka muncul di sini.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-primary btn-sm">Ke Dashboard</a>
            <a href="<?= base_url('game') ?>" class="btn btn-outline-secondary btn-sm">Jelajahi Katalog</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-6">
            <h2 class="gl-section-title mb-3"><i class="bi bi-clock-history"></i> Backlog Terbaru</h2>
            <div class="gl-card overflow-hidden">
                <?php if (! $aktivitas): ?>
                    <div class="p-4 text-center text-body-secondary small">Belum ada aktivitas backlog terbaru.</div>
                <?php else: ?>
                    <?php foreach ($aktivitas as $b): ?>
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
                                        <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($b['updated_at'])) ?>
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
            <h2 class="gl-section-title mb-3"><i class="bi bi-journal-text"></i> Artikel Terbaru</h2>
            <?php if (! $artikel): ?>
                <div class="gl-card p-4 text-center text-body-secondary small">Belum ada artikel terbaru.</div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach ($artikel as $a): ?>
                        <article class="card gl-card-hover position-relative">
                            <div class="card-body p-3">
                                <a class="fw-bold text-decoration-none text-reset stretched-link d-block mb-1"
                                   href="<?= base_url('artikel/' . $a['id']) ?>">
                                    <?= esc($a['judul']) ?>
                                </a>
                                <div class="small text-body-secondary">
                                    <i class="bi bi-person me-1"></i><?= esc($a['penulis']) ?>
                                    <span class="mx-1">&middot;</span>
                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($a['created_at'])) ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
