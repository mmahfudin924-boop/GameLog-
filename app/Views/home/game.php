<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $adaFilter = ($q !== '' || $genre !== '' || $platform !== ''); ?>

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Katalog Game</h1>
        <p class="text-body-secondary mb-0">Temukan game berdasarkan judul, genre, atau platform favoritmu.</p>
    </div>
    <?php if (session('logged_in')): ?>
        <a href="<?= base_url('user/backlog/tambah') ?>" class="btn btn-primary btn-sm align-self-start align-self-md-auto">
            <i class="bi bi-plus-lg me-1"></i> Tambah ke Backlog
        </a>
    <?php endif; ?>
</div>

<!-- Search & Filter Card -->
<div class="gl-card p-3 p-md-4 mb-4">
    <form method="get" action="<?= base_url('game') ?>" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label small text-body-secondary mb-1">Pencarian</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-body-secondary"><i class="bi bi-search"></i></span>
                <input type="search" id="q" name="q" class="form-control border-start-0 ps-0"
                       placeholder="Cari judul game..." value="<?= esc($q, 'attr') ?>">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label for="genre" class="form-label small text-body-secondary mb-1">Genre</label>
            <select id="genre" name="genre" class="form-select" aria-label="Filter genre">
                <option value="">Semua genre</option>
                <?php foreach ($daftarGenre as $g): ?>
                    <option value="<?= esc($g, 'attr') ?>" <?= $g === $genre ? 'selected' : '' ?>><?= esc($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label for="platform" class="form-label small text-body-secondary mb-1">Platform</label>
            <select id="platform" name="platform" class="form-select" aria-label="Filter platform">
                <option value="">Semua platform</option>
                <?php foreach ($daftarPlatform as $p): ?>
                    <option value="<?= esc($p, 'attr') ?>" <?= $p === $platform ? 'selected' : '' ?>><?= esc($p) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            <?php if ($adaFilter): ?>
                <a class="btn btn-outline-secondary" href="<?= base_url('game') ?>" title="Reset filter" aria-label="Reset filter">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($adaFilter): ?>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top" style="border-color: var(--gl-border) !important;">
            <span class="small text-body-secondary">Filter aktif:</span>
            <?php if ($q !== ''): ?><span class="gl-chip"><i class="bi bi-search"></i> "<?= esc($q) ?>"</span><?php endif; ?>
            <?php if ($genre !== ''): ?><span class="gl-chip"><i class="bi bi-tag"></i> <?= esc($genre) ?></span><?php endif; ?>
            <?php if ($platform !== ''): ?><span class="gl-chip"><i class="bi bi-display"></i> <?= esc($platform) ?></span><?php endif; ?>
            <a href="<?= base_url('game') ?>" class="small fw-semibold text-decoration-none ms-1">Reset semua</a>
        </div>
    <?php endif; ?>
</div>

<!-- Results Grid -->
<?php if (! $games): ?>
    <div class="gl-empty">
        <div class="gl-empty-icon"><i class="bi bi-search"></i></div>
        <h2 class="h5 fw-bold mb-1">Tidak ada game ditemukan</h2>
        <p class="text-body-secondary small mb-3">Coba ubah kata kunci pencarian atau hapus filter yang sedang aktif.</p>
        <a href="<?= base_url('game') ?>" class="btn btn-outline-primary btn-sm">Tampilkan Semua Game</a>
    </div>
<?php else: ?>
    <div class="row g-3 g-md-4">
        <?php foreach ($games as $g): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card gl-card-hover h-100">
                    <div class="gl-media-wrap">
                        <?php if ($g['tahun']): ?>
                            <span class="gl-rank-badge"><?= esc($g['tahun']) ?></span>
                        <?php endif; ?>
                        <?= tampil_gambar($g['cover'], 'cover', $g['judul'], 'cover-img') ?>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <h2 class="h6 fw-bold mb-2">
                            <a class="stretched-link text-decoration-none text-reset" href="<?= base_url('game/' . $g['id']) ?>">
                                <?= esc($g['judul']) ?>
                            </a>
                        </h2>
                        <div class="d-flex flex-wrap gap-1 mt-auto">
                            <span class="gl-chip"><i class="bi bi-tag"></i><?= esc($g['genre']) ?></span>
                            <span class="gl-chip"><i class="bi bi-display"></i><?= esc($g['platform']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4 pt-2"><?= $pager->links() ?></div>
<?php endif; ?>

<?= $this->endSection() ?>
