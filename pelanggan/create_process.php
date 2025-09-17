<!-- pelanggan/create_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_jenis_pelanggan = $_POST['id_jenis_pelanggan'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    // Validasi input
    if (empty($id_jenis_pelanggan) || empty($nama) || empty($alamat) || empty($telepon)) {
        echo '<script>alert("Semua field harus diisi."); window.history.back();</script>';
        exit();
    }

    // Simpan data ke database
    $sql = "INSERT INTO pelanggan (id_jenis_pelanggan, nama, alamat, telepon) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $id_jenis_pelanggan, $nama, $alamat, $telepon);

    if ($stmt->execute()) {
        echo '<script>alert("Pelanggan berhasil ditambahkan."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: create.php");
    exit();
}
?>