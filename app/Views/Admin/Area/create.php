<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar">
        <h4>Tambah Area Parkir</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= base_url('admin/area/store') ?>" method="post">

                <div class="mb-3">
                    <label class="form-label">Nama Area</label>
                    <input type="text" name="nama_area"
                           class="form-control bg-secondary text-light border-0"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas"
                           class="form-control bg-secondary text-light border-0"
                           required>
                </div>

                <button class="btn btn-warning">Simpan</button>
                <a href="<?= base_url('admin/area') ?>" 
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?= $this->include('layouts/footer') ?>