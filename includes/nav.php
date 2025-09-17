<!-- includes/nav.php -->

<div class="d-none d-md-block">
    <h5 class="text-white text-center py-2">Menu Admin</h5>
    <ul class="list-group">
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="list-group-item"><a href="<?= BASE_URL; ?>dashboard.php" class="text-decoration-none text-dark"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li class="list-group-item"><a href="<?= BASE_URL; ?>jenis_pelanggan/read.php" class="text-decoration-none text-dark"><i class="fas fa-users-cog me-2"></i>Jenis Pelanggan</a></li>
            <li class="list-group-item"><a href="<?= BASE_URL; ?>pelanggan/read.php" class="text-decoration-none text-dark"><i class="fas fa-user-friends me-2"></i>Pelanggan</a></li>
            <li class="list-group-item"><a href="<?= BASE_URL; ?>kurir/read.php" class="text-decoration-none text-dark"><i class="fas fa-truck me-2"></i>Kurir</a></li>
            <li class="list-group-item"><a href="<?= BASE_URL; ?>jenis_air_minum/read.php" class="text-decoration-none text-dark"><i class="fas fa-water me-2"></i>Jenis Air Minum</a></li>
        <?php endif; ?>
        <li class="list-group-item"><a href="<?= BASE_URL; ?>logout.php" class="text-decoration-none text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
    </ul>
</div>