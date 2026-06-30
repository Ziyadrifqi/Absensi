<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Jabatan</h3>
                    </div>
                    <form action="<?= base_url('/jabatan/update') ?>" method="post">
                        <?= csrf_field() ?>

                        <input type="hidden" name="id" value="<?= $jabatan['id'] ?>">
                        <input type="hidden" name="slug" value="<?= $jabatan['slug'] ?>">

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">Nama Jabatan</label>
                                <input type="text" name="jabatan" class="form-control <?= validation_show_error('jabatan') ? 'is-invalid' : '' ?>"
                                    placeholder="e.g. Staff Finance" autocomplete="off"
                                    value="<?= old('jabatan', $jabatan['jabatan']) ?>">
                                <?php if (validation_show_error('jabatan')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('jabatan') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-footer d-flex align-items-center">
                            <a href="<?= base_url('jabatan') ?>" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 12l14 0"></path>
                                    <path d="M5 12l6 6"></path>
                                    <path d="M5 12l6 -6"></path>
                                </svg>
                                Kembali
                            </a>
                            <button class="btn btn-primary ms-auto" type="submit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"></path>
                                    <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                    <path d="M14 4l0 4l-6 0l0 -4"></path>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>