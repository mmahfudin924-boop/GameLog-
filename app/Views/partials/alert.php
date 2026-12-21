<?php if (session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show gl-alert d-flex align-items-center gap-2 mb-4" role="alert" data-auto-dismiss="true">
        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1"><?= esc(session('success')) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show gl-alert d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1"><?= esc(session('error')) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (session('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show gl-alert mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
                <ul class="mb-0 ps-3 small">
                    <?php foreach ((array) session('errors') as $e): ?>
                        <li><?= esc($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>
