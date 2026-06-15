<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Portal Peta Potensi Investasi Daerah Lampung Selatan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Montserrat from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="datakoordinat.php"></script>
</head>

<body>
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loading-wrapper">
            <div class="circle green"></div>
            <div class="circle blue"></div>
            <div class="circle green"></div>
            <div class="circle blue"></div>
        </div>
        <p class="loading-text">Memuat Halaman...</p>
    </div>

    <!-- Top Bar with Social Icons and Login -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="#"><img src="<?php echo base_url() ?>assets_new/logo.png" alt="DPMPTSP" height="32" class="me-3"></a>
                <div class="me-3 text-white fw-bold custom-font font-montserrat">Potensi Lampung Selatan</div>
            </div>
            <div class="d-flex align-items-center font-montserrat">
                <a class="me-3 text-white fw-bold custom-font nav-link" href="#">Kontak</a>
                <a class="btn btn-light btn-sm fw-bold custom-font hover-blue-btn" href="<?= base_url() ?>auth" role="button">Login</a>
            </div>
        </div>
    </div>
    <!-- batas topbar -->