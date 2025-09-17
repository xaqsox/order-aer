<!-- kurir/update.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Ambil ID dari parameter URL
$id = $_GET['id'];

// Pastikan ID valid
if (!is_numeric($id)) {
    echo '<script>alert("ID tidak valid."); window.location.href="read.php";</script>';
    exit();
}

// Ambil data dari database
$sql = "SELECT * FROM kurir WHERE id_kurir = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo '<script>alert("Data tidak ditemukan."); window.location.href="read.php";</script>';
    exit();
}

$row = $result->fetch_assoc();
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Kurir</h2>

    <!-- Form Edit Data -->
    <form action="update_process.php" method="POST">
        <input type="hidden" name="id_kurir" value="<?= $row['id_kurir']; ?>">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="kendaraan" class="form-label">Kendaraan</label>
            <input type="text" class="form-control" id="kendaraan" name="kendaraan" value="<?= htmlspecialchars($row['kendaraan']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="plat_nomor" class="form-label">Plat Nomor</label>
            <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" value="<?= htmlspecialchars($row['plat_nomor']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>