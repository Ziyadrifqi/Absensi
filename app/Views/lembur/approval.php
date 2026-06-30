<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="d-flex">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 12l5 5l10 -10"></path>
                        </svg>
                    </div>
                    <div>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <div class="d-flex">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 9v2m0 4v.01"></path>
                            <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
                        </svg>
                    </div>
                    <div>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body">
                <form method="get">
                    <div class="row justify-content-between g-3 flex-column-reverse flex-lg-row">
                        <div class="col-lg-7 col-md-12">
                            <div class="row flex-nowrap">
                                <div class="col">
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                <path d="M21 21l-6 -6" />
                                            </svg>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Cari alasan atau nama" name="keyword" id="keyword" autocomplete="off" autofocus value="<?= $filter['keyword'] ?>">
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <span>
                                        <a href="#" class="btn <?= $isFiltered === true ? 'btn-cyan' : 'btn-outline-cyan' ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false" title="Filter Pencarian" data-bs-toggle="tooltip">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-filter-search m-0" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M11.36 20.213l-2.36 .787v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414" />
                                                <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                                <path d="M20.2 20.2l1.8 1.8" />
                                            </svg>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-arrow" style="min-width: 300px;">
                                            <h3 class="dropdown-header">Filters</h3>
                                            <div class="m-3 mt-1">
                                                <label for="" class="form-label d-block">Bulan & Tahun</label>
                                                <div class="row g-1 justify-content-evenly w-100">
                                                    <div class="col-md-6">
                                                        <select name="bulan" id="bulan" class="form-select">
                                                            <option value="01" <?= ($filter['bulan'] == '01') ? 'selected' : '' ?>>Januari</option>
                                                            <option value="02" <?= ($filter['bulan'] == '02') ? 'selected' : '' ?>>Februari</option>
                                                            <option value="03" <?= ($filter['bulan'] == '03') ? 'selected' : '' ?>>Maret</option>
                                                            <option value="04" <?= ($filter['bulan'] == '04') ? 'selected' : '' ?>>April</option>
                                                            <option value="05" <?= ($filter['bulan'] == '05') ? 'selected' : '' ?>>Mei</option>
                                                            <option value="06" <?= ($filter['bulan'] == '06') ? 'selected' : '' ?>>Juni</option>
                                                            <option value="07" <?= ($filter['bulan'] == '07') ? 'selected' : '' ?>>Juli</option>
                                                            <option value="08" <?= ($filter['bulan'] == '08') ? 'selected' : '' ?>>Agustus</option>
                                                            <option value="09" <?= ($filter['bulan'] == '09') ? 'selected' : '' ?>>September</option>
                                                            <option value="10" <?= ($filter['bulan'] == '10') ? 'selected' : '' ?>>Oktober</option>
                                                            <option value="11" <?= ($filter['bulan'] == '11') ? 'selected' : '' ?>>November</option>
                                                            <option value="12" <?= ($filter['bulan'] == '12') ? 'selected' : '' ?>>Desember</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <select name="tahun" class="form-select filter_tahun" id="tahun">
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-3 mt-5">
                                                <div class="d-flex">
                                                    <a href="<?= base_url('lembur/approval') ?>" class="btn btn-link">Hapus Filter</a>
                                                    <button type="submit" class="btn btn-primary ms-auto">Terapkan</button>
                                                </div>
                                            </div>
                                        </div>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card" id="data-lembur">
                    <div class="card-body">
                        <h3 class="card-title">Pengajuan Lembur yang pending Persetujuan Bulan: <strong><?= date('F Y', strtotime($data_bulan)) ?></strong></h3>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th style="min-width: 130px;">Tanggal Masuk</th>
                                    <th style="min-width: 130px;">Tanggal Keluar</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th style="min-width: 200px;">Alasan</th>
                                    <th style="min-width: 160px;">Aksi</th>
                                </tr>
                                <?php if (!empty($data_lembur)) : ?>
                                    <?php $nomor = 1 + ($perPage * ($currentPage - 1)); ?>
                                    <?php foreach ($data_lembur as $data) : ?>
                                        <tr>
                                            <td class="text-center"><?= $nomor++ ?></td>
                                            <td><?= $data->nama ?></td>
                                            <td class="text-center"><?= date('d F Y', strtotime($data->tanggal_masuk)) ?></td>
                                            <td class="text-center"><?= date('d F Y', strtotime($data->tanggal_keluar)) ?></td>
                                            <td class="text-center"><?= $data->jam_mulai ?> WIB</td>
                                            <td class="text-center"><?= $data->jam_selesai ?> WIB</td>
                                            <td><?= $data->alasan ?></td>
                                            <td class="text-center">
                                                <a href="#" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-approve-<?= $data->id ?>">Approved</a>
                                                <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modal-reject-<?= $data->id ?>">Rejected</a>
                                                <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal-detail-<?= $data->id ?>">Detail</a>
                                            </td>
                                        </tr>

                                        <!-- Modal Detail -->
                                        <div class="modal modal-blur fade" id="modal-detail-<?= $data->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detail Pengajuan Lembur</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <p><strong>NIP:</strong> <?= $data->nip ?></p>
                                                                <p><strong>Nama:</strong> <?= $data->nama ?></p>
                                                                <p><strong>Tanggal Masuk:</strong> <?= date('d F Y', strtotime($data->tanggal_masuk)) ?></p>
                                                                <p><strong>Tanggal Keluar:</strong> <?= date('d F Y', strtotime($data->tanggal_keluar)) ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p><strong>Jam Mulai:</strong> <?= $data->jam_mulai ?> WIB</p>
                                                                <p><strong>Jam Selesai:</strong> <?= $data->jam_selesai ?> WIB</p>
                                                                <p><strong>Status:</strong> <span class="badge bg-warning"><?= $data->status ?></span></p>
                                                                <p><strong>Tanggal Pengajuan:</strong> <?= date('d F Y H:i', strtotime($data->created_at)) ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <p><strong>Alasan:</strong></p>
                                                                <p><?= $data->alasan ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-md-12">
                                                                <p><strong>Tanda Tangan Karyawan:</strong></p>
                                                                <div class="border p-3 text-center">
                                                                    <img src="<?= $data->ttd_user ?>" alt="Tanda Tangan Karyawan" height="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Approve -->
                                        <div class="modal modal-blur fade" id="modal-approve-<?= $data->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-md modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Setujui Pengajuan Lembur</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="<?= base_url('lembur/approve/' . $data->id) ?>" method="post">
                                                        <?= csrf_field() ?>
                                                        <div class="modal-body">
                                                            <p>Apakah Anda yakin ingin menyetujui pengajuan lembur dari <strong><?= $data->nama ?></strong>?</p>
                                                            <div class="form-group mt-3">
                                                                <label class="form-label">Tanda Tangan Atasan <span class="text-danger">*</span></label>
                                                                <div class="border rounded p-3">
                                                                    <div class="mb-2">
                                                                        <canvas id="signature-pad-approve-<?= $data->id ?>" class="signature-pad border"
                                                                            width="400" height="200"
                                                                            style="width: 100%; height: 200px; max-width: 100%; touch-action: none;"></canvas>
                                                                    </div>
                                                                    <input type="hidden" name="ttd_atasan" id="ttd_atasan_<?= $data->id ?>" required>
                                                                    <div class="d-flex mt-2">
                                                                        <button type="button" class="btn btn-sm btn-danger" id="clear-signature-approve-<?= $data->id ?>">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eraser" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                                <path d="M19 20h-10.5l-4.21 -4.3a1 1 0 0 1 0 -1.41l10 -10a1 1 0 0 1 1.41 0l5 5a1 1 0 0 1 0 1.41l-9.2 9.3"></path>
                                                                                <path d="M18 13.3l-6.3 -6.3"></path>
                                                                            </svg>
                                                                            Hapus
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-link" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success" id="submit-approve-<?= $data->id ?>">Setujui</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Reject -->
                                        <div class="modal modal-blur fade" id="modal-reject-<?= $data->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    <div class="modal-status bg-danger"></div>
                                                    <div class="modal-body text-center py-4">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 9v4" />
                                                            <path d="M12 17v.01" />
                                                            <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                                        </svg>
                                                        <h3>Tolak Pengajuan Lembur?</h3>
                                                        <div class="text-muted">Apakah Anda yakin ingin menolak pengajuan lembur dari <strong><?= $data->nama ?></strong>?</div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="w-100">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <a href="#" class="btn w-100" data-bs-dismiss="modal">Batal</a>
                                                                </div>
                                                                <div class="col">
                                                                    <a href="<?= base_url('lembur/reject/' . $data->id) ?>" class="btn btn-danger w-100">Tolak</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr class="text-center">
                                        <td colspan="8">Tidak ada pengajuan lembur yang pending persetujuan.</td>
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

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if SignaturePad is loaded
        if (typeof SignaturePad === 'undefined') {
            console.error('SignaturePad library is not loaded!');
            // Try to load it again if necessary
            var script = document.createElement('script');
            script.src = "https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js";
            script.onload = initializeSignaturePads;
            document.head.appendChild(script);
            return;
        }

        // If SignaturePad is available, initialize everything
        initializeSignaturePads();

        // Populate year dropdown
        populateYearDropdown();
    });

    function populateYearDropdown() {
        var selectTahuns = document.getElementsByClassName('filter_tahun');
        var currentYear = new Date().getFullYear();

        // Get the starting year (3 years back from current)
        var tahunMulai = currentYear - 3;
        var selectedYear = <?= $filter['tahun'] ?? 'currentYear' ?>;

        for (var i = 0; i < selectTahuns.length; i++) {
            var selectTahun = selectTahuns[i];
            selectTahun.innerHTML = ''; // Clear existing options

            // Populate dropdown with years from (currentYear-3) to currentYear
            for (var tahun = currentYear; tahun >= tahunMulai; tahun--) {
                var option = document.createElement('option');
                option.value = tahun;
                option.text = tahun;

                // Select current value from filter or default to current year
                if (tahun == selectedYear) {
                    option.selected = true;
                }

                selectTahun.add(option);
            }
        }
    }

    function initializeSignaturePads() {
        // Store all signature pads in a global object for easy access
        window.signaturePads = {};

        // Set up event listeners for all approve modals
        document.querySelectorAll('[data-bs-target^="#modal-approve-"]').forEach(function(button) {
            var modalId = button.getAttribute('data-bs-target');
            var modal = document.querySelector(modalId);
            var id = modalId.replace('#modal-approve-', '');

            // When the modal is shown, initialize/reinitialize the signature pad
            modal.addEventListener('shown.bs.modal', function() {
                initializeSignaturePad(id);
            });
        });

        // Set up clear buttons
        document.querySelectorAll('[id^="clear-signature-approve-"]').forEach(function(clearButton) {
            var id = clearButton.id.replace('clear-signature-approve-', '');
            clearButton.addEventListener('click', function() {
                if (window.signaturePads[id]) {
                    window.signaturePads[id].clear();
                }
            });
        });

        // Set up submit buttons
        document.querySelectorAll('[id^="submit-approve-"]').forEach(function(submitButton) {
            var id = submitButton.id.replace('submit-approve-', '');
            submitButton.addEventListener('click', function(e) {
                if (!window.signaturePads[id] || window.signaturePads[id].isEmpty()) {
                    e.preventDefault();
                    alert('Harap beri tanda tangan Anda terlebih dahulu.');
                    return false;
                } else {
                    document.getElementById('ttd_atasan_' + id).value = window.signaturePads[id].toDataURL();
                }
            });
        });
    }

    function initializeSignaturePad(id) {
        var canvas = document.getElementById('signature-pad-approve-' + id);
        if (!canvas) return;

        // Make sure the canvas is properly sized
        var containerWidth = canvas.parentElement.clientWidth;
        canvas.width = containerWidth - 20; // Subtract padding
        canvas.height = 200;

        // Fix for HiDPI displays
        var ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.width * ratio;
        canvas.height = canvas.height * ratio;
        canvas.style.width = canvas.width / ratio + 'px';
        canvas.style.height = canvas.height / ratio + 'px';
        canvas.getContext("2d").scale(ratio, ratio);

        // Initialize signature pad with options
        if (window.signaturePads[id]) {
            window.signaturePads[id].clear();
        } else {
            window.signaturePads[id] = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'black',
                velocityFilterWeight: 0.7,
                minWidth: 0.5,
                maxWidth: 2.5,
                throttle: 16, // Increase performance
                minDistance: 5 // Smooth drawing
            });
        }

        // Fix for mobile touch events
        canvas.style.touchAction = 'none';
    }

    // Handle window resize
    window.addEventListener('resize', function() {
        for (var id in window.signaturePads) {
            var canvas = document.getElementById('signature-pad-approve-' + id);
            if (canvas && canvas.offsetParent !== null) { // Only if canvas is visible
                var data = window.signaturePads[id].toData();
                initializeSignaturePad(id);
                window.signaturePads[id].fromData(data);
            }
        }
    });
</script>
<?= $this->endSection() ?>