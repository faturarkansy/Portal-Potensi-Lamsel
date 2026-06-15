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
    
    
        body {
            font-family: Arial, sans-serif;
            font-family: 'Montserrat', sans-serif;
        }
        
        /*navbar*/
        .navbar-custom {
            background-color: #194795;
            height: 8vh;
            padding-left: 50px;
            padding-right: 50px;
        }

        .login-btn {
            background-color: white;
            color: #194795;
            font-weight: bold;
            padding: 5px 10px;
            width: 100px;
            font-size: 1rem;
            border-radius: 8px;
        }

        .login-btn:hover {
          background-color: #e6e6e6;
        }

        .navbar-span {
            font-family: Montserrat;
        }

        .navbar-nav .nav-link {
            color: white;
            font-weight: 500;
            font-size: 1rem;
        }

        .navbar-nav .nav-link:hover {
            color: #ccc;
        }
        /*batas navbar*/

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
            padding-top: 20px;
            padding-bottom: 20px;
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

        .menu-button:hover {
            transform: translateY(-5px);
            font-size: 15px;
            background-color: rgba(255, 255, 255, 0.15);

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

        #kecamatan-dropdown {
            background-color: white;
            padding: 5px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;

        }

        .kecamatan-button:hover {
            background-color: #143a7a;
        }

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
            background-color: #28B22D; /* hijau muda */
            width: 100vw;
            border-radius: 0; /* hilangkan radius biar fullscreen */
            padding: 0;
            overflow: hidden;
        }
    
        .carousel .row {
            width: 100%;
            padding: 40px 40px; /* opsional biar isi gak nempel banget ke tepi */
        }

        .carousel img {
            height: 80vh; /* gambar tinggi hampir penuh layar */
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
      box-shadow: 0 0 4px rgba(0,0,0,0.1);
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
        margin-left: 6px; /* pindah ke kanan teks */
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

    .carousel-inner .carousel-item > .row {
        display: flex;
        justify-content: center; /* Tengah secara horizontal */
        flex-wrap: nowrap;        /* Agar item tetap dalam satu baris */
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
        
         /* berita */
        .berita-header {
            background-color: #194795;
            color: white;
            padding: 1rem;
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }
        .berita-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 2rem;
            padding: 1rem;
        }
        .berita-img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .berita-body {
            padding-left: 1rem;
        }
        .berita-time {
            font-size: 0.85rem;
            color: gray;
        }
        .berita-link {
            color: black;
            text-decoration:none
        }

        .berita-link:hover {
            color: #ccc;
        }

        .custom-pagination .page-link {
            border-radius: 50px !important;
            margin: 0 4px;
            background-color: #bbb;
            color: white;
            border: none;
            padding: 8px 16px;
        }

        .custom-pagination .page-item.active .page-link {
            background-color: #2f2fe1;
            color: white;
            font-weight: bold;
        }

        .custom-pagination .page-link:hover {
            background-color: #666;
            color: white;
        }

        .custom-pagination .page-item.disabled .page-link {
            background-color: #ccc;
            color: white;
        }

        .custom-pagination {
            justify-content: center;
            margin-top: 40px;
        }

        @media (min-width: 768px) {
            .hero-text h1 {
                font-size: 2.2rem;
            }
            .hero-text p {
                font-size: 1.1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Top Bar with Social Icons and Login -->
     <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom py-2">
       
          <!-- Logo dan Judul -->
          <a class="navbar-brand d-flex align-items-center text-white fw-bold fs-5" href="#">
            <img src="<?php echo base_url() ?>assets_new/logo.png" alt="Logo" style="height: 40px; margin-right: 10px;">
            Potensi Lampung Selatan
          </a>
      
          <!-- Tombol Burger untuk Mobile -->
          <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
          </button>
      
          <!-- Isi Menu -->
          <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
            <ul class="navbar-nav mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?php echo base_url() ?>test">Beranda</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url() ?>/test/berita">Berita</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Kontak</a>
              </li>
            </ul>
            <a href="<?php echo base_url() ?>/auth" class="btn login-btn ms-lg-3 mt-2 mt-lg-0">Login</a>
          </div>
        </div>
    </nav>
    <!-- batas navbar -->