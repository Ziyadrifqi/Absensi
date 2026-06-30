<?php $this->extend('templates/index') ?>

<?php $this->section('pageBody') ?>

<div class="page-body">
    <div class="container-xl attendance-container">
        <div class="row g-4 justify-content-center">
            <?php
            // Tambahkan pengecekan waktu untuk batas absensi masuk
            $current_time = date('H:i:s');
            $jam_pulang_time = strtotime($jam_pulang);
            $jam_pulang_plus_20 = date('H:i:s', strtotime($jam_pulang . ' +20 minutes'));
            $is_checkin_closed = (strtotime($current_time) > strtotime($jam_pulang_plus_20));
            ?>

            <div class="col-md-6">
                <div class="attendance-card card">
                    <div class="card-header-masuk">
                        <h3 class="mb-0">Absensi Masuk</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        // Check if today is weekend (Saturday = 6, Sunday = 0)
                        $today = date('w');
                        $is_weekend = ($today == 0 || $today == 6);

                        if ($is_weekend) : ?>
                            <div class="status-icon text-warning-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-off" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M19.823 19.824a2 2 0 0 1 -1.823 1.176h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 1.175 -1.823" />
                                    <path d="M16 3v4" />
                                    <path d="M8 3v1" />
                                    <path d="M4 11h7" />
                                    <path d="M11 15h4" />
                                    <path d="M3 3l18 18" />
                                </svg>
                            </div>
                            <h4 class="status-message">
                                Hari ini adalah hari libur. <span class="d-block">Absensi tidak tersedia pada hari Sabtu dan Minggu</span>
                            </h4>
                        <?php elseif ($status_ketidakhadiran === 1) : ?>
                            <div class="status-icon text-warning-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M12 9v4" />
                                    <path d="M12 16v.01" />
                                </svg>
                            </div>
                            <h4 class="status-message">
                                Pengajuan ketidakhadiran diterima. <span class="d-block">Anda tidak perlu melakukan Absensi Masuk</span>
                            </h4>
                        <?php elseif ($is_checkin_closed && $jumlah_presensi_masuk === 0) : ?>
                            <!-- KONDISI BARU: Absensi masuk ditutup setelah 20 menit dari jam pulang -->
                            <div class="status-icon text-danger-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M20.926 13.15a9 9 0 1 0 -7.835 7.784" />
                                    <path d="M12 7v5l2 2" />
                                    <path d="M22 22l-5 -5" />
                                    <path d="M17 22l5 -5" />
                                </svg>
                            </div>
                            <h4 class="status-message text-danger-custom">
                                Waktu absensi masuk telah berakhir
                                <small class="d-block mt-2">Absensi masuk ditutup 30 menit setelah jam pulang (<?= date('H:i', strtotime($jam_pulang_plus_20)) ?>)</small>
                                <small class="d-block">Jam pulang: <?= date('H:i', strtotime($jam_pulang)) ?></small>
                            </h4>
                        <?php elseif (!$jam_masuk_allowed && $jumlah_presensi_masuk === 0) : ?>
                            <div class="status-icon text-danger-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock-off" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 7v5l2 2" />
                                    <path d="M19.83 19.83a9 9 0 1 1 -12.66 -12.66" />
                                    <path d="M3 3l18 18" />
                                </svg>
                            </div>
                            <h4 class="status-message text-danger-custom">
                                Belum waktunya melakukan <span class="d-block">Absensi Masuk</span>
                                <small class="d-block mt-2">Absensi dapat dilakukan mulai pukul <?= date('H:i', strtotime($jam_masuk_minus_15)) ?></small>
                                <small class="d-block">(15 menit sebelum jam masuk: <?= date('H:i', strtotime($jam_masuk)) ?>)</small>
                            </h4>
                        <?php elseif ($jumlah_presensi_masuk === 0) : ?>
                            <div class="time-display">
                                <div class="date-display">
                                    <div id="tanggal_masuk"></div>
                                    <div class="ms-1"></div>
                                    <div id="bulan_masuk"></div>
                                    <div class="ms-1"></div>
                                    <div id="tahun_masuk"></div>
                                </div>
                                <div class="clock-display">
                                    <div id="jam_masuk"></div>
                                    <div>:</div>
                                    <div id="menit_masuk"></div>
                                    <div>:</div>
                                    <div id="detik_masuk"></div>
                                </div>
                            </div>

                            <!-- Status Information -->
                            <div class="attendance-info mb-3">
                                <div class="info-card" id="attendance-status-card">
                                    <div class="info-content">
                                        <div class="info-title">Jam Masuk: <?= date('H:i', strtotime($jam_masuk)) ?></div>
                                        <div class="info-status" id="current-status">
                                            <?php if ($attendance_status === 'early_allowed') : ?>
                                                <span class="badge badge-info">Absensi Awal Diizinkan</span>
                                            <?php elseif ($attendance_status === 'on_time') : ?>
                                                <span class="badge badge-success">Tepat Waktu</span>
                                            <?php elseif ($attendance_status === 'late') : ?>
                                                <span class="badge badge-danger">Terlambat (> 45 menit)</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form action="<?= base_url('/presensi-masuk') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="latitude_kantor" value="<?= $user_lokasi_presensi->latitude ?>">
                                <input type="hidden" name="longitude_kantor" value="<?= $user_lokasi_presensi->longitude ?>">
                                <input type="hidden" name="radius" value="<?= $user_lokasi_presensi->radius ?>">
                                <input type="hidden" name="zona_waktu" value="<?= $user_lokasi_presensi->zona_waktu ?>">
                                <input type="hidden" name="latitude_pegawai" id="latitude_pegawai">
                                <input type="hidden" name="longitude_pegawai" id="longitude_pegawai">
                                <input type="hidden" name="tanggal_masuk" value="<?= date('Y-m-d') ?>">
                                <input type="hidden" name="jam_masuk" value="<?= date('H:i:s') ?>">
                                <input type="hidden" name="attendance_status" id="attendance_status_input" value="<?= $attendance_status ?>">
                                <button type="submit" class="btn btn-primary attendance-btn btn-checkin" id="btn-masuk">
                                    <?php if ($is_late) : ?>
                                        Masuk (Terlambat)
                                    <?php else : ?>
                                        Masuk
                                    <?php endif; ?>
                                </button>
                            </form>
                        <?php else : ?>
                            <div class="status-icon text-success-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M9 12l2 2l4 -4" />
                                </svg>
                            </div>
                            <h4 class="status-message text-success-custom">
                                Anda telah melakukan <span class="d-block">Absensi Masuk</span>
                            </h4>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="attendance-card card">
                    <div class="card-header-keluar">
                        <h3 class="mb-0">Absensi Keluar</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        // Calculate cutoff time for checkout button visibility
                        $jam_pulang_plus_30 = date('H:i:s', strtotime($jam_pulang . ' +30 minutes'));
                        $is_checkout_window = (strtotime($current_time) >= $jam_pulang_time && strtotime($current_time) <= strtotime($jam_pulang_plus_30));
                        ?>

                        <?php if ($is_weekend) : ?>
                            <div class="status-icon text-warning-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-off" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M19.823 19.824a2 2 0 0 1 -1.823 1.176h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 1.175 -1.823" />
                                    <path d="M16 3v4" />
                                    <path d="M8 3v1" />
                                    <path d="M4 11h7" />
                                    <path d="M11 15h4" />
                                    <path d="M3 3l18 18" />
                                </svg>
                            </div>
                            <h4 class="status-message">
                                Hari ini adalah hari libur. <span class="d-block">Absensi tidak tersedia pada hari Sabtu dan Minggu</span>
                            </h4>
                        <?php elseif ($status_ketidakhadiran != 0) : ?>
                            <div class="status-icon text-warning-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M12 9v4" />
                                    <path d="M12 16v.01" />
                                </svg>
                            </div>
                            <h4 class="status-message">
                                Pengajuan ketidakhadiran diterima. <span class="d-block">Anda tidak perlu melakukan Absensi Keluar</span>
                            </h4>
                        <?php elseif ($jumlah_presensi_masuk === 0) : ?>
                            <div class="status-icon text-danger-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="iconਰ

                                <path stroke=" none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M10 10l4 4m0 -4l-4 4" />
                                </svg>
                            </div>
                            <h4 class="status-message">
                                Silahkan Melakukan <span class="text-danger">Absensi Masuk</span><span class="d-block">terlebih dahulu</span>
                            </h4>
                        <?php elseif ($data_presensi_masuk->tanggal_masuk !== '0000-00-00' && $data_presensi_masuk->tanggal_keluar !== '0000-00-00') : ?>
                            <div class="status-icon text-success-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M9 12l2 2l4 -4" />
                                </svg>
                            </div>
                            <h4 class="status-message text-success-custom">
                                Anda telah melakukan <span class="d-block">Absensi Keluar</span>
                                <?php if ($data_presensi_masuk->jam_keluar == $user_lokasi_presensi->jam_pulang && empty($data_presensi_masuk->foto_keluar)) : ?>
                                    <small class="d-block mt-2">Dicatat otomatis oleh sistem pada pukul <?= $data_presensi_masuk->jam_keluar ?></small>
                                <?php endif; ?>
                            </h4>
                        <?php elseif (!$is_checkout_window) : ?>
                            <div class="status-icon text-danger-custom">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock-off" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 7v5l2 2" />
                                    <path d="M19.83 19.83a9 9 0 1 1 -12.66 -12.66" />
                                    <path d="M3 3l18 18" />
                                </svg>
                            </div>
                            <h4 class="status-message text-danger-custom">
                                <?php if (strtotime($current_time) < $jam_pulang_time) : ?>
                                    Belum waktunya melakukan <span class="d-block">Absensi Keluar</span>
                                    <small class="d-block mt-2">Absensi dapat dilakukan mulai pukul <?= $jam_pulang ?> hingga <?= $jam_pulang_plus_30 ?></small>
                                <?php else : ?>
                                    Waktu untuk absensi keluar manual telah berakhir <span class="d-block">Sistem akan otomatis mencatat absensi keluar pada pukul <?= $jam_pulang ?></span>
                                <?php endif; ?>
                            </h4>
                        <?php else : ?>
                            <div class="time-display">
                                <div class="date-display">
                                    <div id="tanggal_keluar"></div>
                                    <div class="ms-1"></div>
                                    <div id="bulan_keluar"></div>
                                    <div class="ms-1"></div>
                                    <div id="tahun_keluar"></div>
                                </div>
                                <div class="clock-display">
                                    <div id="jam_keluar"></div>
                                    <div>:</div>
                                    <div id="menit_keluar"></div>
                                    <div>:</div>
                                    <div id="detik_keluar"></div>
                                </div>
                            </div>
                            <form action="<?= base_url('/presensi-keluar') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="latitude_kantor" value="<?= $user_lokasi_presensi->latitude ?>">
                                <input type="hidden" name="longitude_kantor" value="<?= $user_lokasi_presensi->longitude ?>">
                                <input type="hidden" name="radius" value="<?= $user_lokasi_presensi->radius ?>">
                                <input type="hidden" name="zona_waktu" value="<?= $user_lokasi_presensi->zona_waktu ?>">
                                <input type="hidden" name="latitude_pegawai" id="latitude_pegawai">
                                <input type="hidden" name="longitude_pegawai" id="longitude_pegawai">
                                <input type="hidden" name="tanggal_keluar" value="<?= date('Y-m-d') ?>">
                                <input type="hidden" name="jam_keluar" value="<?= date('H:i:s') ?>">
                                <input type="hidden" name="id_presensi" value="<?= $data_presensi_masuk->id ?>">
                                <button class="btn btn-primary attendance-btn btn-checkout" type="submit">
                                    Keluar
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let waktuInterval = null;
    let checkTimeInterval = null;

    function updateWaktu() {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/waktu', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const waktu = JSON.parse(xhr.responseText);

                // Update waktu masuk
                const tanggal_masuk = document.getElementById('tanggal_masuk');
                const bulan_masuk = document.getElementById('bulan_masuk');
                const tahun_masuk = document.getElementById('tahun_masuk');
                const jam_masuk = document.getElementById('jam_masuk');
                const menit_masuk = document.getElementById('menit_masuk');
                const detik_masuk = document.getElementById('detik_masuk');

                if (tanggal_masuk && bulan_masuk && tahun_masuk && jam_masuk && menit_masuk && detik_masuk) {
                    tanggal_masuk.innerHTML = waktu.tanggal;
                    bulan_masuk.innerHTML = waktu.bulan;
                    tahun_masuk.innerHTML = waktu.tahun;
                    jam_masuk.innerHTML = waktu.jam;
                    menit_masuk.innerHTML = waktu.menit;
                    detik_masuk.innerHTML = waktu.detik;
                }

                // Update waktu keluar
                const tanggal_keluar = document.getElementById('tanggal_keluar');
                const bulan_keluar = document.getElementById('bulan_keluar');
                const tahun_keluar = document.getElementById('tahun_keluar');
                const jam_keluar = document.getElementById('jam_keluar');
                const menit_keluar = document.getElementById('menit_keluar');
                const detik_keluar = document.getElementById('detik_keluar');

                if (tanggal_keluar && bulan_keluar && tahun_keluar && jam_keluar && menit_keluar && detik_keluar) {
                    tanggal_keluar.innerHTML = waktu.tanggal;
                    bulan_keluar.innerHTML = waktu.bulan;
                    tahun_keluar.innerHTML = waktu.tahun;
                    jam_keluar.innerHTML = waktu.jam;
                    menit_keluar.innerHTML = waktu.menit;
                    detik_keluar.innerHTML = waktu.detik;
                }

                // Update attendance status
                updateAttendanceStatus(waktu);
            }
        };
        xhr.onerror = function() {
            console.error('Error fetching time data');
        };
        xhr.send();
    }

    function updateAttendanceStatus(waktu) {
        const statusCard = document.getElementById('attendance-status-card');
        const currentStatus = document.getElementById('current-status');
        const btnMasuk = document.getElementById('btn-masuk');
        const attendanceStatusInput = document.getElementById('attendance_status_input');

        if (statusCard && currentStatus && waktu.attendance_status) {
            let statusHtml = '';
            let btnText = 'Masuk';

            switch (waktu.attendance_status) {
                case 'early_allowed':
                    statusHtml = '<span class="badge badge-info">Absensi Awal Diizinkan</span>';
                    btnText = 'Masuk (Awal)';
                    break;
                case 'on_time':
                    statusHtml = '<span class="badge badge-success">Tepat Waktu</span>';
                    btnText = 'Masuk';
                    break;
                case 'late':
                    statusHtml = '<span class="badge badge-danger">Terlambat (> 45 menit)</span>';
                    btnText = 'Masuk (Terlambat)';
                    if (btnMasuk) {
                        btnMasuk.classList.add('btn-late');
                    }
                    break;
            }

            currentStatus.innerHTML = statusHtml;
            if (btnMasuk) {
                btnMasuk.innerHTML = btnText;
            }
            if (attendanceStatusInput) {
                attendanceStatusInput.value = waktu.attendance_status;
            }
        }
    }

    function checkCheckInTime() {
        const jamMasukElement = document.querySelector('[data-jam-masuk]');
        const jamMasukMinus15Element = document.querySelector('[data-jam-masuk-minus-15]');

        if (jamMasukMinus15Element) {
            const jamMasukMinus15 = jamMasukMinus15Element.getAttribute('data-jam-masuk-minus-15');
            const sekarang = new Date();
            const jamSekarang = sekarang.getHours().toString().padStart(2, '0') + ':' +
                sekarang.getMinutes().toString().padStart(2, '0') + ':' +
                sekarang.getSeconds().toString().padStart(2, '0');

            if (jamSekarang >= jamMasukMinus15) {
                // Clear intervals before reloading
                if (waktuInterval) clearInterval(waktuInterval);
                if (checkTimeInterval) clearInterval(checkTimeInterval);

                // Reload page to update attendance status
                location.reload();
            }
        }
    }

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    // Set latitude dan longitude untuk absensi masuk
                    const latitudeMasuk = document.getElementById('latitude_pegawai');
                    const longitudeMasuk = document.getElementById('longitude_pegawai');

                    if (latitudeMasuk && longitudeMasuk) {
                        latitudeMasuk.value = position.coords.latitude;
                        longitudeMasuk.value = position.coords.longitude;
                    }

                    // Set latitude dan longitude untuk absensi keluar (jika ada)
                    const latitudeKeluar = document.querySelectorAll('input[name="latitude_pegawai"]')[1];
                    const longitudeKeluar = document.querySelectorAll('input[name="longitude_pegawai"]')[1];

                    if (latitudeKeluar && longitudeKeluar) {
                        latitudeKeluar.value = position.coords.latitude;
                        longitudeKeluar.value = position.coords.longitude;
                    }
                },
                function(error) {
                    console.error('Error getting location:', error);
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            alert("Akses lokasi ditolak. Silakan aktifkan GPS dan berikan izin akses lokasi.");
                            break;
                        case error.POSITION_UNAVAILABLE:
                            alert("Informasi lokasi tidak tersedia.");
                            break;
                        case error.TIMEOUT:
                            alert("Permintaan lokasi timeout.");
                            break;
                        default:
                            alert("Terjadi error saat mengambil lokasi.");
                            break;
                    }
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 60000
                }
            );
        } else {
            alert("Geolocation tidak didukung oleh browser ini.");
        }
    }

    function validateLocation(form, event) {
        const latitude = form.querySelector('input[name="latitude_pegawai"]').value;
        const longitude = form.querySelector('input[name="longitude_pegawai"]').value;

        if (!latitude || !longitude) {
            event.preventDefault();
            alert('Lokasi belum terdeteksi. Pastikan GPS aktif dan coba lagi.');
            getLocation();
            return false;
        }
        return true;
    }

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Get current location
        getLocation();

        // Start time updates
        updateWaktu();
        waktuInterval = setInterval(updateWaktu, 1000);

        // Check for check-in time every minute
        checkTimeInterval = setInterval(checkCheckInTime, 60000);

        // Add form validation
        const formMasuk = document.querySelector('form[action*="presensi-masuk"]');
        const formKeluar = document.querySelector('form[action*="presensi-keluar"]');

        if (formMasuk) {
            formMasuk.addEventListener('submit', function(event) {
                if (!validateLocation(this, event)) {
                    return false;
                }

                // Show loading state
                const btnMasuk = this.querySelector('button[type="submit"]');
                if (btnMasuk) {
                    btnMasuk.disabled = true;
                    btnMasuk.innerHTML = 'Memproses...';
                }
            });
        }

        if (formKeluar) {
            formKeluar.addEventListener('submit', function(event) {
                if (!validateLocation(this, event)) {
                    return false;
                }

                // Show loading state
                const btnKeluar = this.querySelector('button[type="submit"]');
                if (btnKeluar) {
                    btnKeluar.disabled = true;
                    btnKeluar.innerHTML = 'Memproses...';
                }
            });
        }
    });

    // Clean up intervals when page unloads
    window.addEventListener('beforeunload', function() {
        if (waktuInterval) clearInterval(waktuInterval);
        if (checkTimeInterval) clearInterval(checkTimeInterval);
    });

    // Update location every 30 seconds to ensure accuracy
    setInterval(getLocation, 30000);

    // Add visibility change handler to refresh location when page becomes visible
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            getLocation();
            updateWaktu();
        }
    });
</script>
<style>
    :root {
        --primary-color: #4361ee;
        --success-color: #2ecc71;
        --warning-color: #f39c12;
        --danger-color: #e74c3c;
        --text-dark: #2d3748;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .attendance-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .attendance-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--box-shadow);
        transition: transform 0.3s ease;
        height: 100%;
        border: none;
    }

    .attendance-card:hover {
        transform: translateY(-5px);
    }

    .card-header-masuk {
        background: linear-gradient(135deg, rgb(40, 80, 139), rgb(49, 24, 122));
        color: white;
        padding: 15px;
        font-weight: 600;
        border-bottom: none;
        text-align: center;
    }

    .card-header-keluar {
        background: linear-gradient(135deg, rgb(103, 17, 51), rgb(138, 25, 27));
        color: white;
        padding: 15px;
        font-weight: 600;
        border-bottom: none;
        text-align: center;
    }

    .card-header h3 {
        font-size: 24px;
        text-align: center;
        width: 100%;
    }

    .time-display {
        background-color: rgba(240, 240, 240, 0.5);
        border-radius: 10px;
        padding: 10px;
        margin: 15px 0;
    }

    .date-display {
        display: flex;
        justify-content: center;
        font-size: 18px;
        color: var(--text-dark);
        gap: 5px;
    }

    .clock-display {
        display: flex;
        justify-content: center;
        font-size: 36px;
        font-weight: bold;
        color: var(--text-dark);
        gap: 5px;
        margin-top: 5px;
    }

    .attendance-btn {
        padding: 15px 40px;
        font-size: 18px;
        font-weight: 500;
        border-radius: 50px;
        margin-top: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        width: 80%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-checkin {
        background-color: var(--primary-color);
        border: none;
    }

    .btn-checkin:hover {
        background-color: rgb(6, 22, 101);
        transform: translateY(-2px);
    }

    .btn-checkout {
        background-color: var(--danger-color);
        border: none;
    }

    .btn-checkout:hover {
        background-color: rgb(130, 8, 22);
        transform: translateY(-2px);
    }

    .status-icon {
        margin-bottom: 15px;
    }

    .status-icon svg {
        height: 80px;
        width: 80px;
    }

    .status-message {
        font-size: 18px;
        margin: 15px 0;
        line-height: 1.5;
        text-align: center;
    }

    .text-success-custom {
        color: var(--success-color);
    }

    .text-warning-custom {
        color: var(--warning-color);
    }

    .text-danger-custom {
        color: var(--danger-color);
    }

    .card-body {
        text-align: center;
    }

    @media (max-width: 768px) {
        .attendance-card {
            margin-bottom: 20px;
        }

        .attendance-btn {
            width: 100%;
        }
    }
</style>

<!-- Hidden element to store jam_masuk for JavaScript -->
<div data-jam-masuk="<?= $jam_masuk ?>" style="display: none;"></div>
<div data-jam-masuk-minus-15="<?= $jam_masuk_minus_15 ?>" style="display: none;"></div>

<?php $this->endSection() ?>