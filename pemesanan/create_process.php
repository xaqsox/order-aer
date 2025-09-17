<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';

// Ambil data dari POST
$id_pelanggan = $_POST['id_pelanggan'];
$produk = $_POST['produk'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

// Validasi input
if (empty($id_pelanggan) || empty($produk)) {
    echo '<script>alert("Isi semua field."); window.history.back();</script>';
    exit();
}

// Mulai transaksi
$conn->begin_transaction();

try {
    // Simpan ke tabel pemesanan
    $stmt_pesan = $conn->prepare("INSERT INTO pemesanan (id_pelanggan, tanggal_pesan, status) VALUES (?, NOW(), 'pending')");
    $stmt_pesan->bind_param("i", $id_pelanggan);
    $stmt_pesan->execute();
    $id_pemesanan = $conn->insert_id;

    // Simpan detail pesanan
    $stmt_detail = $conn->prepare("INSERT INTO detail_pesanan (id_pemesanan, id_air, jumlah, subtotal) VALUES (?, ?, ?, ?)");

    foreach ($produk as $key => $id_air) {
        if (empty($id_air) || empty($jumlah[$key])) continue;

        // Ambil harga produk
        $result = $conn->query("SELECT harga FROM air_minum WHERE id_air = $id_air");
        $price = $result->fetch_assoc()['harga'];

        $subtotal = $jumlah[$key] * $price;

        $stmt_detail->bind_param("iiid", $id_pemesanan, $id_air, $jumlah[$key], $subtotal);
        $stmt_detail->execute();
    }

    $conn->commit();

    echo '<script>alert("Pesanan berhasil dibuat!"); window.location.href = "read.php";</script>';

} catch (Exception $e) {
    $conn->rollback();
    echo '<script>alert("Gagal menyimpan pesanan: ' . $e->getMessage() . '"); window.history.back();</script>';
}
?>