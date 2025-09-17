<!-- kurir/create.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Tambah Kurir</h2>

    <!-- Form Tambah Data -->
    <form action="create_process.php" method="POST">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="kendaraan" class="form-label">Kendaraan</label>
            <input type="text" class="form-control" id="kendaraan" name="kendaraan" required>
        </div>
        <div class="mb-3">
            <label for="plat_nomor" class="form-label">Plat Nomor</label>
            <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>