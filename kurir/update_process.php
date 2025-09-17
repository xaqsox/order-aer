<!-- kurir/update_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';
// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kurir = $_POST['id_kurir'];
    $nama = $_POST['nama'];
    $kendaraan = $_POST['kendaraan'];
    $plat_nomor = $_POST['plat_nomor'];

    // Validasi input
    if (empty($nama) || empty($kendaraan) || empty($plat_nomor)) {
        echo '<script>alert("Semua field harus diisi."); window.history.back();</script>';
        exit();
    }

    // Update data di database
    $sql = "UPDATE kurir SET nama = ?, kendaraan = ?, plat_nomor = ? WHERE id_kurir = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nama, $kendaraan, $plat_nomor, $id_kurir);

    if ($stmt->execute()) {
        echo '<script>alert("Kurir berhasil diperbarui."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal memperbarui data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: update.php");
    exit();
}
?>