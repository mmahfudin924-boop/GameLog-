<?php
$seg = service('request')->getUri()->getSegment(1);
$isLoggedIn = (bool) session('logged_in');
$isAdmin = session('role') === 'admin';
$namaUser = (string) session('nama');
$inisialUser = mb_strtoupper(mb_substr(trim($namaUser), 0, 1)) ?: 'U';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GameLog — Catat, kelola, dan bagikan progres backlog game kamu bersama komunitas pemain.">
    <title><?= esc($title ?? 'GameLog') ?> | GameLog</title>

    <!-- Prevent flash of wrong theme -->
    <script>
        (function () {
            var t = localStorage.getItem('gamelog-theme');
            if (!t && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                t = 'dark';
            }
            if (t === 'dark' || t === 'light') {
                document.documentElement.setAttribute('data-bs-theme', t);
            }
        })();
    </script>

    <!-- Google Fonts: Plus Jakarta Sans & Inter (graceful system-ui fallback) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons (recommended by course material) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Theme Stylesheet -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Sticky Modern Navbar -->
<nav class="navbar navbar-expand-lg sticky-top gl-navbar" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand gl-brand me-lg-4" href="<?= base_url('/') ?>">
            <span class="gl-brand-mark" aria-hidden="true">
                <i class="bi bi-controller"></i>
            </span>
            <span>Game<span style="color: var(--gl-primary);">Log</span></span>
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none">
            <button type="button" class="gl-theme-btn" data-theme-toggle aria-label="Ganti tema">
                <i class="bi bi-moon-stars-fill" data-theme-icon></i>
            </button>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                    aria-controls="mainMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto gap-1 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $seg === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg === 'game' ? 'active' : '' ?>" href="<?= base_url('game') ?>">
                        <i class="bi bi-grid"></i> Katalog Game
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg === 'galeri' ? 'active' : '' ?>" href="<?= base_url('galeri') ?>">
                        <i class="bi bi-images"></i> Galeri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg === 'artikel' ? 'active' : '' ?>" href="<?= base_url('artikel') ?>">
                        <i class="bi bi-journal-text"></i> Artikel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg === 'kontak' ? 'active' : '' ?>" href="<?= base_url('kontak') ?>">
                        <i class="bi bi-envelope"></i> Contact Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg === 'komunitas' ? 'active' : '' ?>" href="<?= base_url('komunitas') ?>">
                        <i class="bi bi-discord"></i> Komunitas
                    </a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-lg-0 pt-2 pt-lg-0 border-top border-lg-0" style="border-color: var(--gl-border) !important;">
                <button type="button" class="gl-theme-btn d-none d-lg-inline-flex" data-theme-toggle aria-label="Ganti tema">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>

                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <a class="gl-user-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="gl-user-initial" aria-hidden="true"><?= esc($inisialUser) ?></span>
                            <span class="text-truncate" style="max-width: 140px;"><?= esc($namaUser) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 p-2" style="min-width: 220px;">
                            <li class="px-2 py-1 mb-1">
                                <div class="fw-bold small text-truncate"><?= esc($namaUser) ?></div>
                                <span class="badge rounded-pill <?= $isAdmin ? 'bg-dark text-white' : 'bg-soft-primary' ?>" style="font-size: 0.7rem;">
                                    <i class="bi <?= $isAdmin ? 'bi-shield-check' : 'bi-person' ?> me-1"></i><?= $isAdmin ? 'Administrator' : 'Pemain' ?>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <?php if ($isAdmin): ?>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="<?= base_url('admin/dashboard') ?>">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i> Panel Admin
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="<?= base_url('user/dashboard') ?>">
                                        <i class="bi bi-collection me-2 text-secondary"></i> Backlog Saya
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="<?= base_url('user/dashboard') ?>">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="<?= base_url('user/backlog') ?>">
                                        <i class="bi bi-list-check me-2 text-secondary"></i> Backlog Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="<?= base_url('user/profil') ?>">
                                        <i class="bi bi-person-gear me-2 text-secondary"></i> Edit Profil
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="<?= base_url('pemain/' . session('user_id')) ?>">
                                    <i class="bi bi-person-badge me-2 text-secondary"></i> Profil Publik
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 text-danger" href="<?= base_url('logout') ?>">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-outline-secondary btn-sm px-3" href="<?= base_url('login') ?>">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a class="btn btn-primary btn-sm px-3" href="<?= base_url('register') ?>">
                        <i class="bi bi-person-plus me-1"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container py-4 py-md-5 flex-grow-1">
    <?= $this->include('partials/alert') ?>
    <?= $this->renderSection('content') ?>
</main>

<!-- Modern Footer -->
<footer class="gl-footer py-4 py-md-5 mt-auto">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-md-5">
                <a class="gl-brand mb-2" href="<?= base_url('/') ?>">
                    <span class="gl-brand-mark" style="width: 30px; height: 30px; font-size: 0.95rem;" aria-hidden="true">
                        <i class="bi bi-controller"></i>
                    </span>
                    <span>Game<span style="color: var(--gl-primary);">Log</span></span>
                </a>
                <p class="small mb-0 mt-2" style="max-width: 360px;">
                    Platform katalog dan pelacak backlog game pribadi untuk mencatat progres bermain, berbagi review, dan terhubung dengan sesama pemain.
                </p>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="fw-bold small text-uppercase mb-2" style="color: var(--gl-text); letter-spacing: 0.05em;">Navigasi</h6>
                <ul class="list-unstyled small mb-0 d-grid gap-1">
                    <li><a href="<?= base_url('/') ?>">Dashboard</a></li>
                    <li><a href="<?= base_url('game') ?>">Katalog Game</a></li>
                    <li><a href="<?= base_url('galeri') ?>">Galeri Screenshot</a></li>
                    <li><a href="<?= base_url('artikel') ?>">Artikel &amp; Review</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="fw-bold small text-uppercase mb-2" style="color: var(--gl-text); letter-spacing: 0.05em;">Akun &amp; Informasi</h6>
                <ul class="list-unstyled small mb-0 d-grid gap-1">
                    <?php if ($isLoggedIn): ?>
                        <li><a href="<?= base_url($isAdmin ? 'admin/dashboard' : 'user/dashboard') ?>"><?= $isAdmin ? 'Panel Admin' : 'Dashboard Saya' ?></a></li>
                        <li><a href="<?= base_url('user/backlog') ?>">Backlog Saya</a></li>
                    <?php else: ?>
                        <li><a href="<?= base_url('login') ?>">Masuk Akun</a></li>
                        <li><a href="<?= base_url('register') ?>">Daftar Gratis</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('kontak') ?>">Contact Us</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4" style="border-color: var(--gl-border);">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <div>&copy; <?= date('Y') ?> GameLog. Catat, mainkan, tuntaskan</div>
            <div>Dibangun dengan <span class="fw-semibold" style="color: var(--gl-text);">CodeIgniter 4</span> &amp; <span class="fw-semibold" style="color: var(--gl-text);">Bootstrap 5</span></div>
        </div>
    </div>
</footer>

<!-- Reusable Confirm Delete Modal -->
<div class="modal fade" id="glConfirmModal" tabindex="-1" aria-labelledby="glConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-soft-danger"
                     style="width: 52px; height: 52px; font-size: 1.4rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h2 class="h6 fw-bold mb-2" id="glConfirmTitle">Konfirmasi Hapus</h2>
                <p class="small text-body-secondary mb-4" id="glConfirmMessage">Apakah kamu yakin ingin menghapus data ini?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger btn-sm px-3" id="glConfirmSubmit">
                        <i class="bi bi-trash3 me-1"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reusable Gallery Lightbox Modal -->
<div class="modal fade" id="glLightboxModal" tabindex="-1" aria-label="Pratinjau gambar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="position-relative bg-dark text-center">
                <button type="button" class="btn btn-sm btn-light rounded-circle position-absolute top-0 end-0 m-3 shadow"
                        data-bs-dismiss="modal" aria-label="Tutup pratinjau" style="width: 34px; height: 34px; z-index: 2;">
                    <i class="bi bi-x-lg"></i>
                </button>
                <img id="glLightboxImg" src="" alt="" class="img-fluid" style="max-height: 72vh; object-fit: contain;">
            </div>
            <div class="modal-body py-3 px-4">
                <div id="glLightboxCaption" class="fw-semibold"></div>
                <div id="glLightboxMeta" class="small text-body-secondary"></div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle & App Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
