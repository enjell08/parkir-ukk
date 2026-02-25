<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar">
        <h4>Tambah Kendaraan</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= base_url('admin/kendaraan/store') ?>" method="post">

                <div class="mb-3">
                    <label class="form-label">Plat Nomor</label>
                    <input type="text" 
                           name="plat_nomor"
                           class="form-control bg-secondary text-light border-0"
                           placeholder="BP 1234 XX"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan"
                            class="form-select bg-secondary text-light border-0">
                        <option value="motor">Motor</option>
                        <option value="mobil">Mobil</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merk</label>
                    <input type="text" 
                           name="merk"
                           class="form-control bg-secondary text-light border-0"
                           placeholder="Honda / Toyota / dll">
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" 
                           name="warna"
                           class="form-control bg-secondary text-light border-0"
                           placeholder="Hitam / Putih / dll">
                </div>

                <div class="mb-3">
    <label class="form-label">Nama Pemilik</label>
    <input type="text"
           name="pemilik"
           class="form-control bg-secondary text-light border-0"
           required>
</div>

                <button class="btn btn-warning">
                    <i class="bi bi-save"></i> Simpan
                </button>

                <a href="<?= base_url('admin/kendaraan') ?>" 
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?= $this->include('layouts/footer') ?>