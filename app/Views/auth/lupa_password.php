<?= $this->extend('Layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Lupa Password</h1>
                <p class="text-muted small mb-4">Masukkan email akun Anda untuk menerima tautan reset password.</p>

                <form action="<?= base_url('lupa-password/kirim') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Tautan Reset</button>
                </form>

                <div class="text-center mt-3">
                    <a href="<?= base_url('login') ?>" class="small text-decoration-none">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
