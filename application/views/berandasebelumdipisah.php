
    <style>
        body {
            font-family: Arial, sans-serif;
            font-family: 'Montserrat', sans-serif;
        }

        /* Loading Screen Fullscreen */
        #loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom right, #e0f7e9, #e0f1ff);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        /* Wrapper untuk animasi lingkaran */
        .loading-wrapper {
            display: flex;
            gap: 15px;
        }

        /* Lingkaran loading */
        .circle {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            opacity: 0.8;
            animation: bounce 1s infinite ease-in-out;
        }

        /* Warna khusus */
        .green {
            background-color: #28a745;
            animation-delay: 0s;
        }

        .blue {
            background-color: #007bff;
            animation-delay: 0.2s;
        }

        /* Animasi bounce */
        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
                opacity: 0.8;
            }

            50% {
                transform: translateY(-20px);
                opacity: 1;
            }
        }

        /* Teks loading */
        .loading-text {
            margin-top: 20px;
            font-size: 16px;
            font-family: 'Segoe UI', sans-serif;
            color: #1d3557;
            animation: fadeInText 1.5s ease-in-out infinite alternate;
        }

        /* Animasi teks */
        @keyframes fadeInText {
            from {
                opacity: 0.4;
            }

            to {
                opacity: 1;
            }
        }


        /*navbar*/
        .top-bar {
            background-color: #1a4785;
            color: white;
            padding: 10px 0;
        }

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

        .bupati-profile {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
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

        .carousel {
            display: flex;
        }

        .carousel-container {
            background-color: #7AD97D;
            width: 100%;
            border-radius: 0;
            padding: 0;
            overflow: hidden;
        }

        .carousel .row {
            width: 100%;
            padding: 20px 40px;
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
            top: 15px;
            left: 12px;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 3px 8px;
            border-radius: 0px 50px 50px 0px;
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
            flex-wrap: nowrap;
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

        /* Leaflet Layers Control */
        .leaflet-control-layers {
            top: 80px;
            z-index: 1000;
        }

        /* Batas Leaflet Layers Control */
    </style>
</head>

<body>
    <!-- Loading Screen & topbar -->
    <?php require 'assets/partials/navbar.php'; ?>
    <!-- Hero Section with Logo and Title -->
    <?php require 'assets/partials/hero.php'; ?>
    <!-- Bupati Wabupati Profile & Video Section -->
    <?php require 'assets/partials/bupati.php'; ?>
    <!-- Navigation Tabs -->
    <?php require 'assets/partials/menu-tabs.php'; ?>
    <!-- Map Content -->
    <?php require 'assets/partials/map-section.php'; ?>
    <!-- Carousel Section -->
    <?php require 'assets/partials/carousel.php'; ?>
    <!-- Footer -->
    <?php require 'assets/partials/footer.php'; ?>
    <!-- modals table sektor -->
    <?php require 'assets/partials/modals.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>assets_new/datakoordinat.js"></script>
    <script>
        // Script Loading
        window.addEventListener("load", function() {
            const loading = document.getElementById("loading-screen");
            const content = document.getElementById("main-content");
            loading.style.display = "none";
            content.style.display = "block";
        });


        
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
                    iconSrc = "<?= base_url() ?>assets_new/A.svg";
                    break;
                case "Pertambangan dan Penggalian":
                    iconSrc = "<?= base_url() ?>assets_new/B.svg";
                    break;
                case "Industri Pengolahan":
                    iconSrc = "<?= base_url() ?>assets_new/C.svg";
                    break;
                case "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin":
                    iconSrc = "<?= base_url() ?>assets_new/D.svg";
                    break;
                case "Konstruksi":
                    iconSrc = "<?= base_url() ?>assets_new/E.svg";
                    break;
                default:
                    iconSrc = "<?= base_url() ?>assets_new/default.svg";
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
                kelurahan: "",
            },
            {
                lat: -5.610971,
                lng: 105.490694,
                sektor: "Pertambangan dan Penggalian",
                popup: "<b>Sektor Pertambangan dan Penggalian</b><br>Wilayah Sidomulyo, Lampung Selatan.",
                kecamatan: "Sidomulyo",
                kelurahan: "",
            },
            {
                lat: -5.667598,
                lng: 105.674612,
                sektor: "Industri Pengolahan",
                popup: "<b>Sektor Industri Pengolahan</b><br>Wilayah Palas, Lampung Selatan.",
                kecamatan: "Palas",
                kelurahan: "",
            },
            {
                lat: -5.830495,
                lng: 105.707688,
                sektor: "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin",
                popup: "<b>Sektor Energi</b><br>Wilayah Bakauheni, Lampung Selatan.",
                kecamatan: "Bakauheni",
                kelurahan: "",
            },
            {
                lat: -5.567153,
                lng: 105.382525,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Katibung, Lampung Selatan.",
                kecamatan: "Katibung",
                kelurahan: "Babatan",
            },
            {
                lat: -5.337406,
                lng: 105.224254,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Natar, Lampung Selatan.",
                kecamatan: "Natar",
                kelurahan: "Branti Raya",
            },
            {
                lat: -5.229,
                lng: 105.282,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Natar, Lampung Selatan.",
                kecamatan: "Natar",
                kelurahan: "Bandarejo",
            },
            {
                lat: -5.394909,
                lng: 105.386645,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Tanjung Bintang, Lampung Selatan.",
                kecamatan: "Tanjung Bintang",
                kelurahan: "",
            },
            {
                lat: -5.499974,
                lng: 105.608900,
                sektor: "Konstruksi",
                popup: "<b>Sektor Konstruksi</b><br>Wilayah Candipuro, Lampung Selatan.",
                kecamatan: "Candipuro",
                kelurahan: "",
            }
        ];

        // Tambahkan semua marker ke peta
        markersData.forEach(data => {
            const icon = getCustomIcon(data.sektor);
            const marker = L.marker([data.lat, data.lng], {
                icon
            }).addTo(map);
            marker.bindPopup(data.popup);
        });


        // Script Trigger Menu Button //
        const button = document.getElementById('menuButton');
        const dropdown = document.getElementById('dropdownMenu');

        button.addEventListener('click', () => {
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });

        // Ambil dan tampilkan data polygon dari datakoordinat.php
        fetch('datakoordinat.php')
            .then(response => response.json())
            .then(data => {
                // Cek jika data berupa GeoJSON
                if (data.type === "FeatureCollection") {
                    L.geoJSON(data, {
                        style: {
                            color: "blue",
                            weight: 2,
                            opacity: 0.6,
                            fillOpacity: 0.4
                        },
                        onEachFeature: function(feature, layer) {
                            if (feature.properties && feature.properties.name) {
                                layer.bindPopup(feature.properties.name);
                            }
                        }
                    }).addTo(map);
                } else {
                    console.error("Data dari datakoordinat.php bukan GeoJSON");
                }
            })
            .catch(error => {
                console.error("Gagal memuat data koordinat:", error);
            });

        // Optional: klik di luar dropdown untuk menutup
        document.addEventListener('click', function(e) {
            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        function handleClick() {}

        // Konversi koordinat 3D ke 2D (hilangkan nilai Z)
        const allAreas = [kalianda, katibung1, katibung2, katibung3, katibung4, waysulan, waypanji, palas, penengahan,
            jatiagung, tanjungbintang, tanjungsari, candipuro, rajabasa1, rajabasa2, rajabasa3, rajabasa4, rajabasa5,
            rajabasa6a, rajabasa6b, rajabasa6c, rajabasa6d, rajabasa6e, rajabasa6f, rajabasa7a, rajabasa7b, rajabasa7c,
            rajabasa8, rajabasa9, rajabasa10, rajabasa11, rajabasa12a, rajabasa12b, bakauheni1, bakauheni2, bakauheni3,
            bakauheni4, bakauheni5, bakauheni6a, bakauheni6b, bakauheni7, bakauheni8a, bakauheni8b, bakauheni8c,
            bakauheni8d, natar, sidomulyo, sragi, ketapang1a, ketapang1b, ketapang1c, ketapang2, ketapang3, ketapang4,
            ketapang5, ketapang6, ketapang7, ketapang8, ketapang9, merbaumataram1, merbaumataram2, merbaumataram3,
            merbaumataram4, merbaumataram5, merbaumataram6, merbaumataram7, merbaumataram8, merbaumataram9, merbaumataram10,
            merbaumataram11, merbaumataram12, merbaumataram13, merbaumataram14
        ];

        // Hanya render untuk objek_name tertentu
        const allowedNames = ["Kalianda", "Katibung", "Way Sulan", "Way Panji", "Palas", "Penengahan", "Jati Agung",
            "Tanjung Bintang", "Tanjung Sari", "Candi Puro", "Raja Basa", "Bakauheni", "Natar", "Sidomulyo", "Sragi", "Ketapang", "Merbau Mataram"
        ];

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

            
    </script>
</body>

</html>