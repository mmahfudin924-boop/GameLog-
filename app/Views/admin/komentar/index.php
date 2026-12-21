<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="mb-4">
    <h1 class="h2 gl-page-title mb-1">Moderasi Komentar</h1>
    <p class="text-body-secondary mb-0">Pantau diskusi pengguna dan hapus komentar yang melanggar aturan.</p>
</div>

<div class="gl-card p-3 mb-4">
    <form method="get" action="<?= base_url('admin/komentar') ?>" class="d-flex flex-wrap gap-2" style="max-width: 520px;">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-transparent border-end-0 text-body-secondary"><i class="bi bi-search"></i></span>
            <input type="search" name="q" class="form-control border-start-0 ps-0" placeholder="Cari isi komentar atau penulis..." value="<?= esc($q, 'attr') ?>">
        </div>
        <button class="btn btn-primary px-3" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-secondary" href="<?= base_url('admin/komentar') ?>" title="Reset"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </form>
</div>

<?php if (! $komentar): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-chat-left-text"></i></div>
        <h2 class="h5 fw-bold mb-1">Tidak ada komentar ditemukan</h2>
        <p class="small text-body-secondary mb-0">Belum ada komentar atau tidak cocok dengan kata kunci.</p>
    </div>
<?php else: ?>
    <div class="gl-table-card mb-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Penulis</th>
                        <th>Komentar</th>
                        <th>Artikel</th>
                        <th>Waktu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($komentar as $k): ?>
                    <tr>
                        <td class="fw-semibold text-nowrap"><?= esc($k['penulis']) ?></td>
                        <td class="small" style="min-width: 240px; line-height: 1.55;"><?= nl2br(esc($k['isi'])) ?></td>
                        <td>
                            <a class="small text-decoration-none fw-medium" href="<?= base_url('artikel/' . $k['artikel_id']) ?>">
                                <?= esc(ringkas($k['judul_artikel'], 44)) ?>
                            </a>
                        </td>
                        <td class="small text-body-secondary text-nowrap">
                            <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($k['created_at'])) ?>
                        </td>
                        <td class="text-end">
                            <form action="<?= base_url('admin/komentar/hapus/' . $k['id']) ?>" method="post"
                                  data-confirm="Hapus komentar dari <?= esc($k['penulis'], 'attr') ?>?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                    <i class="bi bi-trash3"></i> Hapus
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

<?= $pager->links() ?>

<?= $this->endSection() ?>
