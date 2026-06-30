<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profil Karyawan</h3>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Profile Card -->
                    <div class="col-lg-4 col-md-12">
                        <div class="card">
                            <div class="card-body p-4 text-center">
                                <span class="avatar avatar-xl mb-3 rounded" style="background-image: url(<?= base_url('/assets/img/user_profile/' . $data_pegawai->foto) ?>)"></span>
                                <h3 class="m-0 mb-1"><?= $data_pegawai->nama ?></h3>
                                <div class="text-muted"><?= $data_pegawai->jabatan ?></div>
                                <div class="mt-3">
                                    <span class="badge <?php
                                                        if ($data_pegawai->role === 'admin') {
                                                            echo 'bg-green-lt';
                                                        } else if ($data_pegawai->role === 'head') {
                                                            echo 'bg-purple-lt';
                                                        } else {
                                                            echo 'bg-blue-lt';
                                                        } ?>">
                                        <?= $data_pegawai->role; ?>
                                    </span>
                                </div>

                                <!-- Status indicator -->
                                <div class="mt-4 pt-2 border-top">
                                    <h4 class="mb-3">Status Akun</h4>
                                    <?php if ($data_pegawai->active == 0) : ?>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-x text-danger me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                <path d="M10 10l4 4m0 -4l-4 4" />
                                            </svg>
                                            <span class="text-danger">Belum Aktivasi</span>
                                        </div>
                                        <a href="<?= base_url('resend-activate-account?login=' . $data_pegawai->email) ?>" class="btn btn-sm btn-outline-danger mt-2">
                                            Kirim Email Aktivasi
                                        </a>
                                    <?php else : ?>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check text-success me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                <path d="M9 12l2 2l4 -4" />
                                            </svg>
                                            <span class="text-success">Sudah Aktivasi</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Information Card -->
                    <div class="col-lg-8 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Informasi Karyawan</h4>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <!-- Personal Information -->
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h5 class="card-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                    </svg>
                                                    Data Pribadi
                                                </h5>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">NIK</label>
                                                    <div class="fw-bold"><?= $data_pegawai->nip; ?></div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Jenis Kelamin</label>
                                                    <div class="fw-bold"><?= $data_pegawai->jenis_kelamin; ?></div>
                                                </div>
                                                <div>
                                                    <label class="form-label text-muted">Alamat</label>
                                                    <div class="fw-bold"><?= $data_pegawai->alamat; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contact Information -->
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h5 class="card-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                                        <path d="M3 7l9 6l9 -6" />
                                                    </svg>
                                                    Kontak
                                                </h5>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Username</label>
                                                    <div class="fw-bold"><?= $data_pegawai->username; ?></div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Email</label>
                                                    <div class="fw-bold"><?= $data_pegawai->email; ?></div>
                                                </div>
                                                <div>
                                                    <label class="form-label text-muted">Nomor Handphone</label>
                                                    <div class="fw-bold"><?= $data_pegawai->no_handphone; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Work Information -->
                                    <div class="col-12">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h5 class="card-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M3 21l18 0" />
                                                        <path d="M9 8l1 0" />
                                                        <path d="M9 12l1 0" />
                                                        <path d="M9 16l1 0" />
                                                        <path d="M14 8l1 0" />
                                                        <path d="M14 12l1 0" />
                                                        <path d="M14 16l1 0" />
                                                        <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" />
                                                    </svg>
                                                    Data Pekerjaan
                                                </h5>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="mb-0">
                                                    <label class="form-label text-muted">Lokasi Absensi</label>
                                                    <div class="fw-bold"><?= $data_pegawai->lokasi_presensi; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex">
                                    <a href="<?= base_url('data-pegawai/edit/' . $data_pegawai->username) ?>" class="btn btn-warning">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-edit me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" />
                                            <path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42 -3.39z" />
                                        </svg>
                                        Edit Profil Karyawan
                                    </a>
                                    <a href="<?= base_url('data-pegawai') ?>" class="btn btn-secondary ms-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 12l14 0" />
                                            <path d="M5 12l6 6" />
                                            <path d="M5 12l6 -6" />
                                        </svg>
                                        Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>