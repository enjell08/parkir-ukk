<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>
<div class="content">
    <div class="topbar">
        <h4>Detail User</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <ul class="list-group list-group-flush">
                <li class="list-group-item bg-dark text-light">
                    Nama: <?= $user['nama_lengkap'] ?>
                </li>
                <li class="list-group-item bg-dark text-light">
                    Username: <?= $user['username'] ?>
                </li>
                <li class="list-group-item bg-dark text-light">
                    Email: <?= $user['email'] ?>
                </li>
                <li class="list-group-item bg-dark text-light">
                    Role: <?= ucfirst($user['role']) ?>
                </li>
            </ul>

            <a href="<?= base_url('admin/user') ?>" 
               class="btn btn-warning mt-3">Kembali</a>

        </div>
    </div>
</div>