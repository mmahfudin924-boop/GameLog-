<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="gl-article-wrap mx-auto">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('artikel') ?>" class="text-decoration-none">Artikel</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 260px;" aria-current="page"><?= esc($artikel['judul']) ?></li>
        </ol>
    </nav>

    <!-- Article Card -->
    <article class="gl-card overflow-hidden mb-5">
        <?php if ($artikel['gambar']): ?>
            <?= tampil_gambar($artikel['gambar'], 'artikel', $artikel['judul'], 'cover-img') ?>
        <?php endif; ?>

        <div class="p-4 p-md-5">
            <?php if ($artikel['judul_game']): ?>
                <div class="mb-3">
                    <span class="gl-chip"><i class="bi bi-controller text-primary"></i> <?= esc($artikel['judul_game']) ?></span>
                </div>
            <?php endif; ?>

            <h1 class="h2 gl-page-title mb-3"><?= esc($artikel['judul']) ?></h1>

            <div class="d-flex flex-wrap align-items-center gap-3 pb-4 mb-4 border-bottom" style="border-color: var(--gl-border) !important;">
                <?= tampil_gambar($artikel['avatar_penulis'] ?? null, 'avatar', $artikel['penulis'], 'avatar-sm') ?>
                <div>
                    <div class="fw-semibold">
                        <a class="text-decoration-none text-reset" href="<?= base_url('pemain/' . $artikel['user_id']) ?>">
                            <?= esc($artikel['penulis']) ?>
                        </a>
                    </div>
                    <div class="small text-body-secondary">
                        <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($artikel['created_at'])) ?>
                        <?php $menitBaca = max(1, (int) ceil(str_word_count(strip_tags((string) $artikel['isi'])) / 180)); ?>
                        <span class="mx-1">&middot;</span>
                        <i class="bi bi-clock me-1"></i><?= $menitBaca ?> menit baca
                    </div>
                </div>
            </div>

            <div class="gl-prose"><?= nl2br(esc($artikel['isi'])) ?></div>
        </div>
    </article>

    <!-- Comments Section -->
    <section>
        <div class="d-flex align-items-center gap-2 mb-3">
            <h2 class="gl-section-title"><i class="bi bi-chat-dots"></i> Komentar</h2>
            <span class="gl-chip"><?= count($komentar) ?></span>
        </div>

        <?php if (! $komentar): ?>
            <div class="gl-card p-4 text-center text-body-secondary small mb-4">
                <i class="bi bi-chat-square-text fs-3 d-block mb-2 opacity-50"></i>
                Belum ada komentar. Jadilah yang pertama menanggapi artikel ini.
            </div>
        <?php else: ?>
            <div class="d-grid gap-3 mb-4">
                <?php foreach ($komentar as $k): ?>
                    <div class="gl-card p-3 p-md-4">
                        <div class="d-flex align-items-start gap-3">
                            <?= tampil_gambar($k['avatar'], 'avatar', $k['penulis'], 'avatar-sm') ?>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="fw-semibold"><?= esc($k['penulis']) ?></span>
                                    <span class="small text-body-secondary">
                                        <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($k['created_at'])) ?>
                                    </span>
                                </div>
                                <div class="small" style="line-height: 1.65;"><?= nl2br(esc($k['isi'])) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (session('logged_in')): ?>
            <div class="gl-card p-4">
                <h3 class="h6 fw-bold mb-3"><i class="bi bi-reply me-1 text-primary"></i> Tulis Komentar</h3>
                <form action="<?= base_url('user/komentar/simpan') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="artikel_id" value="<?= (int) $artikel['id'] ?>">
                    <div class="mb-3">
                        <label for="isi" class="visually-hidden">Isi komentar</label>
                        <textarea id="isi" name="isi" rows="3" class="form-control"
                                  placeholder="Bagikan pendapat atau pertanyaanmu tentang artikel ini..." required></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-send me-1"></i> Kirim Komentar
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="gl-card p-4 text-center">
                <p class="text-body-secondary mb-3">Ingin ikut berdiskusi? Masuk ke akunmu terlebih dahulu.</p>
                <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm px-4">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Berkomentar
                </a>
            </div>
        <?php endif; ?>
    </section>

    <div class="mt-4 pt-2">
        <a href="<?= base_url('artikel') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
        </a>
    </div>
</div>

<?= $this->endSection() ?>
