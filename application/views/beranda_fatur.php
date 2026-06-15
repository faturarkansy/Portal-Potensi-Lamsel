<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <style>
        /* Style untuk modal table*/
        .modal-content {
            border-radius: 10px;
        }

        .modal-header {
            background-color: #1a4785;
            color: white;
            border-bottom: none;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .modal-title {
            font-weight: bold;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            border-top: none;
            padding: 15px 20px;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .btn-close {
            filter: invert(1);
        }

        body {
            font-family: Arial, sans-serif;
            font-family: 'Montserrat', sans-serif;
        }

        .bupati-section {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }

        .description {
            height: 250px;
            position: relative;
            overflow: hidden;
            border: 1px solid #ccc;
            border-bottom-right-radius: 30px;
        }

        .image-slider {
            display: flex;
            height: 100%;
            transition: transform 0.5s ease-in-out;
        }

        .slide {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            flex-shrink: 0;
        }

        .overlay-text {
            position: absolute;
            z-index: 2;
            color: white;
            font-size: 20px;
            font-weight: bold;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
        }

        .bupati-profile {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .hover-blue-btn:hover {
            background-color: #67a3fd;
            color: white;
        }

        .top-bar {
            background-color: #1a4785;
            color: white;
            padding: 10px 0;
        }

        .social-icons a {
            color: white;
            margin-right: 15px;
            font-size: 18px;
        }

        .hero-section {
            background-image: url('<?= base_url() ?>assets_new/Background.svg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            padding: 75px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-button {
            flex: 1;
            border: none;
            background-color: transparent;
            color: white;
            border-right: 1px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.2s ease, background-color 0.3s ease, font-size 0.2s ease;
            font-size: 14px;
            padding: 10px;
        }


        .menu-button.middle {
            border-left: 1px solid white;
            border-right: 1px solid white;
        }

        .menu-button.last {
            border-left: 1px solid white;
            border-right: none;
        }


        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo {
            max-width: 120px;
            filter: drop-shadow(2px 2px 5px rgba(0, 0, 0, 0.3));
        }

        .nav-tabs {
            background-color: #1a4785;
            border: none;
        }

        .nav-tabs .nav-link {
            color: white;
            border: none;
            border-radius: 0;
            padding: 15px 20px;
        }

        .nav-tabs .nav-link.active {
            background-color: #164178;
            color: white;
            border: none;
        }

        .nav-tabs .nav-link:hover {
            background-color: #164178;
        }

        .map-container {
            height: 300px;
            position: relative;
        }

        .leaflet-control-layers {
            top: 80px;
            /* bebas atur pixel */
            z-index: 1000;
        }

        .growth-container {
            margin-right: 25px;
        }

        .map-sidebar {
            background-color: #1a4785;
            color: white;
            padding: 20px;
            height: 100%;
        }

        .carousel-section {
            background-color: #32a23e;
            padding: 20px 0;
        }

        .carousel-item img {
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }

        .category-label {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 12px;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
            background-color: rgba(0, 0, 0, 0.5);
            height: 40px;
            top: 50%;
            transform: translateY(-50%);
        }

        .carousel-item {
            position: relative;
        }

        .custom-font {
            font-size: 14px;
        }

        .growth-text {
            font-size: 24px;
            font-weight: bold;
        }

        .us-text {
            color: #32a23e;
            font-size: 36px;
            font-weight: bold;
        }

        .footer {
            background-color: #1a4785;
            padding: 20px;
        }

        /* New styles for filter box */
        .filter-box {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            width: 100%;
            max-width: 800px;
        }

        .filter-row {
            display: flex;
            flex-wrap: nowrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .filter-item {
            flex: 1;
            min-width: 0;
        }

        .search-box {
            position: relative;
            flex: 1.5;
        }

        .search-box input {
            padding-left: 30px;
            width: 100%;
        }

        .search-box i {
            position: absolute;
            left: 10px;
            top: 10px;
            color: #6c757d;
        }

        .dropdown-btn {
            width: 100%;
            text-align: left;
            padding: 8px 12px;
            background-color: white;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .dropdown-btn::after {
            float: right;
            margin-top: 7px;
        }

        .btn-cari {
            flex: 0.8;
            white-space: nowrap;
            background-color: #48BA4C;
            /* Warna yang diinginkan */
            color: white;
            /* Teks putih */
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
        }

        .checkbox-container {
            margin-bottom: 10px;
        }

        .map-toggle-container {
            margin-bottom: 10px;
        }

        .zoom-controls {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 10px;
        }

        .zoom-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .map-container {
            display: flex;
            height: 667px;
            position: relative;
        }

        .sidebar-wrapper {
            position: relative;
            z-index: 999;
            width: 458px;
            height: 100%;
            transition: transform 0.3s ease-in-out;
        }

        .map-sidebar {
            background-color: #194795;
            color: white;
            padding: 20px;
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            overflow-y: auto;
            position: relative;
        }

        /* Style untuk judul utama "Sebaran Titik Usaha" */
        .sidebar-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 24px;
            position: absolute;
            left: 79px;
            top: 32px;
            margin: 0;
            padding: 0;
        }

        /* Garis pemisah */
        .map-sidebar hr {
            margin-top: 70px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Container untuk pesan utama */
        .message-container {
            position: absolute;
            top: 120px;
            left: 79px;
            width: calc(100% - 79px - 20px);
        }

        /* Judul pesan "Tidak ada inputan !!" */
        .message-title {
            font-weight: 700;
            font-size: 24px;
            margin-bottom: 8px;
            color: white;
        }

        /* Deskripsi pesan */
        .message-description {
            font-weight: 400;
            font-size: 16px;
            color: white;
            margin-top: 10px;
        }

        /* Sidebar toggle button */
        .sidebar-toggle {
            position: absolute;
            right: -50px;
            top: 50%;
            height: 100px;
            width: 50px;
            transform: translateY(-50%);
            background-color: #194795;
            color: white;
            border: none;
            padding: 0;
            border-radius: 0 20px 20px 0;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Sidebar collapsed state */
        .sidebar-wrapper.collapsed {
            transform: translateX(-100%);
        }

        .toggle-icon {
            transition: transform 0.3s;
            width: 55%;
            height: 55%;
        }

        .toggle-icon.rotated {
            transform: rotate(180deg);
        }

        .map-content {
            flex-grow: 1;
            height: 100%;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .map-content h3 {
            margin: 0;
        }

        /* Button Sorting */
        .kecamatan-cari {
            background-color: #194795;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: bold;
            z-index: 100;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .sorting-sektor {
            z-index: 999;
            top: 10px;
            right: 10px;
            position: absolute;
            display: flex;
            gap: 10px;
        }

        .sorting-sektor select {
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
            appearance: none;
            /* hilangkan default panah */
            background-color: white;
            font-size: 16px;
        }

        #kecamatan-cari {
            background-color: #48BA4C;
            position: absolute;
            color: white;
            padding: 5px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #kelurahan-dropdown {
            background-color: white;
            padding: 5px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;

        }

        /* Kecamatan Dropdown  */
        .kecamatan-dropdown {
            width: 120px;
            background-color: white;
            padding: 5px 15px;
            justify-items: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            user-select: none;
            transition: height 0.3s ease;
            position: relative;
            font-weight: bold
        }

        .kecamatan-button:hover {
            background-color: #143a7a;
        }

        .kecamatan-dropdown::after {
            position: absolute;
            right: 16px;
            top: 12px;
            font-size: 12px;
            pointer-events: none;
            font-weight: bold
        }

        .kecamatan-list {
            padding: 5px 5px;
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            max-height: 150px;
            overflow-y: auto;
            width: 100%;
            background-color: white;
            border: 1px solid #ccc;
            z-index: 999;
            border-radius: 0 0 5px 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .kecamatan-list div {
            padding: 3px 5px;
            cursor: pointer;
        }

        .kecamatan-list div:hover {
            background-color: #f0f0f0;
        }

        /* Kelurahan Dropdown  */
        .kelurahan-dropdown {
            width: 120px;
            background-color: white;
            padding: 5px 15px;
            justify-items: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            user-select: none;
            transition: height 0.3s ease;
            position: relative;
            font-weight: bold
        }

        .kelurahan-button:hover {
            background-color: #143a7a;
        }

        .kelurahan-dropdown::after {
            position: absolute;
            right: 16px;
            top: 12px;
            font-size: 12px;
            pointer-events: none;
            font-weight: bold
        }

        .kelurahan-list {
            padding: 5px 5px;
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            max-height: 150px;
            overflow-y: auto;
            width: 100%;
            background-color: white;
            border: 1px solid #ccc;
            z-index: 999;
            border-radius: 0 0 5px 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .kelurahan-list div {
            padding: 3px 5px;
            cursor: pointer;
        }

        .kelurahan-list div:hover {
            background-color: #f0f0f0;
        }

        /* Tombol Cari untuk Sorting */
        #cari-button {
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            padding: 5px 16px;
            cursor: pointer;
        }

        /* Style untuk daftar sektor */
        .sectors-list {
            position: absolute;
            top: 120px;
            left: 79px;
            width: calc(100% - 79px - 20px);
            color: white;
            display: none;
        }

        /* Perbaikan styling untuk radio button dan teks */
        .sector-item {
            margin-bottom: 15px;
            font-size: 16px;
            line-height: 1.4;
            display: flex;
            align-items: center;
            /* Mengubah dari flex-start ke center */
        }

        .sector-radio {
            margin-right: 10px;
            /* margin-top dihapus karena sudah menggunakan align-items: center */
            transform: scale(1.2);
            /* Memperbesar sedikit radio button */
        }

        .sector-label {
            flex: 1;
            padding-top: 2px;
            /* Sedikit penyesuaian vertikal */
        }

        .custom-marker {
            width: 50px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: transparent;
        }

        .custom-marker img {
            width: 65%;
            height: 65%;
            object-fit: contain;
        }
        
        /* Caraousel*/
        .carousel-container {
            background-color: #28B22D;
            /* hijau muda */
            width: 100vw;
            border-radius: 0;
            /* hilangkan radius biar fullscreen */
            padding: 0;
            overflow: hidden;
        }

        .carousel .row {
            width: 100%;
            padding: 40px 40px;
            /* opsional biar isi gak nempel banget ke tepi */
        }

        .carousel img {
            height: 80vh;
            /* gambar tinggi hampir penuh layar */
            object-fit: cover;
            border-radius: 12px;
        }

        .carousel-item {
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
        }

        .carousel-item.active {
            opacity: 1;
            transition: opacity 1s ease-in-out;
        }


        @keyframes fadeInRight {
            0% {
                opacity: 0;
                transform: translateX(100px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeOutLeft {
            0% {
                opacity: 1;
                transform: translateX(0);
            }

            100% {
                opacity: 0;
                transform: translateX(-100px);
            }
        }

        .fade-in-seq {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .category-label2 {
            position: absolute;
            top: 8px;
            left: 8px;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 3px 8px;
            border-radius: 15px;
            font-size: 12px;
            display: flex;
            align-items: center;
            z-index: 10;
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.1);
        }

        .category-label2 a {
            color: #000 !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            font-size: 12px;
        }

        .category-label2 span {
            font-size: 10px;
            margin-left: 4px;
        }

        .category-label2 img {
            width: 16px !important;
            height: 16px !important;
            margin-left: 6px;
            /* pindah ke kanan teks */
            margin-right: 0;
        }

        .carousel-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .carousel-control-custom {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: white;
            border: 2px solid #28a745;
            color: #28a745;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 20;
            transition: all 0.7s ease;
        }

        .carousel-control-custom:hover {
            background-color: #28a745;
            color: white;
        }

        .carousel-control-custom.prev {
            left: 10px;
        }

        .carousel-control-custom.next {
            right: 10px;
        }

        .carousel-inner .carousel-item>.row {
            display: flex;
            justify-content: center;
            /* Tengah secara horizontal */
            flex-wrap: nowrap;
            /* Agar item tetap dalam satu baris */
            gap: 1rem;
            margin: 0 auto;
        }

        .carousel img {
            object-fit: cover;
            height: 200px;
            max-width: 100%;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .col-md-3 {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        @media (max-width: 576px) {
            .col-md-3 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        /* Batas Caraousel*/
        
    </style>
</head>

<body>
    <!-- Top Bar with Social Icons and Login -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="#"><img src="<?php echo base_url() ?>assets_new/logo.png" alt="DPMPTSP" height="32" class="me-3"></a>
                <div class="me-3 text-white fw-bold custom-font font-montserrat">Potensi Lampung Selatan</div>
            </div>
            <div class="d-flex align-items-center font-montserrat">
                <div class="me-3 text-white fw-bold custom-font">Beranda</div>
                <div class="me-3 text-white fw-bold custom-font">Berita</div>
                <div class="me-3 text-white fw-bold custom-font">Kontak</div>
                <div class="btn btn-light btn-sm fw-bold custom-font hover-blue-btn" onclick="handleLogin()">Login</div>
            </div>
        </div>
    </div>

    <!-- Hero Section with Logo and Title -->
    <div class="hero-section top-bar">
        <div class="top-bar"></div>
        <div class="container">
            <div class="row g-0">
                <div class="col-md-4"></div>
                <div class="col-md-6">
                    <div class="logo-container">
                        <div class="ms-4">
                            <div class="container hero-content font-montserrat">
                                <h4 class="mb-0 fw-bold">PORTAL PETA POTENSI INVESTASI</h4>
                                <h4 class="fw-bold">DAERAH LAMPUNG SELATAN</h4>
                                <p class="mt-4 mb-0 fw-bold custom-font">Selamat Datang</p>
                                <p class="fw-bold custom-font">Cari tau lebih banyak informasi investasi</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-0"></div>
            </div>
        </div>


    </div>

    <!-- Bupati Wabupati Profile & Video Section -->
    <div class="bupati-section">
        <div class="row g-0">
            <div class="col-md-7">
                <div class=" description">
                    <div class="overlay-text">Teks 1 - Lorem ipsum dolor sit amet.</div>
                    <div class="image-slider" id="slider">
                        <div class="slide" style="background-image: url('<?= base_url() ?>assets_new/Bg Deskripsi 1.svg');"></div>
                        <div class="slide" style="background-image: url('<?= base_url() ?>assets_new/Bg Deskripsi 2.svg');"></div>
                        <div class="slide" style="background-image: url('<?= base_url() ?>assets_new/Bg Deskripsi 3.svg');"></div>
                        <div class="slide" style="background-image: url('<?= base_url() ?>assets_new/Bg Deskripsi 1.svg');"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="bupati-profile">
                    <div class="row">
                        <div class="col">
                            <a href="#"><img src="Bupati.svg" alt="Wakil_Bupati" height="210" class="me-3"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- Navigation Tabs -->
    <div class="container px-0" style="border-radius:20%;">
        <div class=" row g-0">
            <div class="col-md-3" style="background-color: white;">
                <div class="growth-container">
                    <a href="#"><img src="Jargon.svg" alt="Jargon" height="60"></a>
                </div>
            </div>
            <div class="col-md-9">
                <div
                    style="background-color: #1a4785; height: 80px; border-top-left-radius: 20px; border-top-right-radius: 20px; ">
                    <div style="display: flex; height: 100%;">
                        <button class="menu-button"
                            style="flex: 1; border: none; background-color: transparent; color: white; border-right: 1px solid white; padding: 10px 20px;">
                            <img src="<?php echo base_url() ?>assets_new/Menu 1 Icon.svg" alt="Menu 1 Icon" height="30">
                            PETA INVESTASI
                        </button>
                        <button class="menu-button middle"
                            style="flex: 1; border: none; background-color: transparent; color: white; border-left: 1px solid white; border-right: 1px solid white; padding: 10px 20px;">
                            <img src="<?php echo base_url() ?>assets_new/Menu 2 Icon.svg" alt="Menu 2 Icon" height="30" class="fw-bold">
                            STATISTIK INVESTASI
                        </button>
                        <a class="menu-button middle" href="<?php echo base_url() ?>test/berita"
                            style="flex: 1; border: none; background-color: transparent; color: white; border-left: 1px solid white; border-right: 1px solid white; padding: 10px 20px;">
                            <img src="<?php echo base_url() ?>assets_new/Menu 3 Icon.svg" alt="Menu 3 Icon" height="30" class="me-2 fw-bold">
                            BERITA
                        </a>
                        <button id="menuButton" class="menu-button last; menu-dropdown-container;" style="flex: 1; border: none; background-color: transparent; color: white; border-left: 1px
                            solid white; padding: 10px 30px; position: relative; display: inline-block;">
                            <img src="<?php echo base_url() ?>assets_new/Menu 4 Icon.svg" alt="Menu 4 Icon" height="30" class="fw-bold">
                            INFORMASI LAINNYA
                            <img src="Dropdown Icon.svg" alt="Dropdown Icon" height="15" class="fw-bold"
                                style="margin-left: 12px;">
                            <!-- Dropdown -->
                            <ul id="dropdownMenu" class="dropdown-menu"
                                style="display: none; position: absolute; left: 0; top: 100%; margin-top: 10px; background: white; z-index: 9999; list-style: none; padding: 10px 0; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); min-width: 200px;">
                                <li><a class="dropdown-item" href="#"
                                        style="display: block; padding: 8px 20px; color: black; text-decoration: none;">MPP
                                        Lamsel</a></li>
                                <li><a class="dropdown-item" href="#"
                                        style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Proses
                                        Perizinan</a></li>
                                <li><a class="dropdown-item" href="#"
                                        style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Regulasi</a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        style="display: block; padding: 8px 20px; color: black; text-decoration: none;">KBLI
                                        2020</a></li>
                                <li><a class="dropdown-item" href="#"
                                        style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Profil
                                        Daerah</a></li>
                                <li><a class="dropdown-item" href="#"
                                        style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Artikel
                                        Berita</a></li>
                            </ul>
                        </button>



                    </div>
                </div>
            </div>
        </div>
    </div>
    <div style="background-color: #1a4785; height: 15px"></div>



    <!-- Map Content -->
    <div id="map" style="height: 530px;">
        <div class="sidebar-wrapper" id="sidebar-container">
            <div class="map-sidebar" id="sidebar">
                <h5 class="sidebar-title">Sebaran Titik Usaha</h5>
                <hr>
                <div class="message-container" id="message-container">
                    <h5 class="message-title">Tidak ada inputan !!</h5>
                    <p class="message-description">Lakukan filtering pada peta untuk mendapatkan klasifikasi data</p>
                </div>
                <div class="sectors-list" id="sectors-list">
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Pertanian, Kehutanan, dan Perikanan</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Pertambangan dan Penggalian</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Industri Pengolahan</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Treatment Air, Treatment Air Limbah, Treatment dan Pemulihan
                            Material Sampah, dan Aktivitas Remediasi</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Konstruksi</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Perdagangan Besar dan Eceran; Reparasi Dan Perawatan Mobil Dan
                            Sepeda Motor</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Pengangkutan dan Pergudangan</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Penyediaan Akomodasi Dan Penyediaan Makan Minum</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Informasi Dan Komunikasi</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Keuangan dan Asuransi</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Real Estat</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Profesional, Ilmiah Dan Teknis</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi,
                            Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Administrasi Pemerintahan, Pertahanan Dan Jaminan Sosial
                            Wajib</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Pendidikan</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Kesehatan Manusia Dan Aktivitas Sosial</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Kesenian, Hiburan Dan Rekreasi</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Jasa Lainnya</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Rumah Tangga Sebagai Pemberi Kerja; Aktivitas Yang
                            Menghasilkan Barang Dan Jasa Oleh Rumah Tangga yang Digunakan untuk Memenuhi Kebutuhan
                            Sendiri</span>
                    </label>
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio">
                        <span class="sector-label">Sektor Aktivitas Badan Internasional Dan Badan Ekstra Internasional
                            Lainnya</span>
                    </label>
                </div>
            </div>
            <button id="sidebar-toggle" class="sidebar-toggle">
                <img src="<?php echo base_url() ?>assets_new/Group1.svg" alt="Toggle Sidebar" id="toggle-icon" class="toggle-icon">
            </button>
        </div>
        <div class="sorting-sektor">
            <div class="kecamatan-dropdown" id="kecamatan-dropdown">
                <span style="margin-right: 8px;">Kecamatan</span>
                <img src="<?php echo base_url() ?>assets_new/black_dropdown.svg" alt="Dropdown Icon" class="dropdown-icon" height="13">
                <div class="kecamatan-list" id="kecamatan-list">
                    <div>Natar</div>
                    <div>Tanjung Bintang</div>
                    <div>Kalianda</div>
                    <div>Sidomulyo</div>
                    <div>Katibung</div>
                    <div>Penengahan</div>
                    <div>Palas</div>
                    <div>Jati Agung</div>
                </div>
            </div>


            <div class="kelurahan-dropdown" id="kelurahan-dropdown">
                <span style="margin-right: 8px;">Kelurahan</span>
                <img src="<?php echo base_url() ?>assets_new/black_dropdown.svg" alt="Dropdown Icon" class="dropdown-icon" height="13">
                <div class="kelurahan-list" id="kelurahan-list">
                    <div>Bakauheni</div>
                    <div>Hatta</div>
                    <div>Kelawi</div>
                    <div>Semanak</div>
                    <div>Toto Harjo</div>
                    <div>Banyumas</div>
                    <div>Batuliman Indah</div>
                    <div>Beringin Kencana</div>
                    <div>Bumi Jaya</div>
                    <div>Cinta Mulya</div>
                </div>
            </div>
            <button class="cari-button" id="cari-button">Cari</button>
        </div>


    </div>

    <!-- Carousel Section -->
    <div class="container-fluid p-0 m-0">
        <div class="carousel-container">
            <div class="carousel-wrapper">

                <!-- Tombol Prev -->
                <button class="carousel-control-custom prev" type="button" data-bs-target="#carouselPotensi" data-bs-slide="prev">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z" />
                    </svg>
                </button>

                <!-- Carousel -->
                <div id="carouselPotensi" class="carousel slide w-100" data-bs-ride="carousel" data-bs-interval="9000">
                    <div class="carousel-inner">

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="row">
                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/pertanian.jpg" class="d-block w-100" alt="Pertanian" />
                                    <div class="category-label2">
                                        <a href="#">Pertanian <span style="font-size: 8px;;">4 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_pertanian.svg" />
                                    </div>
                                </div>

                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/kehutanan.jpg" class="d-block w-100" alt="Pertanian" />
                                    <div class="category-label2">
                                        <a href="#">Kehutanan <span style="font-size: 8px;;">3 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_kehutanan.svg" />
                                    </div>
                                </div>

                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/perikanan.jpg" class="d-block w-100" alt="Pertanian" />
                                    <div class="category-label2">
                                        <a href="#">Perikanan <span style="font-size: 8px;;">1 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_perikanan.svg" />
                                    </div>
                                </div>

                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/pertambangan.jpg" class="d-block w-100" alt="Pertanian" />
                                    <div class="category-label2">
                                        <a href="#">Pertambangan <span style="font-size: 8px;;">3 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_pertambangan.svg" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item">
                            <div class="row">
                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/penggalian.jpg" class="d-block w-100" alt="Penggalian" />
                                    <div class="category-label2">
                                        <a href="#">Penggalian <span style="font-size: 8px;;">2 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_penggalian.svg" />
                                    </div>
                                </div>

                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/pengolahan.jpg" class="d-block w-100" alt="Industri Pengolahan" />
                                    <div class="category-label2">
                                        <a href="#">Industri Pengolahan <span style="font-size: 8px;;">3 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_pengolahan.svg" />
                                    </div>
                                </div>

                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/listrik.jpg" class="d-block w-100" alt="Pengadaan Listrik" />
                                    <div class="category-label2">
                                        <a href="#">Pengadaan Listrik <span style="font-size: 8px;;">1 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_listrik.svg" />
                                    </div>
                                </div>

                                <div class="col-md-3 position-relative mb-3">
                                    <img src="<?= base_url() ?>assets_new/caraousel/treatment.jpg" class="d-block w-100" alt="Treatment Air" />
                                    <div class="category-label2">
                                        <a href="#">Treatment Air <span style="font-size: 8px;;">3 Titit Proyek</span></a>
                                        <img src="<?= base_url() ?>assets_new/caraousel/icon_treatment.svg" />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tombol Next -->
                <button class="carousel-control-custom next" type="button" data-bs-target="#carouselPotensi" data-bs-slide="next">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                    </svg>
                </button>

            </div>
        </div>
    </div>
    <!-- Batas Caraousel-->

    <!-- Footer -->
    <footer style="background-color: #1a4785;" class="text-white pt-4">
        <div class="container">
            <div class="d-flex align-items-center mb-4">
                <img src="DPMPTSP Icon.svg" alt="DPMPTSP" height="20" class="me-3" />
                <div class="mb-0 fw-bold">Dinas Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP)</div>
            </div>

            <div class="row gx-8"> <!-- gx-5 menambah jarak horizontal antar kolom -->
                <!-- Video -->
                <div class="col-md-4 mb-4">
                    <div class="ratio ratio-16x9">
                        <iframe width="560" height="315"
                            src="https://www.youtube.com/embed/fdS_9sUagKY?si=uj-Qx4JgX0V4bhDF"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="col-md-5 mb-4"> <!-- px-3 menambah jarak dalam kontainer -->
                    <h6 class="text-white mb-3">Contact us :</h6>
                    <div class="d-flex mb-3">
                        <div class="me-4 d-flex align-items-center">
                            <img src="Email Icon.svg" alt="Email" width="24" height="24" class="me-2" />
                            <span class="fw-bold" style="font-size: 13px;">Email</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <img src="Whatsapp Icon.svg" alt="Whatsapp" width="24" height="24" class="me-2" />
                            <span class="fw-bold" style="font-size: 13px;">Whatsapp</span>
                        </div>
                    </div>

                    <p class="mb-0" style="font-size: 13px;"><strong>Kantor Pusat :</strong></p>
                    <p class="mb-2" style="font-size: 13px;">Jl. Trans Sumatra depan Patung Bundaran Raden Intan
                        Kel. Way Urang, Kec.
                        Kalianda, Kabupaten Lampung Selatan, Lampung 35551</p>
                    <p class="mb-0" style="font-size: 13px;">&copy; 2025 DPMPTSP - Potensi Lampung Selatan</p>
                </div>

                <!-- Media Sosial -->
                <div class="col-md-3 mb-4">
                    <h6 class="text-white mb-3">Follow us in :</h6>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center mb-1">
                            <img src="Facebook Icon.svg" alt="Facebook" width="24" height="24" class="me-2" />
                            <span class="fw-bold" style="font-size: 13px;">Facebook</span>
                        </div>
                        <div class="d-flex align-items-center mb-1">
                            <img src="Dribbble Icon.svg" alt="Dribble" width="24" height="24" class="me-2" />
                            <span class="fw-bold" style="font-size: 13px;">Dribble</span>
                        </div>
                        <div class="d-flex align-items-center mb-1">
                            <img src="Linkedin Icon.svg" alt="LinkedIn" width="24" height="24" class="me-2" />
                            <span class="fw-bold" style="font-size: 13px;">Linkedin</span>
                        </div>
                        <div class="d-flex align-items-center mb-1">
                            <img src="Twitter Icon.svg" alt="Twitter" width="24" height="24" class="me-2" />
                            <span class="fw-bold" style="font-size: 13px;">Twitter</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="datakoordinat.js"></script>
    <script>

        // Script Leaflet
        const map = L.map('map', {
            center: [-5.547536, 105.303935],
            zoom: 10,
            zoomControl: false
        });
        const openStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
        });
        const googleMap = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; <a href="https://maps.google.com/">Google Maps</a>'
        });
        const googleSatellite = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; <a href="https://maps.google.com/">Google Satellite</a>'
        });
        googleMap.addTo(map);
        const baseMaps = {
            "Google Maps": googleMap,
            "OpenStreet Map": openStreetMap,
            "Google Satellite": googleSatellite,
        };
        L.control.layers(baseMaps).addTo(map);
        L.control.zoom({
            position: 'bottomright'
        }).addTo(map);

        // Fungsi untuk menentukan icon berdasarkan sektor
        function getCustomIcon(sektor) {
            let iconSrc = "";

            switch (sektor) {
                case "Pertanian, Kehutanan, dan Perikanan":
                    iconSrc = "A.svg";
                    break;
                case "Pertambangan dan Penggalian":
                    iconSrc = "B.svg";
                    break;
                case "Industri Pengolahan":
                    iconSrc = "C.svg";
                    break;
                case "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin":
                    iconSrc = "D.svg";
                    break;
                case "Konstruksi":
                    iconSrc = "E.svg";
                    break;
                default:
                    iconSrc = "default.svg";
            }

            return L.divIcon({
                className: '',
                html: `
                <div class="custom-marker">
                    <img src="${iconSrc}" alt="Icon ${sektor}" />
                </div>
            `,
                iconSize: [50, 70],
                iconAnchor: [25, 70]
            });
        }

        // Daftar marker dengan sektor dan koordinat
        const markersData = [
            {
                lat: -5.746591,
                lng: 105.584429,
                sektor: "Pertanian, Kehutanan, dan Perikanan",
                popup: "<b>Sektor Pertanian, Kehutanan, dan Perikanan</b><br>Wilayah Kalianda, Lampung Selatan.",
                kecamatan: "Kalianda",
            },
            {
                lat: -5.610971,
                lng: 105.490694,
                sektor: "Pertambangan dan Penggalian",
                popup: "<b>Sektor Pertambangan dan Penggalian</b><br>Wilayah Sidomulyo, Lampung Selatan.",
                kecamatan: "Sidomulyo",
            },
            {
                lat: -5.667598,
                lng: 105.674612,
                sektor: "Industri Pengolahan",
                popup: "<b>Sektor Industri Pengolahan</b><br>Wilayah Palas, Lampung Selatan.",
                kecamatan: "Palas",
            },
            {
                lat: -5.830495,
                lng: 105.707688,
                sektor: "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin",
                popup: "<b>Sektor Energi</b><br>Wilayah Bakauheni, Lampung Selatan.",
                kecamatan: "Bakauheni",
            },
            {
                lat: -5.567153,
                lng: 105.382525,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Katibung, Lampung Selatan.",
                kecamatan: "Katibung",
            },
            {
                lat: -5.337406,
                lng: 105.224254,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Natar, Lampung Selatan.",
                kecamatan: "Natar",
            },
            {
                lat: -5.394909,
                lng: 105.386645,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Tanjung Bintang, Lampung Selatan.",
                kecamatan: "Tanjung Bintang",
            },
            {
                lat: -5.499974,
                lng: 105.608900,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Candipuro, Lampung Selatan.",
                kecamatan: "Candipuro",
            }
        ];

        // Tambahkan semua marker ke peta
        markersData.forEach(data => {
            const icon = getCustomIcon(data.sektor);
            const marker = L.marker([data.lat, data.lng], { icon }).addTo(map);
            marker.bindPopup(data.popup);
        });



        // Script Trigger Menu Button //
        const button = document.getElementById('menuButton');
        const dropdown = document.getElementById('dropdownMenu');

        button.addEventListener('click', () => {
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });

        // Konversi koordinat 3D ke 2D (hilangkan nilai Z)
        const allAreas = [kalianda, katibung1, katibung2, katibung3, katibung4, waysulan, waypanji, palas, penengahan,
            jatiagung, tanjungbintang, tanjungsari, candipuro, rajabasa1, rajabasa2, rajabasa3, rajabasa4, rajabasa5,
            rajabasa6a, rajabasa6b, rajabasa6c, rajabasa6d, rajabasa6e, rajabasa6f, rajabasa7a, rajabasa7b, rajabasa7c,
            rajabasa8, rajabasa9, rajabasa10, rajabasa11, rajabasa12a, rajabasa12b, bakauheni1, bakauheni2, bakauheni3,
            bakauheni4, bakauheni5, bakauheni6a, bakauheni6b, bakauheni7, bakauheni8a, bakauheni8b, bakauheni8c,
            bakauheni8d, natar, sidomulyo, sragi, ketapang1a, ketapang1b, ketapang1c, ketapang2, ketapang3, ketapang4,
            ketapang5, ketapang6, ketapang7, ketapang8, ketapang9, merbaumataram1, merbaumataram2, merbaumataram3,
            merbaumataram4, merbaumataram5, merbaumataram6, merbaumataram7, merbaumataram8, merbaumataram9, merbaumataram10,
            merbaumataram11, merbaumataram12, merbaumataram13, merbaumataram14];

        // Hanya render untuk objek_name tertentu
        const allowedNames = ["Kalianda", "Katibung", "Way Sulan", "Way Panji", "Palas", "Penengahan", "Jati Agung",
            "Tanjung Bintang", "Tanjung Sari", "Candi Puro", "Raja Basa", "Bakauheni", "Natar", "Sidomulyo", "Sragi", "Ketapang", "Merbau Mataram"];

        allAreas.forEach(area => {
            if (allowedNames.includes(area.objek_name)) {
                // Konversi koordinat 3D ke 2D (hilangkan Z)
                const coordinates2D = area.coordinates.map(coord => [coord[1], coord[0]]); // lat, lng

                // Tentukan warna berdasarkan nama objek
                let color;
                switch (area.objek_name) {
                    case "Kalianda":
                        color = "#FF5733";
                        break;
                    case "Katibung":
                        color = "#33FF57";
                        break;
                    case "Way Sulan":
                        color = "#3357FF";
                        break;
                    case "Way Panji":
                        color = "#FF33A1";
                        break;
                    case "Palas":
                        color = "#FF8C00";
                        break;
                    case "Penengahan":
                        color = "#8A2BE2";
                        break;
                    case "Jati Agung":
                        color = "#7FFF00";
                        break;
                    case "Tanjung Bintang":
                        color = "#D2691E";
                        break;
                    case "Tanjung Sari":
                        color = "#8B0000";
                        break;
                    case "Candi Puro":
                        color = "#FF1493";
                        break;
                    case "Raja Basa":
                        color = "#1E90FF";
                        break;
                    case "Bakauheni":
                        color = "#ADFF2F";
                        break;
                    case "Natar":
                        color = "#4B0082";
                        break;
                    case "Sidomulyo":
                        color = "#FFD700";
                        break;
                    case "Sragi":
                        color = "#B22222";
                        break;
                    case "Ketapang":
                        color = "#00CED1";
                        break;
                    case "Merbau Mataram":
                        color = "#20B2AA";
                        break;
                    default:
                        color = "black"; // warna default
                }

                // Buat polygon dengan warna yang ditentukan
                const polygon = L.polygon(coordinates2D, {
                    color: color,
                    weight: 2,
                    opacity: 0.6,
                    fillOpacity: 0.4
                }).addTo(map);

                polygon.bindPopup(area.objek_name);
            }
        });

        // Script Transisi Bg Deskripsi
        const slider = document.getElementById('slider');
        let index = 0;
        const slideWidth = 725;
        const totalSlides = 4;
        setInterval(() => {
            index++;
            slider.style.transition = 'transform 0.5s ease-in-out';
            slider.style.transform = `translateX(-${index * slideWidth}px)`;

            // Jika sudah mencapai slide duplikat (index 2), reset ke awal setelah animasi
            if (index === totalSlides - 1) {
                setTimeout(() => {
                    slider.style.transition = 'none'; // matikan transisi agar tidak terlihat loncatan
                    slider.style.transform = 'translateX(0px)'; // kembali ke slide pertama
                    index = 0;
                }, 500); // delay sedikit lebih dari durasi transisi (0.5s)
            }
        }, 3000);

        // Script untuk Sidebar
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle sidebar functionality
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarContainer = document.getElementById('sidebar-container');
            const toggleIcon = document.getElementById('toggle-icon');

            sidebarToggle.addEventListener('click', function () {
                sidebarContainer.classList.toggle('collapsed');
                toggleIcon.classList.toggle('rotated');
            });

            // Kecamatan button functionality
            const cariButton = document.getElementById('cari-button');
            const messageContainer = document.getElementById('message-container');
            const sectorsList = document.getElementById('sectors-list');

            cariButton.addEventListener('click', function () {
                // Toggle tampilan antara pesan default dan daftar sektor
                if (messageContainer.style.display === 'none') {
                    messageContainer.style.display = 'block';
                    sectorsList.style.display = 'none';
                } else {
                    messageContainer.style.display = 'none';
                    sectorsList.style.display = 'block';
                }
            });

            // Radio button functionality
            // const radioButtons = document.querySelectorAll('.sector-radio');
            // radioButtons.forEach(radio => {
            //     radio.addEventListener('change', function () {
            //         if (this.checked) {
            //             console.log('Sektor terpilih:', this.nextElementSibling.textContent);
            // Di sini Anda bisa menambahkan logika untuk menangani seleksi sektsor
            // }
            //     });
            // });

            const radioButtons = document.querySelectorAll('.sector-radio');
            radioButtons.forEach(radio => {
                radio.addEventListener('change', function () {
                    if (this.checked) {
                        const selectedSector = this.nextElementSibling.textContent.trim();
                        console.log('Sektor terpilih:', selectedSector);

                        // Map antara label radio button dan nilai sektor di markersData
                        const sectorMap = {
                            "Sektor Pertanian, Kehutanan, dan Perikanan": "Pertanian, Kehutanan, dan Perikanan",
                            "Sektor Pertambangan dan Penggalian": "Pertambangan dan Penggalian",
                            "Sektor Industri Pengolahan": "Industri Pengolahan",
                            "Sektor Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin": "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin",
                            "Sektor Konstruksi": "Konstruksi"
                            // Tambahkan mapping untuk sektor lainnya jika ada
                        };

                        // Dapatkan nilai sektor yang sesuai dengan data markersData
                        const sectorValue = sectorMap[selectedSector] || selectedSector;

                        showSectorData(sectorValue);
                    }
                });
            });

            // Fungsi untuk menampilkan data berdasarkan sektor yang dipilih
            function showSectorData(selectedSector) {
                // Filter data berdasarkan sektor yang dipilih
                const filteredData = markersData.filter(data =>
                    data.sektor === selectedSector
                );

                // Isi tabel dengan data yang difilter
                const tableBody = document.getElementById('sectorTableBody');
                tableBody.innerHTML = '';

                if (filteredData.length > 0) {
                    filteredData.forEach((data, index) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                <td>${index + 1}</td>
                <td>${data.sektor}</td>
                <td>${data.popup.replace(/<[^>]*>/g, '').split('<br>')[1]}</td>
                <td>${data.lat.toFixed(6)}, ${data.lng.toFixed(6)}</td>
                <td>${data.popup.replace(/<[^>]*>/g, '')}</td>
            `;
                        tableBody.appendChild(row);
                    });

                    // Update judul modal sesuai sektor
                    document.getElementById('sectorModalLabel').textContent = `Detail ${selectedSector}`;

                    // Tampilkan modal
                    const modal = new bootstrap.Modal(document.getElementById('sectorModal'));
                    modal.show();
                } else {
                    alert(`Tidak ada data untuk ${selectedSector}`);
                }
            }
        });

        // Script untuk Dropdown-Kecamatan
        const kecamatan_dropdown = document.getElementById('kecamatan-dropdown');
        const kecamatan_list = document.getElementById('kecamatan-list');
        kecamatan_dropdown.addEventListener('click', function (e) {
            e.stopPropagation();
            kecamatan_list.style.display = kecamatan_list.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', function () {
            kecamatan_list.style.display = 'none';
        });

        // Script untuk Dropdown-Kelurahan
        const kelurahan_dropdown = document.getElementById('kelurahan-dropdown');
        const kelurahan_list = document.getElementById('kelurahan-list');
        kelurahan_dropdown.addEventListener('click', function (e) {
            e.stopPropagation();
            kelurahan_list.style.display = kelurahan_list.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', function () {
            kelurahan_list.style.display = 'none';
        });

        // Script untuk pencarian dan filter
        document.addEventListener('DOMContentLoaded', function () {
            // Fungsi untuk filter dropdown
            function filterDropdown(inputId, dropdownId) {
                const input = document.getElementById(inputId);
                const dropdown = document.getElementById(dropdownId);

                input.addEventListener('input', function () {
                    const filter = input.value.toUpperCase();
                    const items = dropdown.getElementsByTagName('a');

                    for (let i = 0; i < items.length; i++) {
                        const txtValue = items[i].textContent || items[i].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            items[i].style.display = "";
                        } else {
                            items[i].style.display = "none";
                        }
                    }
                });
            }

            // Inisialisasi filter untuk setiap dropdown
            filterDropdown('searchKecamatan', 'kecamatanDropdown');
            filterDropdown('searchJenisUsaha', 'jenisUsahaDropdown');
            filterDropdown('searchKategori', 'kategoriDropdown');

            // Script untuk zoom in/out
            const zoomIn = document.querySelector('.btn-light .fa-plus').closest('button');
            const zoomOut = document.querySelector('.btn-light .fa-minus').closest('button');

            zoomIn.addEventListener('click', function () {
                console.log('Zoom In');
                // Implement zoom in functionality here
            });

            zoomOut.addEventListener('click', function () {
                console.log('Zoom Out');
                // Implement zoom out functionality here
            });
        });
    </script>

    <!-- Modal untuk Popup Table -->
    <div class="modal fade" id="sectorModal" tabindex="-1" aria-labelledby="sectorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sectorModalLabel">Detail Sektor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Usaha</th>
                                <th>Lokasi</th>
                                <th>Koordinat</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody id="sectorTableBody">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>