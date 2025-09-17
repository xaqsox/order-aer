<?php
// includes/header.php


    include_once dirname(__DIR__) . '/config.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Depot Blok Jambu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (Optional untuk ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css ">
    <link href="https://cdn.datatables.net/2.0.5/css/dataTables.bootstrap5.min.css"  rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
  
    <!-- Base URL -->
    <?php if (defined('BASE_URL')): ?>
        <!-- Jika BASE_URL sudah didefinisikan -->
    <?php else: ?>
        <?php define('BASE_URL', 'http://localhost/pemesanan-air/'); ?>
    <?php endif; ?>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL; ?>dashboard.php">Depot Blok Jambu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>jenis_pelanggan/read.php">Jenis Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>jenis_air_minum/read.php">Jenis Air Minum</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>pelanggan/read.php">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>kurir/read.php">Kurir</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>air_minum/read.php">Air Minum</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>pemesanan/read.php">Pemesanan</a></li>
                <?php endif; ?>
                <?php if (isset($_SESSION['role'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>index.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>