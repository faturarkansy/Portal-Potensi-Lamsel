<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Berita Potensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <style>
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
            padding: 10px 20px;
            width: 150px;
            font-size: 1.1rem;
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
            font-size: 1.1rem;
        }

        .navbar-nav .nav-link:hover {
            color: #ccc;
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
        
        .custom-link {
  color: black;
  text-decoration: none;
  transition: color 0.3s ease;
}

.custom-link:hover {
  color: #007bff; /* Ganti dengan warna yang kamu inginkan */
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
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom py-2">
       
          <!-- Logo dan Judul -->
          <a class="navbar-brand d-flex align-items-center text-white fw-bold fs-4" href="#">
            <img src="<?php echo base_url() ?>assets_new/logo.png" alt="Logo" style="height: 50px; margin-right: 15px;">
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
                <a class="nav-link" aria-current="page" href="<?php echo base_url() ?>">Beranda</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="<?php echo base_url('news') ?>">Berita</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Kontak</a>
              </li>
            </ul>
            <a href="#" class="btn login-btn ms-lg-3 mt-2 mt-lg-0">Login</a>
          </div>
        </div>
    </nav>
    <!-- batas navbar -->

    <!-- berita -->
    <div class="container">
        <div class="berita-header">
            <h4>Berita</h4>
        </div>
    </div>
    

    <div class="container my-2">
        <div class="row">
          <!-- Kolom Artikel -->
          <div class="col-lg-8 mb-4">
            <div class="card p-4 shadow-sm">
              <h3 class="fw-bold text-uppercase"><?= $berita['judul_berita']; ?></h3>
              <p class="text-muted small"><?= $berita['penulis']; ?> | <?=
                                                                format_indo(date('Y-m-d H:i:s', strtotime($berita['created_at'])));
                                                            ?></p>
               <?= $berita['isi']; ?> 
               <div class="border-top pt-3 small text-muted">
                <strong>Tag:</strong> <?= $berita['kategori']; ?>
              </div>
            </div>
          </div>
      
          <!-- Kolom Sidebar -->
          <!-- Sidebar Berita Terkini -->
<div class="col-lg-4">
    <div class="card p-3 shadow-sm border rounded-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="fw-bold mb-0">Berita Terkini</h5>
        <a href="<?php echo base_url('news') ?>" class="small text-primary text-decoration-none">Lihat Lainnya</a>
      </div>

    
    <?php foreach ($rekomberita as $rbo) : ?>
      <!-- Item Berita 1 -->
      <div class="d-flex mb-3">
        <img src="<?php echo base_url() ?>assets_new/dashboard/images/berita/<?= $rbo['gambar']; ?>" class="flex-shrink-0 rounded me-3 w-25" alt="Berita 1">
        <div>
          <small class="text-muted"><?= $rbo['penulis']; ?>, <?=
                                                                format_indo(date('Y-m-d H:i:s', strtotime($rbo['created_at'])));
                                                            ?></small>
          <a href="<?php echo base_url('news/detail/' . $rbo['id_berita']) ?>" class="custom-link mb-0 fw-semibold"><?= $rbo['judul_berita']; ?></a>
        </div>
      </div>
    <?php endforeach ?> 
      <hr class="my-2">
    </div>
  </div>
  
        </div>
      </div>
    <!-- batas berita -->

    <!-- footer -->
   
    <!-- batas footer -->

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  </body>


</html>