<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Kelola Artikel</h1>
        <p class="text-body-secondary mb-0">Kelola dan moderasi seluruh artikel serta review yang diterbitkan pengguna.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('admin/artikel/tambah') ?>">
        <i class="bi bi-pencil-square me-1"></i> Tambah Artikel
    </a>
</div>

<div class="gl-card p-3 mb-4">
    <form method="get" action="<?= base_url('admin/artikel') ?>" class="d-flex flex-wrap gap-2" style="max-width: 520px;">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-transparent border-end-0 text-body-secondary"><i class="bi bi-search"></i></span>
            <input type="search" name="q" class="form-control border-start-0 ps-0" placeholder="Cari judul atau penulis..." value="<?= esc($q, 'attr') ?>">
        </div>
        <button class="btn btn-primary px-3" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-secondary" href="<?= base_url('admin/artikel') ?>" title="Reset"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </form>
</div>

<?php if (! $artikel): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-journal-text"></i></div>
        <h2 class="h5 fw-bold mb-1">Tidak ada artikel yang cocok</h2>
        <p class="small text-body-secondary mb-0">Coba ubah kata kunci pencarian.</p>
    </div>
<?php else: ?>
    <div class="gl-table-card mb-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Judul Artikel</th>
                        <th>Penulis</th>
                        <th>Game</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($artikel as $a): ?>
                    <tr>
                        <td>
                            <a class="fw-semibold text-decoration-none" href="<?= base_url('artikel/' . $a['id']) ?>">
                                <?= esc($a['judul']) ?>
                            </a>
                        </td>
                        <td class="small"><?= esc($a['penulis']) ?></td>
                        <td>
                            <?php if (! empty($a['judul_game'])): ?>
                                <span class="gl-chip"><?= esc($a['judul_game']) ?></span>
                            <?php else: ?>
                                <span class="text-body-secondary small">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-body-secondary text-nowrap"><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('artikel/' . $a['id']) ?>" title="Lihat artikel">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/artikel/edit/' . $a['id']) ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="<?= base_url('admin/artikel/hapus/' . $a['id']) ?>" method="post" class="d-inline"
                                  data-confirm="Hapus artikel <?= esc($a['judul'], 'attr') ?> beserta komentarnya?">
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

<?= $pager->links() ?>

<?= $this->endSection() ?>
