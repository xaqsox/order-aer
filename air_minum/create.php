<!-- air_minum/create.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';
include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Tambah Air Minum</h2>

    <!-- Form Tambah Data -->
    <form action="create_process.php" method="POST">
        <div class="mb-3">
            <label for="id_jenis_air" class="form-label">Jenis Air</label>
            <select class="form-select" id="id_jenis_air" name="id_jenis_air" required>
                <option value="">Pilih Jenis Air</option>
                <?php
                // Ambil data dari tabel jenis_air_minum
                $sql = "SELECT * FROM jenis_air_minum";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row['id_jenis_air'] . '">' . htmlspecialchars($row['nama_jenis']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" step="0.01" class="form-control" id="harga" name="harga" required>
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>