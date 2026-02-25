<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
        
        <h4 class="text-warning">Petugas Panel</h4>
        <hr class="text-secondary">

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a href="<?= base_url('petugas/dashboard') ?>" 
                   class="nav-link text-white">
                   🏠 Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="<?= base_url('petugas/transaksi') ?>" 
                   class="nav-link text-white">
                   🚗 Transaksi Parkir
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/home/logout" 
                   class="nav-link text-danger">
                   🔓 Logout
                </a>
            </li>

        </ul>
    </div>

    <!-- Content -->
    <div class="flex-grow-1 p-4">