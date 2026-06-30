<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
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
                                            <label for="bulan" class="form-label">Bulan</label>
                                            <select name="bulan" id="bulan" class="form-select">
                                                <?php foreach ($months as $key => $month): ?>
                                                    <option value="<?= $key ?>" <?= $bulan == $key ? 'selected' : '' ?>><?= $month ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col">
                                            <label for="tahun" class="form-label">Tahun</label>
                                            <select name="tahun" id="tahun" class="form-select">
                                                <?php foreach ($tahun_list as $year): ?>
                                                    <option value="<?= $year ?>" <?= $tahun == $year ? 'selected' : '' ?>><?= $year ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col">
                                            <label for="id_user" class="form-label">Nama Karyawan</label>
                                            <select name="id_user" id="id_user" class="form-select">
                                                <option value="">-- Semua Karyawan --</option>
                                                <?php foreach ($users_list as $user): ?>
                                                    <option value="<?= $user->id ?>" <?= $id_user == $user->id ? 'selected' : '' ?>><?= $user->nama ?></option>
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
                        <h3 class="card-title">Laporan Lembur Bulanan <strong><?= $data_bulan; ?></strong></h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>NIP</th>
                                    <th>Nama Karyawan</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Tanggal Keluar</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Total Jam Lembur</th>
                                    <th>Alasan</th>
                                    <th>Status</th>
                                    <th>Disetujui Oleh</th>
                                </tr>
                                <?php if (!empty($data_lembur)) : ?>
                                    <?php $nomor = 1 + ($perPage * ($currentPage - 1)); ?>
                                    <?php foreach ($data_lembur as $data) : ?>
                                        <tr>
                                            <td class="text-center"><?= $nomor++ ?></td>
                                            <td class="text-center"><?= $data->nip ?></td>
                                            <td><?= $data->nama ?></td>
                                            <td class="text-center"><?= date('d F Y', strtotime($data->tanggal_masuk)) ?></td>
                                            <td class="text-center"><?= date('d F Y', strtotime($data->tanggal_keluar)) ?></td>
                                            <td class="text-center"><?= $data->jam_mulai ?></td>
                                            <td class="text-center"><?= $data->jam_selesai ?></td>
                                            <td class="text-center">
                                                <?php
                                                $hours = floor($data->total_jam);
                                                $minutes = round(($data->total_jam - $hours) * 60);
                                                echo $hours . ' jam ' . $minutes . ' menit';
                                                ?>
                                            </td>
                                            <td><?= $data->alasan ?></td>
                                            <td class="text-center">
                                                <?php if ($data->status === 'approved'): ?>
                                                    <span class="badge bg-success"><?= $data->status ?></span>
                                                <?php elseif ($data->status === 'rejected'): ?>
                                                    <span class="badge bg-danger"><?= $data->status ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning"><?= $data->status ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><?= $data->nama_atasan ?? '-' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr class="text-center">
                                        <td colspan="11">Belum ada data lembur.</td>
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

<div class="modal" id="exportModal" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Data Lembur Bulanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('lembur/laporan-bulanan/excel') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="bulan">Bulan</label>
                        <select name="bulan" class="form-select" id="bulan">
                            <?php foreach ($months as $key => $month): ?>
                                <option value="<?= $key ?>" <?= $bulan == $key ? 'selected' : '' ?>><?= $month ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tahun">Tahun</label>
                        <select name="tahun" class="form-select" id="tahun">
                            <?php foreach ($tahun_list as $year): ?>
                                <option value="<?= $year ?>" <?= $tahun == $year ? 'selected' : '' ?>><?= $year ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="id_user">Nama Karyawan</label>
                        <select name="id_user" class="form-select" id="id_user">
                            <option value="">-- Semua Karyawan --</option>
                            <?php foreach ($users_list as $user): ?>
                                <option value="<?= $user->id ?>" <?= $id_user == $user->id ? 'selected' : '' ?>><?= $user->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>