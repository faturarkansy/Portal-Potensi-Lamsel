<!doctype html>
<html lang="en">
    
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title : 'Berita' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Montserrat from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <style>
    body {
            font-family: 'Montserrat', sans-serif;
        }
        /*navbar*/
        .top-bar {
            background-color: #1a4785;
            color: white;
            padding: 10px 0;
        }
        
        .custom-font {
            font-size: 14px;
        }
        
        .dataTables_length select {
            appearance: auto !important;
            -webkit-appearance: auto !important;
             background-image: none !important;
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
        
        .hero-text h1 {
            font-size: 1.8rem;
            font-weight: bold;
        }
            
        .hero-text p {
            margin-top: 10px;
            font-size: 1rem;
        }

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
            display: flex;
            flex-direction: row;
            gap: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 2rem;
            padding: 1rem;
            max-height: 200px; /* Batasi tinggi kartu */
            overflow: hidden;
        }
        .berita-img {
            width: 300px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            flex-shrink: 0;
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

        /* Custom DataTables styling */
        .dataTables_wrapper {
            padding: 20px 0;
        }

        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            margin: 10px 0;
        }
        
        .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 8px 12px;
        }

        .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 4px 8px;
        }

        .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            border: 1px solid #194795;
            color: #194795;
        }

        .page-item.active .page-link {
            background-color: #194795;
            border-color: #194795;
        }

        .page-link:hover {
            background-color: #194795;
            border-color: #194795;
            color: white;
        }

        /* Hide default table styling */
        #beritaTable {
            border: none !important;
        }

        #beritaTable thead {
            display: none;
        }

        #beritaTable tbody tr {
            border: none !important;
            background: transparent !important;
        }

        #beritaTable tbody td {
            border: none !important;
            padding: 0 !important;
        }

        .dataTables_empty {
            text-align: center;
            padding: 40px;
            font-style: italic;
            color: #666;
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
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="#"><img src="<?php echo base_url() ?>assets_new/logo.png" alt="DPMPTSP" height="32" class="me-3"></a>
                <div class="me-3 text-white fw-bold custom-font font-montserrat">Potensi Lampung Selatan</div>
            </div>
            <div class="d-flex align-items-center font-montserrat">
                <a class="me-3 text-white fw-bold custom-font nav-link" href="<?php echo base_url() ?>">Beranda</a>
                <a class="me-3 text-white fw-bold custom-font nav-link" href="<?php echo base_url() ?>/test/berita">Berita</a>
                <a class="me-3 text-white fw-bold custom-font nav-link" href="#">Kontak</a>
                <div class="btn btn-light btn-sm fw-bold custom-font hover-blue-btn" onclick="handleLogin()">Login</div>
            </div>
        </div>
    </div>
    <!-- batas topbar -->

    <!-- hero -->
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
    <!-- batas hero -->

    <!-- berita -->
    <div class="container">
        <div class="berita-header">
            <h4>Berita</h4>
        </div>
    </div>
    
    <div class="container mt-4">
        <!-- DataTable Container -->
        <div class="table-responsive">
            <table id="beritaTable" class="table table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Berita</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data akan dimuat via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
    <!-- batas berita -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    <!-- DataTables JS -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    


    <script>
        $(document).ready(function() {
            $('#beritaTable').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?php echo base_url('news/get_berita_ajax'); ?>",
                    "type": "POST"
                },
                "pageLength": 5,
                "lengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
                "language": {
                    "processing": "Memuat...",
                    "lengthMenu": "Tampilkan _MENU_ berita per halaman",
                    "zeroRecords": "Tidak ada berita yang ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ berita",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 berita",
                    "infoFiltered": "(disaring dari _MAX_ total berita)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "columns": [
                    { "data": 0, "orderable": false, "searchable": false }
                ],
                "order": [],
                "searching": true,
                "paging": true,
                "info": true
            });
        });

        function handleLogin() {
            window.location.href = "<?php echo base_url('auth'); ?>";
        }
    </script>
  </body>
</html>