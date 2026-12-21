<?= $this->extend('Layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Reset Password</h1>
                <form action="<?= base_url('reset-password/' . esc($token)) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label for="konfirmasi" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi" id="konfirmasi" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Password Baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
