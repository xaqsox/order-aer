<?php
// config.php

// Definisikan Base URL agar semua link relatif bisa diakses dengan benar
define('BASE_URL', 'http://localhost/pemesanan-air/');

// Konfigurasi Database
$host = "localhost";
$username = "root"; // Ganti sesuai konfigurasi Anda
$password = "";     // Ganti sesuai konfigurasi Anda
$database = "pemesanan_air"; // Nama database

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>