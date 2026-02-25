<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h4>Data Area Parkir</h4>
        <a href="<?= base_url('admin/area/create') ?>" 
           class="btn btn-warning">
           <i class="bi bi-plus-circle"></i> Tambah Area
        </a>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <table class="table table-dark table-hover align-middle">
                <thead class="table-secondary text-dark">
                    <tr>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Terisi</th>
                        <th>Sisa Slot</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($area as $a): ?>
                    <tr>
                        <td><?= $a['nama_area'] ?></td>
                        <td><?= $a['kapasitas'] ?></td>
                        <td><?= $a['terisi'] ?></td>
                        <td>
                            <span class="badge bg-success">
                                <?= $a['kapasitas'] - $a['terisi'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/area/edit/'.$a['id_area']) ?>"
                               class="btn btn-warning btn-sm">
                               <i class="bi bi-pencil"></i>
                            </a>

                            <a href="<?= base_url('admin/area/delete/'.$a['id_area']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus area?')">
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