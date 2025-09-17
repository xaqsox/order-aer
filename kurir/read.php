<!-- kurir/read.php -->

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
              <h4 class="mb-0">Kurir<h4>
               <h4 class="mb-0"><a href="create.php" class="btn btn-danger">Tambah Data</a></h4>
           </div>
       </div>
       <div class="card-body">
           <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>


    <!-- Tabel Kurir -->
    <table id="tableKurir" class="table table-striped table-borderless" style="width:100%">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kendaraan</th>
                <th>Plat Nomor</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query untuk mengambil data dari tabel kurir
            $sql = "SELECT * FROM kurir";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $row['id_kurir'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['kendaraan']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['plat_nomor']) . '</td>';
                    echo '<td>';
                    echo '<a href="update.php?id=' . $row['id_kurir'] . '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>';
                    echo ' ';
                    echo '<a href="delete.php?id=' . $row['id_kurir'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
                    echo '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>';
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
        $('#tableKurir').DataTable({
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