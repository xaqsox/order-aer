<!-- jenis_air_minum/update.php -->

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
$sql = "SELECT * FROM jenis_air_minum WHERE id_jenis_air = ?";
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
    <h2 class="text-center mb-4">Edit Jenis Air Minum</h2>

    <!-- Form Edit Data -->
    <form action="update_process.php" method="POST">
        <input type="hidden" name="id_jenis_air" value="<?= $row['id_jenis_air']; ?>">
        <div class="mb-3">
            <label for="nama_jenis" class="form-label">Nama Jenis Air Minum</label>
            <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" value="<?= htmlspecialchars($row['nama_jenis']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>