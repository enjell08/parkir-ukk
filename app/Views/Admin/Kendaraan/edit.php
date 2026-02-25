<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar">
        <h4>Edit Kendaraan</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= base_url('admin/kendaraan/update/'.$kendaraan['id_kendaraan']) ?>" method="post">

                <div class="mb-3">
                    <label class="form-label">Plat Nomor</label>
                    <input type="text"
                           name="plat_nomor"
                           value="<?= $kendaraan['plat_nomor'] ?>"
                           class="form-control bg-secondary text-light border-0"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan"
                            class="form-select bg-secondary text-light border-0">
                        <option value="motor" <?= $kendaraan['jenis_kendaraan']=='motor'?'selected':'' ?>>Motor</option>
                        <option value="mobil" <?= $kendaraan['jenis_kendaraan']=='mobil'?'selected':'' ?>>Mobil</option>
                        <option value="lainnya" <?= $kendaraan['jenis_kendaraan']=='lainnya'?'selected':'' ?>>Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">pemilik</label>
                    <input type="text"
                           name="pemilik"
                           value="<?= $kendaraan['pemilik'] ?>"
                           class="form-control bg-secondary text-light border-0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text"
                           name="warna"
                           value="<?= $kendaraan['warna'] ?>"
                           class="form-control bg-secondary text-light border-0">
                </div>

                <button class="btn btn-warning">
                    <i class="bi bi-save"></i> Update
                </button>

                <a href="<?= base_url('admin/kendaraan') ?>" 
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?= $this->include('layouts/footer') ?>