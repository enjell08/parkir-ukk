<!-- SIDEBAR -->
<div class="sidebar">

    <h4>ADMIN</h4>
    <hr>

    <a href="<?= base_url('admin/dashboard') ?>">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="<?= base_url('admin/user') ?>">
        <i class="bi bi-people me-2"></i> User
    </a>

    <a href="<?= base_url('admin/tarif') ?>">
        <i class="bi bi-cash-stack me-2"></i> Tarif Parkir
    </a>

    <a href="<?= base_url('admin/area') ?>">
        <i class="bi bi-grid me-2"></i> Area Parkir
    </a>

    <a href="<?= base_url('admin/kendaraan') ?>">
        <i class="bi bi-car-front me-2"></i> Kendaraan
    </a>

    <a href="<?= base_url('admin/user/trash') ?>">
        <i class="bi bi-trash me-2"></i> Trash User
    </a>

    <hr>

    <a href="/home/logout" class="text-danger">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>

</div>

<!-- CONTENT -->
<div class="content">
    <?= $this->renderSection('content') ?>
</div>