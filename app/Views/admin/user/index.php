<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Kelola User</h1>
        <p class="text-body-secondary mb-0">Atur akun pengguna, role admin/user, dan moderasi profil pemain.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('admin/user/tambah') ?>">
        <i class="bi bi-person-plus me-1"></i> Tambah User
    </a>
</div>

<div class="gl-card p-3 mb-4">
    <form method="get" action="<?= base_url('admin/user') ?>" class="d-flex flex-wrap gap-2" style="max-width: 520px;">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-transparent border-end-0 text-body-secondary"><i class="bi bi-search"></i></span>
            <input type="search" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama atau email..." value="<?= esc($q, 'attr') ?>">
        </div>
        <button class="btn btn-primary px-3" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-secondary" href="<?= base_url('admin/user') ?>" title="Reset"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </form>
</div>

<?php if (! $users): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-people"></i></div>
        <h2 class="h5 fw-bold mb-1">Tidak ada user yang cocok</h2>
        <p class="small text-body-secondary mb-0">Coba ubah kata kunci pencarian.</p>
    </div>
<?php else: ?>
    <div class="gl-table-card mb-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Daftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="text-body-secondary small"><?= (int) $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?= tampil_gambar($u['avatar'], 'avatar', $u['nama'], 'avatar-sm') ?>
                                <a class="fw-semibold text-decoration-none" href="<?= base_url('pemain/' . $u['id']) ?>">
                                    <?= esc($u['nama']) ?>
                                </a>
                            </div>
                        </td>
                        <td class="small text-body-secondary"><?= esc($u['email']) ?></td>
                        <td>
                            <span class="badge rounded-pill <?= $u['role'] === 'admin' ? 'bg-dark text-white' : 'bg-soft-slate' ?>">
                                <i class="bi <?= $u['role'] === 'admin' ? 'bi-shield-check' : 'bi-person' ?> me-1"></i><?= esc($u['role']) ?>
                            </span>
                        </td>
                        <td class="small text-body-secondary text-nowrap"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/user/edit/' . $u['id']) ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php if ((int) $u['id'] !== (int) session('user_id')): ?>
                                <form action="<?= base_url('admin/user/hapus/' . $u['id']) ?>" method="post" class="d-inline"
                                      data-confirm="Hapus user <?= esc($u['nama'], 'attr') ?> beserta seluruh backlog, artikel, dan galerinya?">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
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
