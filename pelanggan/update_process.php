<!-- pelanggan/update_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_jenis_pelanggan = $_POST['id_jenis_pelanggan'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    // Validasi input
    if (empty($id_jenis_pelanggan) || empty($nama) || empty($alamat) || empty($telepon)) {
        echo '<script>alert("Semua field harus diisi."); window.history.back();</script>';
        exit();
    }

    // Update data di database
    $sql = "UPDATE pelanggan SET id_jenis_pelanggan = ?, nama = ?, alamat = ?, telepon = ? WHERE id_pelanggan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $id_jenis_pelanggan, $nama, $alamat, $telepon, $id_pelanggan);

    if ($stmt->execute()) {
        echo '<script>alert("Pelanggan berhasil diperbarui."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal memperbarui data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: update.php");
    exit();
}
?>