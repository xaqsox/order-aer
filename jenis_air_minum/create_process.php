<!-- jenis_air_minum/create_process.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Periksa apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_jenis = $_POST['nama_jenis'];

    // Validasi input
    if (empty($nama_jenis)) {
        echo '<script>alert("Nama jenis air minum tidak boleh kosong."); window.history.back();</script>';
        exit();
    }

    // Simpan data ke database
    $sql = "INSERT INTO jenis_air_minum (nama_jenis) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nama_jenis);

    if ($stmt->execute()) {
        echo '<script>alert("Jenis air minum berhasil ditambahkan."); window.location.href="read.php";</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data: ' . $stmt->error . '"); window.history.back();</script>';
    }

    $stmt->close();
} else {
    header("Location: create.php");
    exit();
}
?>