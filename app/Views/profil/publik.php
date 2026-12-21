<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Profile Header Card -->
<div class="gl-card overflow-hidden mb-4">
    <div class="gl-profile-banner"></div>
    <div class="px-4 pb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
            <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3">
                <div class="gl-profile-avatar-wrap">
                    <?= tampil_gambar($pemain['avatar'], 'avatar', $pemain['nama'], 'avatar-img') ?>
                </div>
                <div class="pb-1">
                    <h1 class="h3 gl-page-title mb-1"><?= esc($pemain['nama']) ?></h1>
                    <div class="small text-body-secondary">
                        <i class="bi bi-calendar3 me-1"></i>Bergabung <?= date('d M Y', strtotime($pemain['created_at'])) ?>
                    </div>
                </div>
            </div>

            <?php if ($bolehFollow): ?>
                <form method="post"
                      action="<?= base_url('user/' . ($sudahFollow ? 'unfollow/' : 'follow/') . $pemain['id']) ?>">
                    <?= csrf_field() ?>
                    <?php if ($sudahFollow): ?>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-person-dash me-1"></i> Berhenti Mengikuti
                        </button>
                    <?php else: ?>
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-person-plus me-1"></i> Ikuti Pemain
                        </button>
                    <?php endif; ?>
                </form>
            <?php elseif ((int) session('user_id') === (int) $pemain['id']): ?>
                <a href="<?= base_url('user/profil') ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit Profil
                </a>
            <?php endif; ?>
        </div>

        <p class="mt-3 mb-3 text-body-secondary" style="max-width: 680px;">
            <?= esc($pemain['bio'] ?: 'Belum ada bio yang ditulis pemain ini.') ?>
        </p>

        <div class="d-flex flex-wrap gap-2">
            <span class="gl-chip"><i class="bi bi-people-fill text-primary"></i> <strong><?= (int) $jmlFollower ?></strong> follower</span>
            <span class="gl-chip"><i class="bi bi-person-check-fill text-info"></i> <strong><?= (int) $jmlFollowing ?></strong> mengikuti</span>
            <span class="gl-chip"><i class="bi bi-list-check text-success"></i> <strong><?= count($backlog) ?></strong> backlog</span>
            <span class="gl-chip"><i class="bi bi-journal-text text-warning"></i> <strong><?= count($artikel) ?></strong> artikel</span>
            <span class="gl-chip"><i class="bi bi-images"></i> <strong><?= count($galeri) ?></strong> screenshot</span>
        </div>

        <?php
        $linkPlatform = $links['platform'] ?? [];
        $linkMedsos   = $links['medsos'] ?? [];
        if ($linkPlatform || $linkMedsos):
        ?>
            <div class="mt-3 pt-3 border-top d-flex flex-column gap-2" style="border-color: var(--gl-border) !important;">
                <?php if ($linkPlatform): ?>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-semibold text-body-secondary me-1">
                            <i class="bi bi-controller"></i> Platform Game:
                        </span>
                        <?php foreach ($linkPlatform as $lnk):
                            $info = \App\Models\UserLinkModel::infoPreset('platform', $lnk['nama_platform']);
                        ?>
                            <a href="<?= esc($lnk['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer"
                               class="gl-link-chip" title="<?= esc($info['nama'] . ' — ' . $lnk['url'], 'attr') ?>">
                                <span class="gl-link-icon-sm" style="background: <?= esc($info['color'], 'attr') ?>;" aria-hidden="true">
                                    <i class="bi <?= esc($info['icon'], 'attr') ?>"></i>
                                </span>
                                <span><?= esc(! empty($lnk['label']) ? $lnk['label'] : $info['nama']) ?></span>
                                <i class="bi bi-box-arrow-up-right opacity-50" style="font-size: 0.7rem;"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($linkMedsos): ?>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-semibold text-body-secondary me-1">
                            <i class="bi bi-share"></i> Media Sosial:
                        </span>
                        <?php foreach ($linkMedsos as $lnk):
                            $info = \App\Models\UserLinkModel::infoPreset('medsos', $lnk['nama_platform']);
                        ?>
                            <a href="<?= esc($lnk['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer"
                               class="gl-link-chip" title="<?= esc($info['nama'] . ' — ' . $lnk['url'], 'attr') ?>">
                                <span class="gl-link-icon-sm" style="background: <?= esc($info['color'], 'attr') ?>;" aria-hidden="true">
                                    <i class="bi <?= esc($info['icon'], 'attr') ?>"></i>
                                </span>
                                <span><?= esc(! empty($lnk['label']) ? $lnk['label'] : $info['nama']) ?></span>
                                <i class="bi bi-box-arrow-up-right opacity-50" style="font-size: 0.7rem;"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Backlog Section -->
<section class="mb-5">
    <h2 class="gl-section-title mb-3"><i class="bi bi-list-check"></i> Backlog (<?= count($backlog) ?>)</h2>
    <?php if (! $backlog): ?>
        <div class="gl-card p-4 text-center text-body-secondary small">Belum ada game di backlog pemain ini.</div>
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
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($backlog as $b): ?>
                        <tr>
                            <td>
                                <a class="fw-semibold text-decoration-none" href="<?= base_url('game/' . $b['game_id']) ?>">
                                    <?= esc($b['judul']) ?>
                                </a>
                            </td>
                            <td><?= badge_status($b['status']) ?></td>
                            <td>
                                <div class="gl-prio-dots" title="Prioritas <?= (int) $b['prioritas'] ?> dari 5">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="gl-prio-dot <?= $i <= (6 - (int) $b['prioritas']) ? 'filled' : '' ?>"></span>
                                    <?php endfor; ?>
                                    <span class="small text-body-secondary ms-1"><?= (int) $b['prioritas'] ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if ($b['rating'] !== null): ?>
                                    <span class="gl-rating-badge"><i class="bi bi-star-fill"></i> <?= esc($b['rating']) ?>/10</span>
                                <?php else: ?>
                                    <span class="text-body-secondary small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-body-secondary"><?= esc($b['catatan'] ?? '') ?: '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Articles Section -->
<section class="mb-5">
    <h2 class="gl-section-title mb-3"><i class="bi bi-journal-text"></i> Artikel (<?= count($artikel) ?>)</h2>
    <?php if (! $artikel): ?>
        <div class="gl-card p-4 text-center text-body-secondary small">Belum menulis artikel.</div>
    <?php else: ?>
        <div class="gl-card overflow-hidden">
            <?php foreach ($artikel as $a): ?>
                <div class="gl-feed-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a class="fw-semibold text-decoration-none" href="<?= base_url('artikel/' . $a['id']) ?>">
                        <i class="bi bi-file-earmark-text me-1 text-primary"></i> <?= esc($a['judul']) ?>
                    </a>
                    <span class="small text-body-secondary">
                        <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($a['created_at'])) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Gallery Section -->
<section>
    <h2 class="gl-section-title mb-3"><i class="bi bi-images"></i> Galeri Screenshot (<?= count($galeri) ?>)</h2>
    <?php if (! $galeri): ?>
        <div class="gl-card p-4 text-center text-body-secondary small">Belum mengunggah screenshot.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($galeri as $g):
                $imgUrl = url_gambar($g['gambar'], 'galeri');
            ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card gl-card-hover h-100">
                        <div class="gl-media-wrap <?= $imgUrl ? 'gl-gallery-card' : '' ?>"
                             <?php if ($imgUrl): ?>
                                 data-lightbox-src="<?= esc($imgUrl, 'attr') ?>"
                                 data-lightbox-caption="<?= esc($g['caption'] ?: 'Screenshot', 'attr') ?>"
                                 data-lightbox-meta="<?= esc('oleh ' . $pemain['nama'], 'attr') ?>"
                                 role="button" tabindex="0"
                             <?php endif; ?>>
                            <?= tampil_gambar($g['gambar'], 'galeri', $g['caption'] ?: 'Screenshot', 'cover-img') ?>
                            <?php if ($imgUrl): ?>
                                <div class="gl-gallery-overlay">
                                    <span class="gl-zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($g['caption']): ?>
                            <div class="card-body p-2 small"><?= esc($g['caption']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>
