<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>
<div class="content">
    <div class="topbar">
        <h4>Data User Terhapus</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead class="table-secondary text-dark">
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td><?= $u['nama_lengkap'] ?></td>
                            <td><?= $u['username'] ?></td>
                            <td>
                                <a href="<?= base_url('admin/user/restore/'.$u['id_user']) ?>" 
                                   class="btn btn-success btn-sm">
                                   <i class="bi bi-arrow-clockwise"></i> 
                                </a>
                                <a href="<?= base_url('admin/user/deletePermanent/'.$u['id_user']) ?>" 
                                   class="btn btn-danger btn-sm">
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