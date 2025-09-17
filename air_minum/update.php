<!-- air_minum/update.php -->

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
$sql = "SELECT am.*, jam.nama_jenis 
        FROM air_minum am 
        JOIN jenis_air_minum jam ON am.id_jenis_air = jam.id_jenis_air 
        WHERE am.id_air = ?";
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
    <h2 class="text-center mb-4">Edit Air Minum</h2>

    <!-- Form Edit Data -->
    <form action="update_process.php" method="POST">
        <input type="hidden" name="id_air" value="<?= $row['id_air']; ?>">
        <div class="mb-3">
            <label for="id_jenis_air" class="form-label">Jenis Air</label>
            <select class="form-select" id="id_jenis_air" name="id_jenis_air" required>
                <option value="">Pilih Jenis Air</option>
                <?php
                // Ambil data dari tabel jenis_air_minum
                $sql_jenis = "SELECT * FROM jenis_air_minum";
                $result_jenis = $conn->query($sql_jenis);

                if ($result_jenis->num_rows > 0) {
                    while ($row_jenis = $result_jenis->fetch_assoc()) {
                        $selected = ($row_jenis['id_jenis_air'] == $row['id_jenis_air']) ? 'selected' : '';
                        echo '<option value="' . $row_jenis['id_jenis_air'] . '" ' . $selected . '>' . htmlspecialchars($row_jenis['nama_jenis']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($row['nama_produk']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" step="0.01" class="form-control" id="harga" name="harga" value="<?= $row['harga']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" value="<?= $row['stok']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>