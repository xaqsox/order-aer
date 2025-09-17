<!-- air_minum/create_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_jenis_air = $_POST['id_jenis_air'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Validasi input
    if (empty($id_jenis_air) || empty($nama_produk) || empty($harga) || empty($stok)) {
        echo '<script>alert("Semua field harus diisi."); window.history.back();</script>';
        exit();
    }

    // Simpan data ke database
    $sql = "INSERT INTO air_minum (id_jenis_air, nama_produk, harga, stok) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isdi", $id_jenis_air, $nama_produk, $harga, $stok);

    if ($stmt->execute()) {
        echo '<script>alert("Air minum berhasil ditambahkan."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: create.php");
    exit();
}
?>