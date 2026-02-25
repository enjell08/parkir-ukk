<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h4>Data Tarif Parkir</h4>
        <a href="<?= base_url('admin/tarif/create') ?>" 
           class="btn btn-warning">
           <i class="bi bi-plus-circle"></i> Tambah Tarif
        </a>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead class="table-secondary text-dark">
                        <tr>
                            <th>Jenis Kendaraan</th>
                            <th>Tarif / Jam</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($tarif as $t): ?>
                        <tr>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <?= ucfirst($t['jenis_kendaraan']) ?>
                                </span>
                            </td>
                            <td>
                                Rp <?= number_format($t['tarif_per_jam'],0,',','.') ?>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/tarif/edit/'.$t['id_tarif']) ?>"
                                   class="btn btn-warning btn-sm">
                                   <i class="bi bi-pencil"></i>
                                </a>

                                <a href="<?= base_url('admin/tarif/delete/'.$t['id_tarif']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus tarif?')">
                                   <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?= $this->include('layouts/footer') ?>