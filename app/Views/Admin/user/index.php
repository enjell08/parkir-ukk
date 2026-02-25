<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">
    <div class="topbar d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data User</h4>
         <a href="<?= base_url('admin/user/create') ?>" 
               class="btn btn-warning mb-3">
               <i class="bi bi-plus-circle"></i> Tambah User
            </a>
    </div>

    <div class="card shadow-sm border-0 bg-dark text-light">
        <div class="card-body">

           

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead class="table-secondary text-dark">
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($users as $u): ?>
                        <tr>
                            <td><?= $u['nama_lengkap'] ?></td>
                            <td><?= $u['username'] ?></td>
                            <td><?= $u['email'] ?></td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/user/detail/'.$u['id_user']) ?>" 
                                   class="btn btn-info btn-sm">
                                   <i class="bi bi-eye"></i>
                                </a>

                                <a href="<?= base_url('admin/user/edit/'.$u['id_user']) ?>" 
                                   class="btn btn-warning btn-sm">
                                   <i class="bi bi-pencil"></i>
                                </a>

                                <a href="<?= base_url('admin/user/delete/'.$u['id_user']) ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus User ini?')">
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