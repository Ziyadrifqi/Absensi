<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <form action="<?= base_url('lembur/update/' . $lembur->id) ?>" method="post" id="editLemburForm">
                    <?= csrf_field() ?>
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" name="id_pegawai" value="<?= $lembur->id_pegawai ?>">

                            <?php if (session()->has('errors')) : ?>
                                <div class="alert alert-danger mb-3">
                                    <ul class="mb-0">
                                        <?php foreach (session('errors') as $error) : ?>
                                            <li><?= $error ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            <?php endif ?>

                            <!-- Informasi Pegawai -->
                            <h4 class="mb-3">Informasi Pegawai</h4>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">NIP</label>
                                        <input type="text" class="form-control bg-light" value="<?= $lembur->nip ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama</label>
                                        <input type="text" class="form-control bg-light" value="<?= $lembur->nama ?>" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail Lembur -->
                            <h4 class="mb-3">Detail Lembur</h4>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="tanggal_masuk" value="<?= $lembur->tanggal_masuk ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="tanggal_keluar" value="<?= $lembur->tanggal_keluar ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" name="jam_mulai" value="<?= $lembur->jam_mulai ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" name="jam_selesai" value="<?= $lembur->jam_selesai ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Alasan Lembur <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alasan" rows="4" placeholder="Jelaskan alasan pengajuan lembur" required><?= $lembur->alasan ?></textarea>
                            </div>

                            <!-- Tanda Tangan -->
                            <h4 class="mb-3">Tanda Tangan</h4>
                            <div class="row">
                                <?php if ($lembur->ttd_user) : ?>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanda Tangan Sebelumnya</label>
                                            <div class="border p-3 d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <img src="<?= $lembur->ttd_user ?>" alt="Tanda Tangan" style="max-height: 180px; max-width: 100%;">
                                            </div>
                                            <div class="mt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="use-existing-signature" checked>
                                                    <label class="form-check-label" for="use-existing-signature">
                                                        Gunakan tanda tangan ini
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    <?php else: ?>
                                        <div class="col-md-12">
                                        <?php endif; ?>
                                        <div class="form-group mb-3">
                                            <label class="form-label">
                                                <?= $lembur->ttd_user ? 'Tanda Tangan Baru (opsional)' : 'Tanda Tangan <span class="text-danger">*</span>' ?>
                                            </label>
                                            <div class="border p-3" style="height: 200px;">
                                                <canvas id="signature-pad" class="signature-pad" width="100%" height="170" style="width: 100%; max-width: 100%;"></canvas>
                                            </div>
                                            <div class="d-flex justify-content-end mt-2">
                                                <button type="button" class="btn btn-sm btn-danger" id="clear-signature">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eraser" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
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
                                    <input type="hidden" name="ttd_user" id="ttd_user" value="<?= $lembur->ttd_user ?>" required>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <a href="<?= base_url('lembur') ?>" class="btn btn-outline-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary" id="submit-btn">Simpan</button>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Signature pad
        var canvas = document.getElementById('signature-pad');
        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'black'
        });
        var ttdUserInput = document.getElementById('ttd_user');
        var existingSignature = ttdUserInput.value;
        var useExistingCheckbox = document.getElementById('use-existing-signature');

        function resizeCanvas() {
            var ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        // Clear signature button
        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();

            // If using existing signature option is available
            if (useExistingCheckbox) {
                useExistingCheckbox.checked = false;
            }
        });

        // Handle existing signature checkbox
        if (useExistingCheckbox) {
            useExistingCheckbox.addEventListener('change', function() {
                if (this.checked && !signaturePad._data.length) {
                    // Jika checkbox dicentang dan tidak ada tanda tangan baru
                    ttdUserInput.value = existingSignature;
                }
            });
        }

        // Detect when signature is being drawn
        signaturePad.addEventListener("endStroke", function() {
            if (useExistingCheckbox) {
                useExistingCheckbox.checked = false;
            }
        });

        // Form submission
        document.getElementById('editLemburForm').addEventListener('submit', function(e) {
            // If using existing signature option is checked, keep original value
            if (useExistingCheckbox && useExistingCheckbox.checked) {
                ttdUserInput.value = existingSignature;
                return true;
            }

            // Otherwise check if signature is empty
            if (signaturePad.isEmpty()) {
                // If there's no existing signature or it's not being used
                if (!existingSignature || (useExistingCheckbox && !useExistingCheckbox.checked)) {
                    e.preventDefault();
                    alert('Harap isi tanda tangan Anda.');
                    return false;
                }
            } else {
                // Update with new signature
                ttdUserInput.value = signaturePad.toDataURL();
            }
        });

        // Date validation
        const tanggalMasuk = document.querySelector('input[name="tanggal_masuk"]');
        const tanggalKeluar = document.querySelector('input[name="tanggal_keluar"]');

        tanggalMasuk.addEventListener('change', function() {
            if (new Date(tanggalKeluar.value) < new Date(this.value)) {
                tanggalKeluar.value = this.value;
            }
            tanggalKeluar.min = this.value;
        });
    });
</script>
<?= $this->endSection() ?>