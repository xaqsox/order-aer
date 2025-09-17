// assets/js/script.js

// Konfirmasi hapus data
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(message);
}

// Contoh penggunaan:
// <a href="delete.php?id=1" onclick="return confirmDelete()">Hapus</a>