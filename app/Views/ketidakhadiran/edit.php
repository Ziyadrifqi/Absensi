<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<style>
    .icon-tabler-info-circle {
        transition: transform 0.3s ease-in-out;
        cursor: pointer;
    }

    .icon-tabler-info-circle:hover {
        transform: translateY(-3px);
    }

    .status-info-animation {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <form action="<?= base_url('ketidakhadiran/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $data_pengajuan->id ?>">
            <div class="row row-deck row-cards align-items-stretch">
                <div class="col-lg-6 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" name="id_pegawai" value="<?= $user_profile->id_pegawai ?>">
                            <input type="hidden" name="id" value="<?= $data_pengajuan->id ?>">

                            <div class="mb-3">
                                <label for="tipe_ketidakhadiran" class="form-label d-flex align-items-center">
                                    Tipe Ketidakhadiran
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-info-circle ms-2" data-bs-toggle="modal" data-bs-target="#tipeKetidakhadiranModal">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                        <path d="M12 9h.01" />
                                        <path d="M11 12h1v4h1" />
                                    </svg>
                                </label>
                                <select name="tipe_ketidakhadiran" id="tipe_ketidakhadiran" class="form-select <?= validation_show_error('tipe_ketidakhadiran') ? 'is-invalid' : '' ?>">
                                    <option value="">---Pilih Tipe Ketidakhadiran---</option>
                                    <option value="CUTI" <?= old('tipe_ketidakhadiran', $data_pengajuan->tipe_ketidakhadiran) === 'CUTI' ? 'selected' : '' ?>>CUTI</option>
                                    <option value="IZIN" <?= old('tipe_ketidakhadiran', $data_pengajuan->tipe_ketidakhadiran) === 'IZIN' ? 'selected' : '' ?>>IZIN</option>
                                    <option value="SAKIT" <?= old('tipe_ketidakhadiran', $data_pengajuan->tipe_ketidakhadiran) === 'SAKIT' ? 'selected' : '' ?>>SAKIT</option>
                                </select>
                                <?php if (validation_show_error('tipe_ketidakhadiran')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('tipe_ketidakhadiran') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control <?= validation_show_error('deskripsi') ? 'is-invalid' : '' ?>" name="deskripsi" rows="8" placeholder="Deskripsi Ketidakhadiran"><?= old('deskripsi', $data_pengajuan->deskripsi) ?></textarea>
                                <?php if (validation_show_error('deskripsi')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('deskripsi') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Status Info akan muncul di sini -->
                            <div id="statusInfo" class="alert mt-3" style="display: none;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                <input class="form-control <?= validation_show_error('tanggal_mulai') ? 'is-invalid' : '' ?>" type="date" name="tanggal_mulai" id="tanggal_mulai" value="<?= old('tanggal_mulai', $data_pengajuan->tanggal_mulai) ?>">
                                <?php if (validation_show_error('tanggal_mulai')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('tanggal_mulai') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_berakhir" class="form-label">Tanggal Berakhir</label>
                                <input class="form-control <?= validation_show_error('tanggal_berakhir') ? 'is-invalid' : '' ?>" type="date" name="tanggal_berakhir" id="tanggal_berakhir" value="<?= old('tanggal_berakhir', $data_pengajuan->tanggal_berakhir) ?>">
                                <?php if (validation_show_error('tanggal_berakhir')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('tanggal_berakhir') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <div class="form-label">Surat Keterangan (PDF)</div>
                                <input type="hidden" name="file_old" value="<?= $data_pengajuan->file ?>">
                                <input type="file" class="form-control <?= validation_show_error('file') ? 'is-invalid' : '' ?>" name="file" />
                                <small class="form-hint">File saat ini: <?= $data_pengajuan->file ?></small>
                                <?php if (validation_show_error('file')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('file') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <div class="d-flex">
                                <a href="<?= base_url('ketidakhadiran') ?>" class="btn btn-link">Batal</a>
                                <button type="submit" class="btn btn-primary ms-auto">Edit Pengajuan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tipe Ketidakhadiran Modal -->
<div class="modal" id="tipeKetidakhadiranModal" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tipe Ketidakhadiran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p style="font-size: larger;" class="mb-1 text-primary"><strong>Cuti</strong></p>
                <ul>
                    <li class="lh-lg"><strong>Pengajuan</strong>: Dapat diajukan beberapa hari sebelumnya sesuai kebijakan perusahaan.</li>
                    <li class="lh-lg"><strong>Status Approval</strong>: Memerlukan persetujuan dari atasan. Tidak ada persetujuan otomatis.</li>
                </ul>
                <p style="font-size: larger;" class="mb-1 text-primary"><strong>Izin</strong></p>
                <ul>
                    <li class="lh-lg"><strong>Pengajuan</strong>: Dapat diajukan pada hari yang sama atau untuk hari mendatang, tetapi tidak dapat untuk tanggal kemarin atau sebelumnya.</li>
                    <li class="lh-lg"><strong>Status Approval</strong>: Memerlukan persetujuan dari atasan. Tidak ada persetujuan otomatis.</li>
                </ul>
                <p style="font-size: larger;" class="mb-1 text-primary"><strong>Sakit</strong></p>
                <ul>
                    <li class="lh-lg"><strong>Pengajuan Hari H</strong>: Jika diajukan untuk hari yang sama (hari ini), akan langsung <span class="badge bg-success">APPROVED</span> tanpa perlu persetujuan atasan.</li>
                    <li class="lh-lg"><strong>Pengajuan Hari Lain</strong>: Jika diajukan untuk hari selain hari ini (kemarin, besok, atau hari lain), status menjadi <span class="badge bg-warning">PENDING</span> dan memerlukan persetujuan atasan.</li>
                    <li class="lh-lg"><strong>Fleksibilitas</strong>: Sistem memberikan fleksibilitas pada pengajuan sakit berdasarkan tanggal pengajuan.</li>
                </ul>
                <div class="alert alert-info mt-3">
                    <strong>Catatan:</strong> Pengajuan sakit pada hari H (hari ini) memungkinkan persetujuan otomatis karena bersifat mendadak dan urgent.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript untuk memberikan informasi real-time tentang status pengajuan
    document.addEventListener('DOMContentLoaded', function() {
        const tipeSelect = document.getElementById('tipe_ketidakhadiran');
        const tanggalMulaiInput = document.getElementById('tanggal_mulai');
        const statusInfo = document.getElementById('statusInfo');

        function updateStatusInfo() {
            const tipe = tipeSelect ? tipeSelect.value : '';
            const tanggalMulai = tanggalMulaiInput ? tanggalMulaiInput.value : '';
            const today = new Date().toISOString().split('T')[0];

            if (tipe && tanggalMulai) {
                statusInfo.style.display = 'block';
                statusInfo.className = 'alert mt-3 status-info-animation';

                if (tipe === 'SAKIT') {
                    if (tanggalMulai === today) {
                        statusInfo.classList.add('alert-success');
                        statusInfo.innerHTML = `
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                <polyline points="20,6 9,17 4,12"></polyline>
                            </svg>
                            <div>
                                <strong>Pengajuan Sakit - Hari H</strong><br>
                                <small>Pengajuan ini akan <strong>langsung disetujui</strong> tanpa perlu approval atasan karena diajukan untuk hari ini.</small>
                            </div>
                        </div>
                    `;
                    } else {
                        statusInfo.classList.add('alert-warning');
                        statusInfo.innerHTML = `
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                                <path d="M12 9v4"/>
                                <path d="m12 17 .01 0"/>
                            </svg>
                            <div>
                                <strong>Pengajuan Sakit - Hari Lain</strong><br>
                                <small>Pengajuan ini akan berstatus <strong>PENDING</strong> dan memerlukan persetujuan atasan karena tidak diajukan untuk hari ini.</small>
                            </div>
                        </div>
                    `;
                    }
                } else if (tipe === 'CUTI' || tipe === 'IZIN') {
                    statusInfo.classList.add('alert-info');
                    statusInfo.innerHTML = `
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>
                        <div>
                            <strong>Pengajuan ${tipe}</strong><br>
                            <small>Pengajuan ini akan berstatus <strong>PENDING</strong> dan memerlukan persetujuan dari atasan.</small>
                        </div>
                    </div>
                `;
                }
            } else {
                statusInfo.style.display = 'none';
            }
        }

        // Event listeners
        if (tipeSelect) {
            tipeSelect.addEventListener('change', updateStatusInfo);
        }
        if (tanggalMulaiInput) {
            tanggalMulaiInput.addEventListener('change', updateStatusInfo);
        }

        // Initial check
        updateStatusInfo();
    });
</script>

<?= $this->endSection() ?>