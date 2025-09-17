<!-- jenis_pelanggan/create.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';
include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Tambah Jenis Pelanggan</h2>

    <!-- Form Tambah Data -->
    <form action="create_process.php" method="POST">
        <div class="mb-3">
            <label for="nama_jenis" class="form-label">Nama Jenis Pelanggan</label>
            <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>