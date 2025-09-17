<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pemesanan = $_POST['id_pemesanan'];
    $id_pelanggan = $_POST['id_pelanggan'];

    // Validasi input
    if (empty($id_pelanggan)) {
        echo '<script>alert("Semua field harus diisi."); window.history.back();</script>';
        exit();
    }

    // Update data di database
    $sql = "UPDATE pemesanan SET id_pelanggan = ?, tanggal_pesan = NOW() WHERE id_pemesanan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_pelanggan, $id_pemesanan);

    if ($stmt->execute()) {
        echo '<script>alert("Pesanan berhasil diperbarui."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal memperbarui data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: update.php");
    exit();
}
?>