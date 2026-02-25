<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar">
        <h4>Edit Tarif Parkir</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= base_url('admin/tarif/update/'.$tarif['id_tarif']) ?>" method="post">

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan"
                            class="form-select bg-secondary text-light border-0">
                        <option value="motor" <?= $tarif['jenis_kendaraan']=='motor'?'selected':'' ?>>Motor</option>
                        <option value="mobil" <?= $tarif['jenis_kendaraan']=='mobil'?'selected':'' ?>>Mobil</option>
                        <option value="lainnya" <?= $tarif['jenis_kendaraan']=='lainnya'?'selected':'' ?>>Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarif Per Jam</label>
                    <input type="number" 
                           name="tarif_per_jam"
                           value="<?= $tarif['tarif_per_jam'] ?>"
                           class="form-control bg-secondary text-light border-0">
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="<?= base_url('admin/tarif') ?>" 
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?= $this->include('layouts/footer') ?>