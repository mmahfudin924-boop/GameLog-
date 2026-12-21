<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Pesan Masuk</h1>
        <p class="text-body-secondary mb-0">Daftar pesan, saran, dan permintaan penambahan game dari pengunjung.</p>
    </div>
    <?php if ($pesan): ?>
        <span class="gl-chip"><i class="bi bi-envelope-fill text-primary"></i> <?= count($pesan) ?> ditampilkan</span>
    <?php endif; ?>
</div>

<?php if (! $pesan): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-inbox"></i></div>
        <h2 class="h5 fw-bold mb-1">Belum ada pesan masuk</h2>
        <p class="small text-body-secondary mb-0">Pesan dari formulir Contact Us akan muncul di halaman ini.</p>
    </div>
<?php else: ?>
    <div class="d-grid gap-3 mb-4">
        <?php foreach ($pesan as $p):
            $inisial = mb_strtoupper(mb_substr(trim((string) $p['nama']), 0, 1)) ?: 'P';
        ?>
            <article class="gl-card p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-3">
                    <div class="d-flex align-items-start gap-3 min-w-0">
                        <div class="avatar-sm img-placeholder img-placeholder-avatar flex-shrink-0" aria-hidden="true">
                            <?= esc($inisial) ?>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold"><?= esc($p['nama']) ?></div>
                            <div class="small text-body-secondary d-flex flex-wrap align-items-center gap-2">
                                <a class="text-decoration-none" href="mailto:<?= esc($p['email'], 'attr') ?>">
                                    <i class="bi bi-envelope me-1"></i><?= esc($p['email']) ?>
                                </a>
                                <span>&middot;</span>
                                <span><i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($p['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-shrink-0">
                        <a class="btn btn-sm btn-outline-primary" href="mailto:<?= esc($p['email'], 'attr') ?>?subject=Re:%20Pesan%20GameLog">
                            <i class="bi bi-reply me-1"></i> Balas
                        </a>
                        <form action="<?= base_url('admin/kontak/hapus/' . $p['id']) ?>" method="post"
                              data-confirm="Hapus pesan dari <?= esc($p['nama'], 'attr') ?>?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus pesan">
                                <i class="bi bi-trash3"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-3 p-3 rounded-3 small" style="background: var(--gl-surface-subtle); line-height: 1.7;">
                    <?= nl2br(esc($p['pesan'])) ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $pager->links() ?>

<?= $this->endSection() ?>
