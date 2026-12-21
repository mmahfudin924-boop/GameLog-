<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/admin_nav') ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h2 gl-page-title mb-1">Laporan Website</h1>
        <p class="text-body-secondary mb-0">Statistik keseluruhan, tren pertumbuhan pemain, dan aktivitas terbaru.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/game/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Game
        </a>
        <a href="<?= base_url('admin/user/tambah') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </a>
    </div>
</div>

<!-- KPI Summary Cards -->
<?php
$adminStatMeta = [
    'User'     => ['bi-people-fill', 'bg-soft-primary'],
    'Game'     => ['bi-controller', 'bg-soft-info'],
    'Backlog'  => ['bi-collection-play-fill', 'bg-soft-success'],
    'Artikel'  => ['bi-journal-richtext', 'bg-soft-warning'],
    'Galeri'   => ['bi-images', 'bg-soft-primary'],
    'Komentar' => ['bi-chat-left-text-fill', 'bg-soft-slate'],
    'Pesan'    => ['bi-envelope-fill', 'bg-soft-danger'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($statistik as $label => $nilai):
        [$ikon, $bgClass] = $adminStatMeta[$label] ?? ['bi-bar-chart-fill', 'bg-soft-slate'];
    ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="gl-stat-card text-center py-3 px-2">
                <div class="gl-stat-icon <?= $bgClass ?> mx-auto mb-2" style="width: 38px; height: 38px; font-size: 1.05rem;">
                    <i class="bi <?= $ikon ?>"></i>
                </div>
                <div class="gl-stat-value fs-3"><?= number_format((int) $nilai) ?></div>
                <div class="gl-stat-label"><?= esc($label) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="gl-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-pie-chart-fill text-primary me-1"></i> Status Backlog (Semua Pemain)</h2>
            <div style="position: relative; height: 260px;">
                <canvas id="grafikStatus" role="img" aria-label="Diagram donat jumlah backlog per status"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="gl-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-bar-chart-fill text-info me-1"></i> Genre Terpopuler</h2>
            <?php if (! $genre): ?>
                <div class="d-flex align-items-center justify-content-center h-75 text-body-secondary small">
                    Belum ada data backlog.
                </div>
            <?php else: ?>
                <div style="position: relative; height: 260px;">
                    <canvas id="grafikGenre" role="img" aria-label="Diagram batang genre game terpopuler"></canvas>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="gl-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-graph-up-arrow text-success me-1"></i> Pertumbuhan User (12 Bulan)</h2>
            <div style="position: relative; height: 260px;">
                <canvas id="grafikUser" role="img" aria-label="Diagram garis pendaftaran user baru per bulan"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users & Messages -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="gl-section-title"><i class="bi bi-people"></i> User Terbaru</h2>
            <a href="<?= base_url('admin/user') ?>" class="small fw-semibold text-decoration-none">Kelola user <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="gl-table-card">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr><th>Nama</th><th>Email</th><th>Role</th><th class="text-end">Daftar</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($userBaru as $u): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($u['nama']) ?></td>
                            <td class="small text-body-secondary"><?= esc($u['email']) ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $u['role'] === 'admin' ? 'bg-dark text-white' : 'bg-soft-slate' ?>">
                                    <?= esc($u['role']) ?>
                                </span>
                            </td>
                            <td class="text-end small text-body-secondary text-nowrap"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="gl-section-title"><i class="bi bi-envelope"></i> Pesan Terbaru</h2>
            <a href="<?= base_url('admin/kontak') ?>" class="small fw-semibold text-decoration-none">Semua pesan <i class="bi bi-arrow-right"></i></a>
        </div>
        <?php if (! $pesanBaru): ?>
            <div class="gl-card p-4 text-center text-body-secondary small">Belum ada pesan masuk.</div>
        <?php else: ?>
            <div class="d-grid gap-2">
                <?php foreach ($pesanBaru as $p): ?>
                    <div class="gl-card p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-semibold small"><?= esc($p['nama']) ?></div>
                            <span class="text-body-secondary" style="font-size: 0.75rem;"><?= date('d M Y', strtotime($p['created_at'])) ?></span>
                        </div>
                        <div class="small text-body-secondary mb-1"><?= esc($p['email']) ?></div>
                        <div class="small"><?= esc(ringkas($p['pesan'], 140)) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    <?php $jf = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT; ?>
    const labelStatus = ['Backlog', 'Playing', 'Completed', 'Dropped'];
    const dataStatus  = <?= json_encode(array_values($status), $jf) ?>;
    const labelGenre  = <?= json_encode(array_column($genre, 'genre'), $jf) ?>;
    const dataGenre   = <?= json_encode(array_map('intval', array_column($genre, 'jumlah')), $jf) ?>;
    const labelBulan  = <?= json_encode(array_keys($bulan), $jf) ?>;
    const dataBulan   = <?= json_encode(array_values($bulan), $jf) ?>;

    const charts = [];

    function chartColors() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            text: isDark ? '#cbd5e1' : '#475569',
            grid: isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.25)',
        };
    }

    const c = chartColors();

    charts.push(new Chart(document.getElementById('grafikStatus'), {
        type: 'doughnut',
        data: {
            labels: labelStatus,
            datasets: [{
                data: dataStatus,
                backgroundColor: ['#64748b', '#4f46e5', '#059669', '#dc2626'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { color: c.text, usePointStyle: true, padding: 14 } } }
        }
    }));

    const elGenre = document.getElementById('grafikGenre');
    if (elGenre) {
        charts.push(new Chart(elGenre, {
            type: 'bar',
            data: {
                labels: labelGenre,
                datasets: [{ label: 'Jumlah backlog', data: dataGenre, backgroundColor: '#0ea5e9', borderRadius: 6 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: c.text }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0, color: c.text }, grid: { color: c.grid } }
                }
            }
        }));
    }

    charts.push(new Chart(document.getElementById('grafikUser'), {
        type: 'line',
        data: {
            labels: labelBulan,
            datasets: [{
                label: 'User baru',
                data: dataBulan,
                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.14)',
                fill: true,
                tension: 0.35,
                pointRadius: 3,
                pointHoverRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: c.text, maxRotation: 45 }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0, color: c.text }, grid: { color: c.grid } }
            }
        }
    }));

    window.addEventListener('gamelog:themechange', () => {
        const nc = chartColors();
        charts.forEach((ch) => {
            if (ch.options.plugins && ch.options.plugins.legend && ch.options.plugins.legend.labels) {
                ch.options.plugins.legend.labels.color = nc.text;
            }
            if (ch.options.scales) {
                if (ch.options.scales.x && ch.options.scales.x.ticks) ch.options.scales.x.ticks.color = nc.text;
                if (ch.options.scales.y) {
                    if (ch.options.scales.y.ticks) ch.options.scales.y.ticks.color = nc.text;
                    if (ch.options.scales.y.grid) ch.options.scales.y.grid.color = nc.grid;
                }
            }
            ch.update();
        });
    });
})();
</script>
<?= $this->endSection() ?>
