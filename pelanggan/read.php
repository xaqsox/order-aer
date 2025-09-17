<!-- pelanggan/read.php -->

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
    <div class="card">
        <div class="card-header bg-danger text-white">
            <div class="d-flex justify-content-between align-items-center">
              <h4 class="mb-0">Data Pelanggan<h4>
               <h4 class="mb-0"><a href="create.php" class="btn btn-danger">Tambah Data</a></h4>
           </div>
       </div>
       <div class="card-body">
           <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

    <!-- Tabel Pelanggan -->
    <table id="tablePelanggan" class="table table-striped table-borderless" style="width:100%">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Jenis Pelanggan</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query untuk mengambil data dari tabel pelanggan dengan join ke jenis_pelanggan
            $sql = "SELECT pl.id_pelanggan, jpl.nama_jenis, pl.nama, pl.alamat, pl.telepon 
                    FROM pelanggan pl 
                    JOIN jenis_pelanggan jpl ON pl.id_jenis_pelanggan = jpl.id_jenis_pelanggan";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $row['id_pelanggan'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['nama_jenis']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['alamat']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['telepon']) . '</td>';
                    echo '<td>';
                    echo '<a href="update.php?id=' . $row['id_pelanggan'] . '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>';
                    echo ' ';
                    echo '<a href="delete.php?id=' . $row['id_pelanggan'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
                    echo '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js "></script>
<script src="https://cdn.datatables.net/2.0.5/js/dataTables.min.js"></script> 
<script src="https://cdn.datatables.net/2.0.5/js/dataTables.bootstrap5.min.js"></script> 


<script>
    $(document).ready(function () {
        $('#tablePelanggan').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan.",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data tersedia",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>