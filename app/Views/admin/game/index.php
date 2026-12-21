<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Kelola Game</h1>
        <p class="text-body-secondary mb-0">Kelola master data katalog game beserta cover, genre, platform, dan tahun rilis.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('admin/game/tambah') ?>">
        <i class="bi bi-plus-lg me-1"></i> Tambah Game
    </a>
</div>

<div class="gl-card p-3 mb-4">
    <form method="get" action="<?= base_url('admin/game') ?>" class="d-flex flex-wrap gap-2" style="max-width: 520px;">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-transparent border-end-0 text-body-secondary"><i class="bi bi-search"></i></span>
            <input type="search" name="q" class="form-control border-start-0 ps-0" placeholder="Cari judul, genre, platform..." value="<?= esc($q, 'attr') ?>">
        </div>
        <button class="btn btn-primary px-3" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-secondary" href="<?= base_url('admin/game') ?>" title="Reset"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </form>
</div>

<?php if (! $games): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-controller"></i></div>
        <h2 class="h5 fw-bold mb-1">Tidak ada game yang cocok</h2>
        <p class="small text-body-secondary mb-0">Coba ubah kata kunci pencarian atau tambah game baru.</p>
    </div>
<?php else: ?>
    <div class="gl-table-card mb-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width: 96px;">Cover</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Platform</th>
                        <th>Tahun</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($games as $g): ?>
                    <tr>
                        <td><?= tampil_gambar($g['cover'], 'cover', $g['judul'], 'thumb-sm') ?></td>
                        <td>
                            <a class="fw-semibold text-decoration-none" href="<?= base_url('game/' . $g['id']) ?>">
                                <?= esc($g['judul']) ?>
                            </a>
                        </td>
                        <td><span class="gl-chip"><?= esc($g['genre']) ?></span></td>
                        <td><span class="gl-chip"><?= esc($g['platform']) ?></span></td>
                        <td class="small text-body-secondary"><?= esc($g['tahun'] ?? '-') ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('game/' . $g['id']) ?>" title="Lihat detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/game/edit/' . $g['id']) ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="<?= base_url('admin/game/hapus/' . $g['id']) ?>" method="post" class="d-inline"
                                  data-confirm="Hapus game <?= esc($g['judul'], 'attr') ?>? Catatan backlog pemain untuk game ini juga akan terhapus.">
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
