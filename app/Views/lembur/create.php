<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-8"> <!-- Reduced width for better readability -->
                <div class="card">
                    <div class="card-body">
                        <form action="<?= base_url('lembur/store') ?>" method="post" id="lemburForm">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_pegawai" value="<?= $user_profile->id_pegawai ?>">

                            <?php if (session()->has('errors')) : ?>
                                <div class="alert alert-danger mb-4">
                                    <ul class="mb-0">
                                        <?php foreach (session('errors') as $error) : ?>
                                            <li><?= $error ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            <?php endif ?>

                            <!-- Employee Information Section -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h4 class="card-title mb-0">Informasi Pegawai</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label fw-bold">NIP</label>
                                                <input type="text" class="form-control bg-light" value="<?= $user_profile->nip ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label fw-bold">Nama</label>
                                                <input type="text" class="form-control bg-light" value="<?= $user_profile->nama ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Overtime Details Section -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h4 class="card-title mb-0">Detail Lembur</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="tanggal_masuk" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="tanggal_keluar" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                                <input type="time" class="form-control" name="jam_mulai" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                                <input type="time" class="form-control" name="jam_selesai" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Alasan Lembur <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="alasan" rows="4" placeholder="Jelaskan alasan pengajuan lembur secara detail" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Signature Section -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h4 class="card-title mb-0">Tanda Tangan</h4>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-3">Tanda tangan di area di bawah ini <span class="text-danger">*</span></p>
                                    <div class="border rounded p-3">
                                        <canvas id="signature-pad" class="signature-pad" width="100%" height="200" style="width: 100%; max-width: 100%; border: 1px dashed #dee2e6;"></canvas>
                                        <input type="hidden" name="ttd_user" id="ttd_user" required>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button type="button" class="btn btn-sm btn-danger" id="clear-signature">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eraser" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M19 20h-10.5l-4.21 -4.3a1 1 0 0 1 0 -1.41l10 -10a1 1 0 0 1 1.41 0l5 5a1 1 0 0 1 0 1.41l-9.2 9.3"></path>
                                                    <path d="M18 13.3l-6.3 -6.3"></path>
                                                </svg>
                                                Hapus Tanda Tangan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="<?= base_url('lembur') ?>" class="btn btn-outline-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l14 0" />
                                        <path d="M5 12l6 6" />
                                        <path d="M5 12l6 -6" />
                                    </svg>
                                    Kembali
                                </a>
                                <button type="submit" class="btn btn-primary" id="submit-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                        <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M14 4l0 4l-6 0l0 -4" />
                                    </svg>
                                    Simpan Pengajuan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Signature pad initialization
        var canvas = document.getElementById('signature-pad');
        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'black'
        });

        function resizeCanvas() {
            var ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();
            document.getElementById('ttd_user').value = '';
        });

        document.getElementById('lemburForm').addEventListener('submit', function(e) {
            if (signaturePad.isEmpty()) {
                e.preventDefault();
                alert('Harap isi tanda tangan Anda sebelum melanjutkan.');
                return false;
            } else {
                document.getElementById('ttd_user').value = signaturePad.toDataURL();
            }
        });

        // Date validation
        const tanggalMasuk = document.querySelector('input[name="tanggal_masuk"]');
        const tanggalKeluar = document.querySelector('input[name="tanggal_keluar"]');

        tanggalMasuk.addEventListener('change', function() {
            tanggalKeluar.min = this.value;
        });
    });
</script>
<?= $this->endSection() ?>