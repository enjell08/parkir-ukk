<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/admin') ?>

<div class="content">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0">Dashboard Admin</h4>
            <small class="text-secondary">Monitoring Sistem Parkir Nagoya Hill</small>
        </div>
        <div>
            <span class="badge bg-warning text-dark p-2">
                <i class="bi bi-person-circle"></i>
                <?= session()->get('nama'); ?>
            </span>
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="row g-4 mt-2">

        <!-- USER -->
        <div class="col-md-4">
            <div class="card dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total User</h6>
                        <h2><?= $total_user ?? 0 ?></h2>
                        <small class="text-secondary">Admin, Petugas & Owner</small>
                    </div>
                    <div class="icon-box bg-gold">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- KENDARAAN -->
        <div class="col-md-4">
            <div class="card dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Kendaraan</h6>
                        <h2><?= $total_kendaraan ?? 0 ?></h2>
                        <small class="text-secondary">Terdaftar di sistem</small>
                    </div>
                    <div class="icon-box bg-blue">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- AREA -->
        <div class="col-md-4">
            <div class="card dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Area Parkir</h6>
                        <h2><?= $total_area ?? 0 ?></h2>
                        <small class="text-secondary">Area aktif tersedia</small>
                    </div>
                    <div class="icon-box bg-green">
                        <i class="bi bi-grid-fill"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<style>

/* DASHBOARD CARD */
.dashboard-card {
    background: #1e1e1e;
    border-radius: 18px;
    border: 1px solid #2a2a2a;
    transition: 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(255,215,0,0.1);
}

/* ICON BOX */
.icon-box {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 24px;
    color: white;
}

/* COLOR THEMES */
.bg-gold {
    background: linear-gradient(45deg, #FFD700, #ffcc00);
    color: #000;
}

.bg-blue {
    background: linear-gradient(45deg, #007bff, #00c6ff);
}

.bg-green {
    background: linear-gradient(45deg, #28a745, #00ff99);
}

</style>

<?php $this->include('layouts/footer'); ?>