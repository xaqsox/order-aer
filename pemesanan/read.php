<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';
include '../includes/header.php';

// Query untuk mengambil data pesanan
$sql = "SELECT p.id_pemesanan, pl.nama AS nama_pelanggan, p.tanggal_pesan, p.status 
        FROM pemesanan p
        JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan";
$result = $conn->query($sql);
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Pemesanan</h4>
                <a href="<?= BASE_URL ?>pemesanan/create.php" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pesanan
                </a>
            </div>
        </div>

        <div class="card-body">
            <!-- Notifikasi -->
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
            <?php endif; ?>

            <!-- Tabel Pemesanan -->
            <table id="tablePemesanan" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()):
                            // Menentukan warna badge berdasarkan status
                            $status_color = match ($row['status']) {
                                'pending' => 'warning',
                                'diproses' => 'info',
                                'siap_dikirim' => 'success',
                                default => 'secondary'
                            };
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id_pemesanan']) ?></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pesan']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $status_color ?>">
                                        <?= ucfirst(htmlspecialchars($row['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <!-- Tombol Edit Status -->
                                    <button type="button" class="btn btn-warning btn-sm me-1 edit-status" data-id="<?= $row['id_pemesanan'] ?>" title="Edit Status">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <a href="<?= BASE_URL ?>pemesanan/delete.php?id=<?= $row['id_pemesanan'] ?>" class="btn btn-danger btn-sm me-1" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>

                                    <!-- Tombol Detail (Modal) -->
                                    <button type="button" class="btn btn-info btn-sm view-details" data-id="<?= $row['id_pemesanan'] ?>" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal untuk Detail Pesanan -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Detail akan dimuat secara dinamis di sini -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- DataTables & Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js "></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js "></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.bootstrap5.min.js "></script>

<!-- Script Interaksi -->
<script>
$(document).ready(function () {
    // Inisialisasi DataTables
    $('#tablePemesanan').DataTable({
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

    // Event handler untuk tombol detail
    $('.view-details').click(function () {
        const id = $(this).data('id');

        $.ajax({
            url: 'get_details.php?id=' + id,
            method: 'GET',
            success: function (response) {
                $('#modal-body').html(response);
                $('#detailModal').modal('show');
            },
            error: function () {
                alert('Gagal memuat detail pesanan.');
            }
        });
    });

    // Event handler untuk tombol edit status
    $('.edit-status').click(function () {
        const id = $(this).data('id');
        const currentStatus = $(this).closest('tr').find('.badge').text().toLowerCase();

        const newStatus = prompt("Ubah status (pending / diproses / siap_dikirim)", currentStatus);

        if (newStatus === null) return;

        const validStatus = ['pending', 'diproses', 'siap_dikirim'];
        if (!validStatus.includes(newStatus)) {
            alert("Status tidak valid.");
            return;
        }

        $.ajax({
            url: 'update_status.php',
            method: 'POST',
            data: { id_pemesanan: id, new_status: newStatus },
            success: function (response) {
                const result = JSON.parse(response);
                if (result.success) {
                    alert(result.message);
                    location.reload(); // Muat ulang halaman setelah berhasil
                } else {
                    alert(result.message);
                }
            },
            error: function () {
                alert('Gagal menghubungi server.');
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>