<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/user_nav') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Artikel Saya</h1>
        <p class="text-body-secondary mb-0">Kelola review, panduan, dan catatan game yang kamu tulis.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('user/artikel/tambah') ?>">
        <i class="bi bi-pencil-square me-1"></i> Tulis Artikel
    </a>
</div>

<?php if (! $artikel): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-journal-text"></i></div>
        <h2 class="h5 fw-bold mb-1">Belum ada artikel</h2>
        <p class="small text-body-secondary mb-3">Tulis review atau catatan bermain pertamamu untuk dibagikan ke komunitas!</p>
        <a class="btn btn-primary btn-sm" href="<?= base_url('user/artikel/tambah') ?>">+ Tulis Artikel</a>
    </div>
<?php else: ?>
    <div class="gl-table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Judul Artikel</th>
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
                        <td>
                            <?php if (! empty($a['judul_game'])): ?>
                                <span class="gl-chip"><i class="bi bi-controller"></i> <?= esc($a['judul_game']) ?></span>
                            <?php else: ?>
                                <span class="text-body-secondary small">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-body-secondary text-nowrap">
                            <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($a['created_at'])) ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('artikel/' . $a['id']) ?>" title="Lihat artikel">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a class="btn btn-sm btn-outline-primary" href="<?= base_url('user/artikel/edit/' . $a['id']) ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="<?= base_url('user/artikel/hapus/' . $a['id']) ?>" method="post" class="d-inline"
                                  data-confirm="Hapus artikel ini beserta seluruh komentarnya?">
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
