<!-- pelanggan/create.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Tambah Pelanggan</h2>

    <!-- Form Tambah Data -->
    <form action="create_process.php" method="POST">
        <div class="mb-3">
            <label for="id_jenis_pelanggan" class="form-label">Jenis Pelanggan</label>
            <select class="form-select" id="id_jenis_pelanggan" name="id_jenis_pelanggan" required>
                <option value="">Pilih Jenis Pelanggan</option>
                <?php
                // Ambil data dari tabel jenis_pelanggan
                $sql = "SELECT * FROM jenis_pelanggan";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row['id_jenis_pelanggan'] . '">' . htmlspecialchars($row['nama_jenis']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="telepon" class="form-label">No. Telepon</label>
            <input type="text" class="form-control" id="telepon" name="telepon" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>