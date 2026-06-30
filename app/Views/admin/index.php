<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl dashboard-container">
        <!-- Clock Widget -->
        <div class="time-widget">
            <div class="time-label">Waktu Saat Ini</div>
            <div class="clock-row">
                <div class="time-col">
                    <div class="time-display">
                        <span id="jam">00</span>:<span id="menit">00</span>:<span id="detik">00</span>
                    </div>
                    <div class="date-display">
                        <span id="hari">Hari</span>, <span id="tanggal">00</span> <span id="bulan">Bulan</span> <span id="tahun">0000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards in Grid Layout -->
        <div class="stats-grid">
            <!-- Active Employees -->
            <div class="stat-card active">
                <div class="stat-header">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                        </svg>
                    </div>
                    <h3 class="stat-title">Karyawan Aktif</h3>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?= $jumlah_pegawai_aktif ?></div>
                    <div class="stat-label">Total karyawan terdaftar</div>
                </div>
            </div>

            <!-- Present Employees -->
            <div class="stat-card present">
                <div class="stat-header">
                    <div class="stat-icon bg-success-subtle text-success">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                            <path d="M15 19l2 2l4 -4" />
                        </svg>
                    </div>
                    <h3 class="stat-title">Masuk</h3>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?= $jumlah_pegawai_hadir ?></div>
                    <div class="stat-label">Karyawan hadir hari ini</div>
                </div>
            </div>

            <!-- Employees on Leave -->
            <div class="stat-card leave">
                <div class="stat-header">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-minus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4c.348 0 .686 .045 1.009 .128" />
                            <path d="M16 19h6" />
                        </svg>
                    </div>
                    <h3 class="stat-title">Izin/Sakit</h3>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?= $jumlah_pegawai_izin ?></div>
                    <div class="stat-label">Karyawan dengan izin resmi</div>
                </div>
            </div>

            <!-- Absent Employees -->
            <div class="stat-card absent">
                <div class="stat-header">
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" />
                            <path d="M22 22l-5 -5" />
                            <path d="M17 22l5 -5" />
                        </svg>
                    </div>
                    <h3 class="stat-title">Alpha</h3>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?= $jumlah_pegawai_alpha ?></div>
                    <div class="stat-label">Karyawan tidak hadir tanpa izin</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function waktuDashboard() {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/waktu', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const waktu = JSON.parse(xhr.responseText);

                nama_bulan = [
                    'Januari',
                    'Februari',
                    'Maret',
                    'April',
                    'Mei',
                    'Juni',
                    'Juli',
                    'Agustus',
                    'September',
                    'Oktober',
                    'November',
                    'Desember'
                ];

                nama_hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum\'at', 'Sabtu'];

                hari = document.getElementById('hari');
                tanggal = document.getElementById('tanggal');
                bulan = document.getElementById('bulan');
                tahun = document.getElementById('tahun');
                jam = document.getElementById('jam');
                menit = document.getElementById('menit');
                detik = document.getElementById('detik');

                if (tanggal && bulan && tahun && jam && menit && detik) {
                    hari.innerHTML = nama_hari[new Date().getDay()];
                    tanggal.innerHTML = waktu.tanggal;
                    bulan.innerHTML = waktu.bulan;
                    tahun.innerHTML = waktu.tahun;
                    jam.innerHTML = waktu.jam;
                    menit.innerHTML = waktu.menit;
                    detik.innerHTML = waktu.detik;
                }
            }
        };
        xhr.send();
        setTimeout(waktuDashboard, 1000);
    }

    document.addEventListener('DOMContentLoaded', function() {
        waktuDashboard();
    });
</script>
<style>
    /* New modern dashboard styling */
    .dashboard-container {
        padding: 1.5rem 0;
    }

    /* Clock redesign - horizontal layout with gradient background */
    .time-widget {
        background: linear-gradient(135deg, #2e3192 0%, #1a56db 100%);
        border-radius: 16px;
        padding: 1.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .time-widget::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 30%;
        height: 100%;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.15)' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cpolyline points='12 6 12 12 16 14'%3E%3C/polyline%3E%3C/svg%3E") no-repeat center center;
        background-size: 80%;
        opacity: 0.3;
    }

    .clock-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .time-display {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -1px;
    }

    .date-display {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 500;
    }

    .time-label {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.75rem;
        opacity: 0.8;
        margin-bottom: 0.5rem;
    }

    /* Stats cards redesign - with indicators and cleaner layout */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        margin-right: 1rem;
    }

    .stat-content {
        position: relative;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1rem;
        font-weight: 500;
        color: #6b7280;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        height: 4px;
        width: 100%;
    }

    .stat-card.active::after {
        background: #1a56db;
    }

    .stat-card.present::after {
        background: #059669;
    }

    .stat-card.leave::after {
        background: #d97706;
    }

    .stat-card.absent::after {
        background: #dc2626;
    }
</style>
<?= $this->endSection() ?>