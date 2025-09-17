<!-- kurir/create_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $kendaraan = $_POST['kendaraan'];
    $plat_nomor = $_POST['plat_nomor'];

    // Validasi input
    if (empty($nama) || empty($kendaraan) || empty($plat_nomor)) {
        echo '<script>alert("Semua field harus diisi."); window.history.back();</script>';
        exit();
    }

    // Simpan data ke database
    $sql = "INSERT INTO kurir (nama, kendaraan, plat_nomor) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama, $kendaraan, $plat_nomor);

    if ($stmt->execute()) {
        echo '<script>alert("Kurir berhasil ditambahkan."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: create.php");
    exit();
}
?>