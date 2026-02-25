<?= $this->include('layouts/header') ?>

<div class="container mt-4">
    <h3>Dashboard Petugas</h3>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card bg-warning text-white p-3">
                <h5>Parkir Aktif</h5>
                <h2><?= $parkirAktif ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white p-3">
                <h5>Total Area</h5>
                <h2><?= $totalArea ?></h2>
            </div>
        </div>

    </div>

    <a href="<?= base_url('petugas/transaksi') ?>" 
       class="btn btn-dark mt-4">
       ➜ Kelola Transaksi Parkir
    </a>
</div>

<?= $this->include('layouts/footer') ?>