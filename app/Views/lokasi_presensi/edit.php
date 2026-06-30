<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards align-items-stretch">
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lokasi</label>
                            <input type="text" class="form-control" value="<?= $lokasi['nama_lokasi'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Lokasi</label>
                            <input type="text" class="form-control" value="<?= $lokasi['alamat_lokasi'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Lokasi</label>
                            <input type="text" class="form-control" value="<?= $lokasi['tipe_lokasi'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" class="form-control" value="<?= $lokasi['latitude'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" class="form-control" value="<?= $lokasi['longitude'] ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Radius (meter)</label>
                            <input type="text" class="form-control" value="<?= $lokasi['radius'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Zona Waktu</label>
                            <input type="text" class="form-control" value="<?= $lokasi['zona_waktu'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jam Masuk</label>
                            <input type="text" class="form-control" value="<?= date('H:i', strtotime($lokasi['jam_masuk'])) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jam Pulang</label>
                            <input type="text" class="form-control" value="<?= date('H:i', strtotime($lokasi['jam_pulang'])) ?>" readonly>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="d-flex">
                            <a href="<?= base_url('lokasi-presensi') ?>" class="btn btn-primary ms-auto">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>