<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>
<div class="content">
    <div class="topbar">
        <h4>Edit User</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= base_url('admin/user/update/'.$user['id_user']) ?>" method="post">

                <input type="text" name="nama_lengkap" 
                       value="<?= $user['nama_lengkap'] ?>" 
                       class="form-control bg-secondary text-light border-0 mb-3">

                <input type="text" name="username" 
                       value="<?= $user['username'] ?>" 
                       class="form-control bg-secondary text-light border-0 mb-3">

                <input type="email" name="email" 
                       value="<?= $user['email'] ?>" 
                       class="form-control bg-secondary text-light border-0 mb-3">

                <input type="password" name="password" 
                       class="form-control bg-secondary text-light border-0 mb-3" 
                       placeholder="Kosongkan jika tidak ganti">

                <select name="role" 
                        class="form-select bg-secondary text-light border-0 mb-3">
                    <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                    <option value="petugas" <?= $user['role']=='petugas'?'selected':'' ?>>Petugas</option>
                    <option value="owner" <?= $user['role']=='owner'?'selected':'' ?>>Owner</option>
                </select>

                <button class="btn btn-warning">Update</button>
                <a href="<?= base_url('admin/user') ?>" 
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>