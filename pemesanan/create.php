<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

include '../config.php';

// Ambil data pelanggan
$customers = $conn->query("SELECT id_pelanggan, nama FROM pelanggan");

// Ambil data air minum
$products = $conn->query("SELECT id_air, nama_produk, harga FROM air_minum");
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h2>Tambah Pesanan</h2>

    <form action="create_process.php" method="POST">
        <!-- Informasi Pelanggan -->
        <div class="mb-3">
            <label for="id_pelanggan" class="form-label">Pilih Pelanggan</label>
            <select name="id_pelanggan" id="id_pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php while ($cust = $customers->fetch_assoc()): ?>
                    <option value="<?= $cust['id_pelanggan'] ?>"><?= htmlspecialchars($cust['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Daftar Produk -->
        <div id="product-list">
            <div class="row mb-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Produk</label>
                    <select name="produk[]" class="form-control product-select" required>
                        <option value="">-- Pilih Air Minum --</option>
                        <?php
                        $products->data_seek(0); // Reset pointer query
                        while ($prod = $products->fetch_assoc()):
                        ?>
                            <option value="<?= $prod['id_air'] ?>" data-price="<?= $prod['harga'] ?>">
                                <?= htmlspecialchars($prod['nama_produk']) ?> - Rp<?= number_format($prod['harga'], 0, ',', '.') ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah[]" class="form-control quantity-input" min="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-success add-more"><i class="fas fa-plus"></i> Tambah</button>
                </div>
            </div>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
        <a href="read.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<!-- Script untuk tambah form dinamis -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js "></script>
<script>
$(document).ready(function () {
    let productCounter = 1;

    // Fungsi untuk membuat baris produk baru
    function createProductRow() {
        const productSelect = $('#product-list .row:first-child .product-select').html();
        const newProductRow = `
            <div class="row mb-3 align-items-end product-row">
                <div class="col-md-4">
                    <select name="produk[]" class="form-control product-select" required>
                        <option value="">-- Pilih Air Minum --</option>
                        ${productSelect}
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="jumlah[]" class="form-control quantity-input" min="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove"><i class="fas fa-trash"></i> Hapus</button>
                </div>
            </div>`;
        return newProductRow;
    }

    // Event handler untuk tombol "Tambah"
    $('.add-more').click(function () {
        if (productCounter >= 10) { // Batas maksimum 10 produk
            alert('Anda telah mencapai batas maksimum produk.');
            return;
        }
        $('#product-list').append(createProductRow());
        productCounter++;
    });

    // Event handler untuk tombol "Hapus"
    $(document).on('click', '.remove', function () {
        if (productCounter <= 1) { // Jangan hapus baris pertama
            alert('Minimal satu produk harus ada.');
            return;
        }
        $(this).closest('.product-row').remove();
        productCounter--;
    });
});
</script>

<?php include '../includes/footer.php'; ?>