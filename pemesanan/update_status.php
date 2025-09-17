<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';

// Ambil data dari POST
$id_pemesanan = $_POST['id_pemesanan'];
$new_status = $_POST['new_status'];

// Validasi input
if (empty($id_pemesanan) || empty($new_status)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
    exit();
}

// Update status pesanan
$sql = "UPDATE pemesanan SET status = ? WHERE id_pemesanan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $new_status, $id_pemesanan);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Status berhasil diperbarui.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status: ' . $stmt->error]);
}
?>