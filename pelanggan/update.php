<!-- pelanggan/update.php -->

<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include_once dirname(__DIR__) . '/config.php';

// Ambil ID dari parameter URL
$id = $_GET['id'];

// Pastikan ID valid
if (!is_numeric($id)) {
    echo '<script>alert("ID tidak valid."); window.location.href="read.php";</script>';
    exit();
}

// Ambil data dari database
$sql = "SELECT pl.*, jpl.nama_jenis 
        FROM pelanggan pl 
        JOIN jenis_pelanggan jpl ON pl.id_jenis_pelanggan = jpl.id_jenis_pelanggan 
        WHERE pl.id_pelanggan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo '<script>alert("Data tidak ditemukan."); window.location.href="read.php";</script>';
    exit();
}

$row = $result->fetch_assoc();
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Pelanggan</h2>

    <!-- Form Edit Data -->
    <form action="update_process.php" method="POST">
        <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
        <div class="mb-3">
            <label for="id_jenis_pelanggan" class="form-label">Jenis Pelanggan</label>
            <select class="form-select" id="id_jenis_pelanggan" name="id_jenis_pelanggan" required>
                <option value="">Pilih Jenis Pelanggan</option>
                <?php
                // Ambil data dari tabel jenis_pelanggan
                $sql_jenis = "SELECT * FROM jenis_pelanggan";
                $result_jenis = $conn->query($sql_jenis);

                if ($result_jenis->num_rows > 0) {
                    while ($row_jenis = $result_jenis->fetch_assoc()) {
                        $selected = ($row_jenis['id_jenis_pelanggan'] == $row['id_jenis_pelanggan']) ? 'selected' : '';
                        echo '<option value="' . $row_jenis['id_jenis_pelanggan'] . '" ' . $selected . '>' . htmlspecialchars($row_jenis['nama_jenis']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($row['alamat']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="telepon" class="form-label">No. Telepon</label>
            <input type="text" class="form-control" id="telepon" name="telepon" value="<?= htmlspecialchars($row['telepon']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>