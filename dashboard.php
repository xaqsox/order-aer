<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

include 'config.php';


// Query Statistik
$stat_pelanggan = $conn->query("SELECT COUNT(*) AS total FROM pelanggan")->fetch_assoc();
$stat_jenis_pelanggan = $conn->query("SELECT COUNT(*) AS total FROM jenis_pelanggan")->fetch_assoc();
$stat_air_minum = $conn->query("SELECT COUNT(*) AS total FROM air_minum")->fetch_assoc();
$stat_kurir = $conn->query("SELECT COUNT(*) AS total FROM kurir")->fetch_assoc();
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid mt-4">
    <h2 class="mb-4">Dashboard Admin</h2>

    <!-- Statistik -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm card-custom">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Pelanggan</h5>
                    <p class="card-text fs-4"><?= $stat_pelanggan['total'] ?></p>
                    <a href="<?= BASE_URL ?>pelanggan/read.php" class="text-white text-decoration-none btn btn-outline-light btn-sm mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm card-custom">
                <div class="card-body">
                    <h5 class="card-title">Jenis Pelanggan</h5>
                    <p class="card-text fs-4"><?= $stat_jenis_pelanggan['total'] ?></p>
                    <a href="<?= BASE_URL ?>jenis_pelanggan/read.php" class="text-white text-decoration-none btn btn-outline-light btn-sm mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm card-custom">
                <div class="card-body">
                    <h5 class="card-title">Jenis Air Minum</h5>
                    <p class="card-text fs-4"><?= $stat_air_minum['total'] ?></p>
                    <a href="<?= BASE_URL ?>jenis_air_minum/read.php" class="text-dark text-decoration-none btn btn-outline-light btn-sm mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-dark shadow-sm card-custom">
                <div class="card-body">
                    <h5 class="card-title">Kurir Aktif</h5>
                    <p class="card-text fs-4"><?= $stat_kurir['total'] ?></p>
                    <a href="<?= BASE_URL ?>kurir/read.php" class="text-dark text-decoration-none btn btn-outline-light btn-sm mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Data Terbaru -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <strong>Pelanggan Terbaru</strong>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php
                        $result = $conn->query("SELECT nama FROM pelanggan ORDER BY id_pelanggan DESC LIMIT 5");
                        while ($row = $result->fetch_assoc()):
                        ?>
                            <li class="list-group-item"><?= htmlspecialchars($row['nama']) ?></li>
                        <?php endwhile; ?>
                        <?php if ($result->num_rows == 0): ?>
                            <li class="list-group-item text-muted">Tidak ada data</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <strong>Produk Terlaris</strong>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php
                        // Contoh statis jika belum punya tabel pemesanan
                        $produk_terlaris = ['Air Galon 19L', 'Air Mineral 5L', 'Air Isi Ulang'];
                        foreach ($produk_terlaris as $produk):
                        ?>
                            <li class="list-group-item"><?= $produk ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Navigasi Cepat -->
    <div class="mt-4 text-center">
        <h5>Akses Cepat</h5>
        <div class="btn-group mt-2" role="group">
            <a href="<?= BASE_URL ?>pelanggan/read.php" class="btn btn-outline-primary me-2"><i class="fas fa-users"></i> Pelanggan</a>
            <a href="<?= BASE_URL ?>air_minum/read.php" class="btn btn-outline-success me-2"><i class="fas fa-water"></i> Air Minum</a>
            <a href="<?= BASE_URL ?>kurir/read.php" class="btn btn-outline-danger me-2"><i class="fas fa-truck"></i> Kurir</a>
            <a href="<?= BASE_URL ?>jenis_pelanggan/read.php" class="btn btn-outline-secondary"><i class="fas fa-list"></i> Jenis Pelanggan</a>
        </div>
    </div>
     
     
</div>
<!-- Tambahkan ini di bagian akhir dashboard.php -->
<canvas id="myChart" width="400" height="200"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js "></script>
<script>
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pelanggan', 'Jenis Pelanggan', 'Air Minum', 'Kurir'],
            datasets: [{
                label: 'Jumlah Data',
                data: [
                    <?= $stat_pelanggan['total'] ?? 0 ?>,
                    <?= $stat_jenis_pelanggan['total'] ?? 0 ?>,
                    <?= $stat_air_minum['total'] ?? 0 ?>,
                    <?= $stat_kurir['total'] ?? 0 ?>
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>