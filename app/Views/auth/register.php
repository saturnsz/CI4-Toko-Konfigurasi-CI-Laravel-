<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white text-center">
                <h5 class="mb-0">Register Akun Baru</h5>
            </div>
            <div class="card-body">
                <?php if (validation_errors()) : ?>
                    <div class="alert alert-danger">
                        <?= validation_list_errors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?= old('name') ?>" placeholder="Nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= old('email') ?>" placeholder="contoh@email.com">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" 
                               placeholder="Minimal 6 karakter">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirm" class="form-control" 
                               placeholder="Ulangi password">
                    </div>

                    <button type="submit" class="btn btn-success btn-block">Daftar</button>
                </form>

                <hr>
                <p class="text-center mb-0">
                    Sudah punya akun? <a href="<?= base_url('login') ?>">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>