<!-- jenis_pelanggan/delete.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';

// Ambil ID dari parameter URL
$id = $_GET['id'];

// Pastikan ID valid
if (!is_numeric($id)) {
    echo '<script>alert("ID tidak valid."); window.location.href="read.php";</script>';
    exit();
}

// Hapus data dari database
$sql = "DELETE FROM jenis_pelanggan WHERE id_jenis_pelanggan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo '<script>alert("Jenis pelanggan berhasil dihapus."); window.location.href="read.php";</script>';
} else {
    echo '<script>alert("Gagal menghapus data: ' . $stmt->error . '"); window.history.back();</script>';
}

$stmt->close();
?>