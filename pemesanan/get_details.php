<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    echo '<div class="alert alert-danger">Akses ditolak.</div>';
    exit();
}

include '../config.php';

$id = $_GET['id'] ?? null;

// Ambil informasi pesanan
$sql_pesanan = "SELECT p.id_pemesanan, pl.nama AS nama_pelanggan 
                FROM pemesanan p
                JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                WHERE p.id_pemesanan = ?";
$stmt_pesanan = $conn->prepare($sql_pesanan);
$stmt_pesanan->bind_param("i", $id);
$stmt_pesanan->execute();
$pesanan = $stmt_pesanan->get_result()->fetch_assoc();

// Ambil detail pesanan
$sql_detail = "SELECT dp.jumlah, am.nama_produk, am.harga, dp.subtotal
               FROM detail_pesanan dp
               JOIN air_minum am ON dp.id_air = am.id_air
               WHERE dp.id_pemesanan = ?";
$stmt_detail = $conn->prepare($sql_detail);
$stmt_detail->bind_param("i", $id);
$stmt_detail->execute();
$details = $stmt_detail->get_result();
?>

<h4>Pesanan #<?= htmlspecialchars($pesanan['id_pemesanan']) ?></h4>
<p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan']) ?></p>

<table class="table table-bordered">
    <thead class="table-secondary">
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($details->num_rows > 0): ?>
            <?php while ($detail = $details->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($detail['nama_produk']) ?></td>
                    <td><?= htmlspecialchars($detail['jumlah']) ?></td>
                    <td>Rp<?= number_format($detail['harga'], 0, ',', '.') ?></td>
                    <td>Rp<?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">Tidak ada detail pesanan.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>