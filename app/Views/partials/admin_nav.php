<?php
$seg2 = service('request')->getUri()->getSegment(2);
$tabs = [
    'dashboard' => ['Dashboard', 'bi-speedometer2'],
    'user'      => ['User', 'bi-people'],
    'game'      => ['Game', 'bi-controller'],
    'artikel'   => ['Artikel', 'bi-journal-text'],
    'galeri'    => ['Galeri', 'bi-images'],
    'komentar'  => ['Komentar', 'bi-chat-left-text'],
    'kontak'    => ['Pesan', 'bi-envelope'],
];
?>
<div class="gl-panel-header d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2">
        <span class="gl-panel-badge bg-soft-danger">
            <i class="bi bi-shield-lock-fill"></i> Panel Admin
        </span>
    </div>
    <nav class="gl-panel-nav gl-panel-nav-admin" aria-label="Menu panel admin">
        <?php foreach ($tabs as $k => [$label, $icon]): ?>
            <a class="nav-link <?= $seg2 === $k ? 'active' : '' ?>" href="<?= base_url('admin/' . $k) ?>">
                <i class="bi <?= $icon ?>"></i>
                <span><?= $label ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</div>
