<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h4>Data Kendaraan</h4>
        <a href="<?= base_url('admin/kendaraan/create') ?>" 
           class="btn btn-warning">
           <i class="bi bi-plus-circle"></i> Tambah Kendaraan
        </a>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <table class="table table-dark table-hover align-middle">
                <thead class="table-secondary text-dark">
                    <tr>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Pemilik</th>
                        <th>Warna</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($kendaraan as $k): ?>
                    <tr>
                        <td><strong><?= $k['plat_nomor'] ?></strong></td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                <?= ucfirst($k['jenis_kendaraan']) ?>
                            </span>
                        </td>
                        <td><?= $k['pemilik'] ?></td>
                        <td><?= $k['warna'] ?></td>
                        <td>
                            <a href="<?= base_url('admin/kendaraan/edit/'.$k['id_kendaraan']) ?>"
                               class="btn btn-warning btn-sm">
                               <i class="bi bi-pencil"></i>
                            </a>

                            <a href="<?= base_url('admin/kendaraan/delete/'.$k['id_kendaraan']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus kendaraan?')">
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

<?= $this->include('layouts/footer') ?>