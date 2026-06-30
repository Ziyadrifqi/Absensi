<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profil Pengguna</h3>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Profile Card -->
                    <div class="col-lg-4 col-md-12">
                        <div class="card">
                            <div class="card-body p-4 text-center">
                                <span class="avatar avatar-xl mb-3 rounded" style="background-image: url(<?= base_url('/assets/img/user_profile/' . $user_profile->foto) ?>)"></span>
                                <h3 class="m-0 mb-1"><?= $user_profile->nama ?></h3>
                                <div class="text-muted"><?= $user_profile->jabatan ?></div>
                                <div class="mt-3">
                                    <span class="badge <?php
                                                        if ($user_profile->role === 'admin') {
                                                            echo 'bg-green-lt';
                                                        } else if ($user_profile->role === 'head') {
                                                            echo 'bg-purple-lt';
                                                        } else {
                                                            echo 'bg-blue-lt';
                                                        } ?>">
                                        <?= $user_profile->role; ?>
                                    </span>
                                </div>

                                <!-- Status indicator -->
                                <div class="mt-4 pt-2 border-top">
                                    <h4 class="mb-3">Status Akun</h4>
                                    <?php if ($user_profile->active == 0) : ?>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-x text-danger me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                <path d="M10 10l4 4m0 -4l-4 4" />
                                            </svg>
                                            <span class="text-danger">Belum Aktivasi</span>
                                        </div>
                                        <a href="<?= base_url('resend-activate-account?login=' . $user_profile->email) ?>" class="btn btn-sm btn-outline-danger mt-2">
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

                                <!-- Action buttons -->
                                <div class="mt-4 pt-2 border-top d-flex flex-column gap-2">
                                    <a href="<?= base_url('/profile/edit') ?>" class="btn btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-edit me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" />
                                            <path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42 -3.39z" />
                                        </svg>
                                        Edit Profil
                                    </a>
                                    <a href="<?= base_url('/logout') ?>" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#logout-modal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                            <path d="M9 12h12l-3 -3" />
                                            <path d="M18 15l3 -3" />
                                        </svg>
                                        Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Information Card -->
                    <div class="col-lg-8 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Informasi Pengguna</h4>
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
                                                    <label class="form-label text-muted">NIP</label>
                                                    <div class="fw-bold"><?= $user_profile->nip; ?></div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Jenis Kelamin</label>
                                                    <div class="fw-bold"><?= $user_profile->jenis_kelamin; ?></div>
                                                </div>
                                                <div>
                                                    <label class="form-label text-muted">Alamat</label>
                                                    <div class="fw-bold"><?= $user_profile->alamat; ?></div>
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
                                                    <div class="fw-bold"><?= $user_profile->username; ?></div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Email</label>
                                                    <div class="fw-bold"><?= $user_profile->email; ?></div>
                                                </div>
                                                <div>
                                                    <label class="form-label text-muted">Nomor Handphone</label>
                                                    <div class="fw-bold"><?= $user_profile->no_handphone; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Work Information & Security Controls side by side -->
                                    <div class="col-md-6">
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
                                                    <label class="form-label text-muted">Lokasi Presensi</label>
                                                    <div class="fw-bold"><?= $user_profile->lokasi_presensi; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Security Controls -->
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h5 class="card-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-shield-lock me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                                        <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                        <path d="M12 12l0 2.5" />
                                                    </svg>
                                                    Keamanan
                                                </h5>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="d-flex flex-wrap gap-2">
                                                    <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#password-modal">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-password-user me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 17v4" />
                                                            <path d="M10 20l4 -2" />
                                                            <path d="M10 18l4 2" />
                                                            <path d="M5 17v4" />
                                                            <path d="M3 20l4 -2" />
                                                            <path d="M3 18l4 2" />
                                                            <path d="M19 17v4" />
                                                            <path d="M17 20l4 -2" />
                                                            <path d="M17 18l4 2" />
                                                            <path d="M9 6a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                            <path d="M7 14a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2" />
                                                        </svg>
                                                        Reset Password
                                                    </a>
                                                    <a href="#" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#email-modal">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail-cog me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 19h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v5" />
                                                            <path d="M3 7l9 6l9 -6" />
                                                            <path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                            <path d="M19.001 15.5v1.5" />
                                                            <path d="M19.001 21v1.5" />
                                                            <path d="M22.032 17.25l-1.299 .75" />
                                                            <path d="M17.27 20l-1.3 .75" />
                                                            <path d="M15.97 17.25l1.3 .75" />
                                                            <path d="M20.733 20l1.3 .75" />
                                                        </svg>
                                                        Ubah Email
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
            </div>
        </div>
    </div>
</div>

<!-- Modal Dialogs -->
<div class="modal modal-blur fade" id="logout-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Pekerjaan selesai! Apakah Anda yakin ingin logout?</div>
                <div>
                    <p class="mb-1">Pastikan kehadiran Anda tercatat. Jika ada yang perlu disesuaikan, beri tahu admin.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger">Ya, logout</a>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="password-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" />
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                </svg>
                <h3>Yakin ingin mereset sandi Anda?</h3>
                <div class="text-muted">Lanjutkan untuk melindungi informasi pribadi Anda dengan sandi yang baru. <br><br>Kami akan mengirimkan token konfirmasi ke alamat email Anda untuk menyelesaikan proses reset password.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <a href="<?= base_url('profile') ?>" class="btn w-100" data-bs-dismiss="modal">
                                Cancel
                            </a>
                        </div>
                        <div class="col">
                            <form action="<?= base_url('/send-password-token') ?>" method="post" class="d-inline w-100">
                                <?= csrf_field() ?>
                                <input type="hidden" name="email" value="<?= $user_profile->email ?>">
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    Reset Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="email-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" />
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                </svg>
                <h3>Yakin ingin mengganti email Anda?</h3>
                <div class="text-muted">Lanjutkan untuk memperbarui email Anda dengan yang terbaru. <br><br>Kami akan mengirimkan token konfirmasi ke alamat email Anda untuk menyelesaikan proses perubahan alamat email.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <a href="<?= base_url('profile') ?>" class="btn w-100" data-bs-dismiss="modal">
                                Cancel
                            </a>
                        </div>
                        <div class="col">
                            <form action="<?= base_url('/send-email-token') ?>" method="post" class="d-inline w-100">
                                <?= csrf_field() ?>
                                <input type="hidden" name="email" value="<?= $user_profile->email ?>">
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    Ubah Email
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>