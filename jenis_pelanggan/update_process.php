<!-- jenis_pelanggan/update_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_jenis_pelanggan'];
    $nama_jenis = $_POST['nama_jenis'];

    // Validasi input
    if (empty($nama_jenis)) {
        echo '<script>alert("Nama jenis pelanggan tidak boleh kosong."); window.history.back();</script>';
        exit();
    }

    // Update data di database
    $sql = "UPDATE jenis_pelanggan SET nama_jenis = ? WHERE id_jenis_pelanggan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nama_jenis, $id);

    if ($stmt->execute()) {
        echo '<script>alert("Jenis pelanggan berhasil diperbarui."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal memperbarui data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: update.php");
    exit();
}
?>