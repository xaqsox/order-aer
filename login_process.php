<?php
// login_process.php

session_start();

include_once 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Ganti nama tabel dari user menjadi pengguna
$sql = "SELECT * FROM pengguna WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verifikasi password jika menggunakan password_hash()
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id_pengguna']; // Sesuaikan nama kolom id
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    }
}

// Jika tidak cocok
header("Location: index.php?error=1");
exit();
?>