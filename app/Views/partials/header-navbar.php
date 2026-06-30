<header class="navbar navbar-expand-md d-print-none bg-dark">
    <div class="container-xl">
        <!-- Logo on the left -->
        <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
            <a href="<?= base_url() ?>" class="text-decoration-none d-flex flex-column align-items-start">
                <img src="<?= base_url('../assets/img/company/logo.png') ?>" width="110" height="32" alt="O-Present" class="navbar-brand-image">
                <span class="navbar-brand-text ms-2">CorpIT-Atten</span>
            </a>
        </h1>

        <!-- Mobile menu toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar in the middle, with flex-grow-1 to take available space -->
        <div class="collapse navbar-collapse flex-grow-1" id="navbar-menu">
            <div class="navbar text-black bg-dark">
                <ul class="navbar-nav mx-auto">
                    <?php if (!in_groups('head')) : ?>
                        <li class="nav-item <?= $title === 'Home' ? 'active' : '' ?>">
                            <a class="nav-link <?= $title === 'Home' ? 'active' : '' ?>" href="<?= base_url() ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="#808080" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 4h6v8h-6z" />
                                        <path d="M14 4h6v8h-6z" />
                                        <path d="M4 16h6v4h-6z" />
                                        <path d="M14 16h6v4h-6z" />
                                    </svg>
                                </span>
                                <span class="nav-link-title text-white">
                                    Home
                                </span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (in_groups('admin') || in_groups('head')) : ?>
                        <li class="nav-item dropdown <?= ($title === 'Dashboard' || $title === 'Data Karyawan' || $title === 'Data Jabatan' || $title === 'Data Lokasi Absensi' || $title === 'Laporan Absensi Harian' || $title === 'Laporan Absensi Bulanan') ? 'active' : '' ?>">
                            <a class="nav-link dropdown-toggle" href="<?= base_url('/admin') ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-settings" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 4a8 8 0 0 1 8 8a8 8 0 1 1 -8 -8" />
                                        <path d="M12 7v5m0 4v1" />
                                    </svg>
                                </span>
                                <span class="nav-link-title text-white">
                                    Panel Pengelolaan
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item <?= $title === 'Dashboard' ? 'active' : '' ?>" href="<?= base_url('/admin') ?>">
                                            Beranda
                                        </a>

                                        <div class="dropend">
                                            <a class="dropdown-item dropdown-toggle <?= $title === 'Data Jabatan' || $title === 'Data Lokasi Absensi' || $title === 'Data Karyawan' ? 'active' : '' ?>" href="<?= base_url('/data-pegawai') ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                                Data Utama
                                            </a>
                                            <div class="dropdown-menu">
                                                <a href="<?= base_url('/data-pegawai') ?>" class="dropdown-item">
                                                    Informasi Karyawan
                                                </a>
                                                <a href="<?= base_url('/jabatan') ?>" class="dropdown-item">
                                                    Informasi Jabatan
                                                </a>
                                                <a href="<?= base_url('/lokasi-presensi') ?>" class="dropdown-item">
                                                    Informasi Lokasi Absensi
                                                </a>
                                            </div>
                                        </div>

                                        <div class="dropend">
                                            <a class="dropdown-item dropdown-toggle <?= $title === 'Laporan Absensi Harian' || $title === 'Laporan Absensi Bulanan' ? 'active' : '' ?>" href="<?= base_url('/laporan-presensi-harian') ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                                Laporan Absensi
                                            </a>
                                            <div class="dropdown-menu">
                                                <a href="<?= base_url('/laporan-presensi-harian') ?>" class="dropdown-item">
                                                    Laporan Absensi Harian
                                                </a>
                                                <a href="<?= base_url('/laporan-presensi-bulanan') ?>" class="dropdown-item">
                                                    Laporan Absensi Bulanan
                                                </a>
                                            </div>
                                        </div>
                                        <a class="dropdown-item <?= $title === 'Kelola Ketidakhadiran' ? 'active' : '' ?>" href="<?= base_url('/kelola-ketidakhadiran') ?>">
                                            Kelola Ketidakhadiran
                                        </a>
                                        <div class="dropend">
                                            <a class="dropdown-item dropdown-toggle <?= $title === 'Approval Lembur' || $title === 'Daftar Persetujuan Lembur' ? 'active' : '' ?>" href="<?= base_url('/lembur') ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                                Lembur
                                            </a>
                                            <div class="dropdown-menu">
                                                <a href="<?= base_url('/lembur/approval') ?>" class="dropdown-item">
                                                    Approval Lembur
                                                </a>
                                                <a href="<?= base_url('/lembur/laporan-harian') ?>" class="dropdown-item">
                                                    Laporan Persetujuan Lembur Harian
                                                </a>
                                                <a href="<?= base_url('/lembur/laporan-bulanan') ?>" class="dropdown-item">
                                                    Laporan Persetujuan Lembur Bulanan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </li>
                    <?php endif; ?>
                    <?php if (!in_groups('head')) : ?>
                        <li class="nav-item <?= $title === 'Rekapitulasi Kehadiran' ? 'active' : '' ?>">
                            <a class="nav-link" href="<?= base_url('rekap-presensi') ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clipboard-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                        <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M9 12l.01 0" />
                                        <path d="M13 12l2 0" />
                                        <path d="M9 16l.01 0" />
                                        <path d="M13 16l2 0" />
                                        <path d="M9 10l2 2l4 -4" />
                                    </svg>
                                </span>
                                <span class="nav-link-title text-white">
                                    Rekapitulasi Kehadiran
                                </span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item <?= $title === 'Ketidakhadiran' ? 'active' : '' ?>">
                        <?php if (!in_groups('head')) : ?>
                            <a class="nav-link" href="<?= base_url('/ketidakhadiran') ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-minus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                        <path d="M18 10h6" />
                                    </svg>
                                </span>
                                <span class="nav-link-title text-white">
                                    Ketidakhadiran
                                </span>
                            </a>
                        <?php endif; ?>
                    </li>

                    <?php if (in_groups('admin') || in_groups('pegawai')) : ?>
                        <li class="nav-item <?= ($title === 'Lembur') ? 'active' : '' ?>">
                            <a class="nav-link" href="<?= base_url('/lembur') ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <!-- Icon lembur -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 7v5l3 3" />
                                        <path d="M12 3a9 9 0 1 0 9 9a9 9 0 0 0 -9 -9z" />
                                    </svg>
                                </span>
                                <span class="nav-link-title text-white">Lembur</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- User profile section - On the right -->
        <div class="navbar-nav flex-row order-md-last">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex align-items-center px-2" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <div class="me-2 d-none d-lg-block text-end">
                        <div class="fw-bold text-white"><?= $user_profile->nama ?></div>
                        <div class="text-muted small"><?= $user_profile->jabatan ?></div>
                    </div>
                    <span class="avatar avatar-sm rounded-circle" style="background-image: url(<?= base_url('./assets/img/user_profile/' . $user_profile->foto) ?>)"></span>
                    <span class="ms-2 d-none d-lg-inline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M6 9l6 6l6 -6" />
                        </svg>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-card shadow pt-0">
                    <div class="card">
                        <div class="card-header bg-light d-flex align-items-center p-3">
                            <span class="avatar avatar-md me-3" style="background-image: url(<?= base_url('./assets/img/user_profile/' . $user_profile->foto) ?>)"></span>
                            <div>
                                <div class="fw-bold text-black"><?= $user_profile->nama ?></div>
                                <div class="text-muted"><?= $user_profile->email ?? user()->email ?></div>
                            </div>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="<?= base_url('/profile') ?>" class="list-group-item list-group-item-action">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </div>
                                    <div class="col">Profil & Pengaturan Akun</div>
                                </div>
                            </a>
                            <div class="card-footer bg-light p-3">
                                <a href="<?= base_url('logout') ?>" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#logout-modal">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                        <path d="M9 12h12l-3 -3" />
                                        <path d="M18 15l3 -3" />
                                    </svg>
                                    Keluar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logout Modal -->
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
</header>

<!-- PERBAIKAN CSS - Tambahkan ini setelah header -->
<style>
    /* PERBAIKAN UTAMA: Hamburger menu icon terlihat di dark background */
    .navbar-toggler {
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25);
    }

    /* Icon hamburger dengan warna putih */
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Keep navbar items display in a row */
    .navbar-nav {
        flex-direction: row !important;
    }

    /* Center the navbar */
    .navbar-nav.mx-auto {
        margin-left: auto !important;
        margin-right: auto !important;
    }

    @media (max-width: 767.98px) {

        /* PERBAIKAN: Dropdown menu terlihat di mobile */
        .navbar-collapse {
            position: relative;
            background: #212529;
            border-radius: 8px;
            margin-top: 10px;
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* On mobile, stack nav items vertically when collapsed */
        .navbar-collapse .navbar-nav {
            flex-direction: column !important;
            padding: 0;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        /* PERBAIKAN: Dropdown menu styling untuk mobile */
        .navbar-nav .dropdown-menu {
            position: static !important;
            float: none;
            border: none;
            box-shadow: none;
            background-color: rgba(255, 255, 255, 0.1);
            margin-top: 0.5rem;
            border-radius: 6px;
        }

        /* PERBAIKAN: Text dropdown terlihat dengan warna putih */
        .dropdown-item {
            color: #fff !important;
            padding: 0.5rem 1rem;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }

        /* PERBAIKAN: Nested dropdown (dropend) di mobile */
        .dropend .dropdown-menu {
            position: static !important;
            margin-left: 1rem;
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* On mobile, ensure proper ordering of elements */
        .navbar-brand {
            margin-right: auto;
        }
    }

    /* Add space between nav items */
    .navbar-nav .nav-item {
        padding: 0 0.5rem;
    }

    /* Make dropdown menus appear properly */
    .navbar-nav .dropdown-menu {
        position: absolute;
    }

    /* Ensure dropdown menus align to the right */
    .navbar-nav .dropdown-menu-end {
        right: 0;
        left: auto;
    }

    .navbar-brand-text {
        font-size: 1.2rem;
        font-weight: bold;
        color: white;
    }
</style>