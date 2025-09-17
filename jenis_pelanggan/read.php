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
              <h4 class="mb-0">Jenis Pelanggan<h4>
               <h4 class="mb-0"><a href="create.php" class="btn btn-danger">Tambah Jenis</a></h4>
           </div>
       </div>
       <div class="card-body">
           <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

    <!-- Card Tabel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table id="tJp" class="table table-striped table-borderless" style="width:100%">
                <thead class="table-danger">
                    <tr>
                        <th>ID</th>
                        <th>Nama Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM jenis_pelanggan";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $row['id_jenis_pelanggan'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['nama_jenis']) . '</td>';
                            echo '<td class="text-center">';
                            echo '<a href="update.php?id=' . $row['id_jenis_pelanggan'] . '" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>';
                            echo '<a href="delete.php?id=' . $row['id_jenis_pelanggan'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="3" class="text-center">Tidak ada data.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js "></script>
<script src="https://cdn.datatables.net/2.0.5/js/dataTables.min.js"></script> 
<script src="https://cdn.datatables.net/2.0.5/js/dataTables.bootstrap5.min.js"></script> 

<!-- Inisialisasi DataTables -->
<script>
    $(document).ready(function () {
        $('#tJp').DataTable({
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