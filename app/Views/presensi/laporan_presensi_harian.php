<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row justify-content-between g-3 flex-column-reverse flex-lg-row align-items-end">
                    <div class="col-lg-8 col-md-12">
                        <form method="get">
                            <div class="row align-items-end g-1">
                                <div class="col">
                                    <div class="row g-1">
                                        <div class="col">
                                            <label for="tanggal_dari" class="form-label">Tanggal Mulai</label>
                                            <input type="date" name="tanggal_dari" id="tanggal_dari" class="form-control" value="<?= $tanggal_dari ?>">
                                        </div>
                                        <div class="col">
                                            <label for="tanggal_sampai" class="form-label">Tanggal Akhir</label>
                                            <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="form-control" value="<?= $tanggal_sampai ?>">
                                        </div>
                                        <div class="col">
                                            <label for="id_user" class="form-label">Nama Karyawan</label>
                                            <select name="id_user" id="id_user" class="form-select">
                                                <option value="">-- Semua Karyawan --</option>
                                                <?php foreach ($users_list as $user) : ?>
                                                    <option value="<?= $user->id ?>" <?= ($id_user == $user->id) ? 'selected' : '' ?>><?= $user->nama ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-outline-primary">Filter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4 col-md-12 text-start text-lg-end">
                        <button type="button" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#exportModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-file-spreadsheet" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                <path d="M8 11h8v7h-8z" />
                                <path d="M8 15h8" />
                                <path d="M11 11v7" />
                            </svg>
                            Export Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row row-deck row-cards align-items-start">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Absensi <strong><?= $data_tanggal; ?></strong></h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama Karyawan</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi Absensi</th>
                                    <th>Jam Masuk</th>
                                    <th>Foto Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Foto Pulang</th>
                                    <th>Total Jam Kerja</th>
                                    <th>Status Absensi</th>
                                    <th>Total Keterlambatan</th>
                                </tr>
                                <?php if (!empty($data_presensi)) : ?>
                                    <?php $nomor = 1 + ($perPage * ($currentPage - 1)); ?>
                                    <?php foreach ($data_presensi as $data) : ?>
                                        <?php
                                        // TOTAL JAM KERJA
                                        // Check if jam_keluar exists and is not empty
                                        if (!empty($data->jam_keluar) && $data->jam_keluar !== '00:00:00' && !empty($data->tanggal_keluar) && $data->tanggal_keluar !== '0000-00-00') {
                                            $jam_tanggal_masuk = date('Y-m-d H:i:s', strtotime($data->tanggal_masuk . ' ' . $data->jam_masuk));
                                            $jam_tanggal_keluar = date('Y-m-d H:i:s', strtotime($data->tanggal_keluar . ' ' . $data->jam_keluar));

                                            $timestamp_masuk = strtotime($jam_tanggal_masuk);
                                            $timestamp_keluar = strtotime($jam_tanggal_keluar);

                                            // Selisih dalam format time
                                            $selisih = $timestamp_keluar - $timestamp_masuk;

                                            // Selisih dalam format jam
                                            $total_jam_kerja = floor($selisih / 3600);

                                            // Selisih dalam format menit
                                            $selisih_menit_kerja = floor(($selisih % 3600) / 60);

                                            // Format string
                                            $total_jam_kerja_format = sprintf("%d Jam %d Menit", $total_jam_kerja, $selisih_menit_kerja);
                                        } else {
                                            $total_jam_kerja_format = '0 Jam 0 Menit';
                                        }

                                        // TOTAL KETERLAMBATAN (dengan toleransi 45 menit)
                                        $jam_masuk = date('H:i:s', strtotime($data->jam_masuk));
                                        $jam_masuk_kantor = $data->jam_masuk_kantor ?? '08:00:00';

                                        $timestamp_jam_masuk_real = strtotime($jam_masuk);
                                        $timestamp_jam_masuk_kantor = strtotime($jam_masuk_kantor);

                                        $terlambat_detik = $timestamp_jam_masuk_real - $timestamp_jam_masuk_kantor;

                                        // Toleransi 45 menit = 2700 detik
                                        $toleransi_detik = 45 * 60;

                                        // Jika terlambat kurang dari atau sama dengan 45 menit, dianggap on time
                                        if ($terlambat_detik <= $toleransi_detik) {
                                            $total_jam_keterlambatan_format = 'On Time';
                                            $is_late = false;
                                        } else {
                                            // Kurangi toleransi dari total keterlambatan
                                            $terlambat_setelah_toleransi = $terlambat_detik - $toleransi_detik;
                                            $total_jam_keterlambatan = floor($terlambat_setelah_toleransi / 3600);
                                            $selisih_menit_keterlambatan = floor(($terlambat_setelah_toleransi % 3600) / 60);
                                            $selisih_detik_keterlambatan = $terlambat_setelah_toleransi % 60;

                                            if ($total_jam_keterlambatan > 0) {
                                                $total_jam_keterlambatan_format = sprintf("%d Jam %d Menit %d Detik", $total_jam_keterlambatan, $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                                            } else if ($selisih_menit_keterlambatan > 0) {
                                                $total_jam_keterlambatan_format = sprintf("%d Menit %d Detik", $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                                            } else {
                                                $total_jam_keterlambatan_format = sprintf("%d Detik", $selisih_detik_keterlambatan);
                                            }
                                            $is_late = true;
                                        }
                                        ?>

                                        <tr>
                                            <td class="text-center"><?= $nomor++ ?></td>
                                            <td class="text-center"><?= $data->nip ?? '-' ?></td>
                                            <td><?= $data->nama ?? '-' ?></td>
                                            <td class="text-center"><?= !empty($data->tanggal_masuk) ? date('d F Y', strtotime($data->tanggal_masuk)) : '-' ?></td>
                                            <td class="text-center"><?= isset($data->lokasi_presensi) ? $data->lokasi_presensi : 'N/A' ?></td>
                                            <td class="text-center"><?= $data->jam_masuk ?? '-' ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($data->foto_masuk)) : ?>
                                                    <a href="<?= base_url('assets/img/foto_presensi/masuk/' . $data->foto_masuk) ?>" target="_blank">Lihat Foto</a>
                                                <?php else : ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><?= (!empty($data->jam_keluar) && $data->jam_keluar !== '00:00:00') ? $data->jam_keluar : '-' ?></td>

                                            <!-- Fixed the foto_keluar section -->
                                            <?php if (empty($data->jam_keluar) || $data->jam_keluar === '00:00:00' || empty($data->foto_keluar) || $data->foto_keluar === '-') : ?>
                                                <td class="text-center">-</td>
                                            <?php else : ?>
                                                <td class="text-center">
                                                    <?php if ($data->foto_keluar === 'default.png') : ?>
                                                        <!-- Untuk auto-checkout, gunakan path ke default.png -->
                                                        <a href="<?= base_url('assets/img/foto_presensi/default.png') ?>" target="_blank">
                                                            Lihat Foto
                                                        </a>
                                                    <?php else : ?>
                                                        <!-- Untuk checkout manual, gunakan path ke folder keluar -->
                                                        <a href="<?= base_url('assets/img/foto_presensi/keluar/' . $data->foto_keluar) ?>" target="_blank">
                                                            Lihat Foto
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>

                                            <td class="text-center"><?= $total_jam_kerja_format ?></td>

                                            <?php if (!$is_late) :  ?>
                                                <td class="text-center"><span class="badge bg-success">Hadir</span></td>
                                            <?php else : ?>
                                                <td class="text-center"><span class="badge bg-warning">Terlambat</span></td>
                                            <?php endif; ?>

                                            <?php if ($total_jam_keterlambatan_format === 'On Time') : ?>
                                                <td class="text-center"><span class="badge bg-success">On Time</span></td>
                                            <?php else : ?>
                                                <td class="text-center"><span class="badge bg-danger"><?= $total_jam_keterlambatan_format ?></span></td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr class="text-center">
                                        <td colspan="12">Belum ada data absensi.</td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="m-0 text-muted">Showing <span><?= ($perPage * ($currentPage - 1)) + 1 ?></span> to <span><?= min($perPage * $currentPage, $total) ?></span> of <span><?= $total ?></span> entries</p>
                        <?= $pager; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Excel Modals -->
<div class="modal" id="exportModal" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Laporan Absensi Harian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('/laporan-presensi-harian/excel') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_awal">Tanggal Awal</label>
                        <input class="form-control mt-1" type="date" id="tanggal_awal" name="tanggal_awal" value="<?= $tanggal_dari ?>">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_akhir">Tanggal Akhir</label>
                        <input class="form-control mt-1" type="date" id="tanggal_akhir" name="tanggal_akhir" value="<?= $tanggal_sampai ?>">
                    </div>
                    <div class="mb-3">
                        <label for="id_user_export">Nama Karyawan</label>
                        <select class="form-select mt-1" id="id_user_export" name="id_user">
                            <option value="">-- Semua Karyawan --</option>
                            <?php foreach ($users_list as $user) : ?>
                                <option value="<?= $user->id ?>" <?= ($id_user == $user->id) ? 'selected' : '' ?>><?= $user->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" data-bs-dismiss="modal">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>