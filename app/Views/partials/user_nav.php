<?php
$seg2 = service('request')->getUri()->getSegment(2);
$tabs = [
    'dashboard' => ['Dashboard', 'bi-speedometer2'],
    'backlog'   => ['Backlog', 'bi-list-check'],
    'galeri'    => ['Galeri', 'bi-images'],
    'artikel'   => ['Artikel', 'bi-journal-text'],
    'feed'      => ['Feed', 'bi-activity'],
    'profil'    => ['Profil', 'bi-person-gear'],
];
?>
<div class="gl-panel-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2">
        <span class="gl-panel-badge bg-soft-primary">
            <i class="bi bi-person-circle"></i> Panel Pemain
        </span>
    </div>
    <nav class="gl-panel-nav" aria-label="Menu panel pemain">
        <?php foreach ($tabs as $k => [$label, $icon]): ?>
            <a class="nav-link <?= $seg2 === $k ? 'active' : '' ?>" href="<?= base_url('user/' . $k) ?>">
                <i class="bi <?= $icon ?>"></i>
                <span><?= $label ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</div>
