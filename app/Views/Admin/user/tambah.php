<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>
<div class="content">
    <div class="topbar">
        <h4>Tambah User</h4>
    </div>

    <div class="card bg-dark text-light border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= base_url('admin/user/store') ?>" method="post">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" 
                           class="form-control bg-secondary text-light border-0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" 
                           class="form-control bg-secondary text-light border-0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" 
                           class="form-control bg-secondary text-light border-0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" 
                           class="form-control bg-secondary text-light border-0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" 
                            class="form-select bg-secondary text-light border-0">
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>

                <button class="btn btn-warning">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="<?= base_url('admin/user') ?>" 
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>