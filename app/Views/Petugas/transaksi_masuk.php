<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar_petugas') ?>
<div class="container mt-4">
    <h3>Kendaraan Masuk</h3>

    <form action="<?= base_url('petugas/transaksi/simpan') ?>" method="post">

        <div class="mb-3">
            <label>Kendaraan</label>
            <select name="id_kendaraan" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php foreach($kendaraan as $k): ?>
                    <option value="<?= $k['id_kendaraan'] ?>">
                        <?= $k['plat_nomor'] ?> - <?= $k['pemilik'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Area Parkir</label>
            <select name="id_area" class="form-control" required>
                <option value="">-- Pilih Area --</option>
                <?php foreach($area as $a): ?>
                    <option value="<?= $a['id_area'] ?>">
                        <?= $a['nama_area'] ?> (Sisa: <?= $a['kapasitas'] - $a['terisi'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-warning">Simpan</button>
        <a href="<?= base_url('petugas/transaksi') ?>" class="btn btn-secondary">Kembali</a>

    </form>
</div>

<?= $this->include('layouts/footer') ?>