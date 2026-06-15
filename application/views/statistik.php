<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Dashboard Chart - ApexCharts</title>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        body {
            background: #ffffff;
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

        /*hero statistik*/
        .hero-container {
            display: flex;
            width: 100%;
            height: 160px;
            margin: 0;
            padding: 0;
        }

        .hero-left {
            height: 100%;
            display: flex;
            align-items: center;
        }

        .hero-image {
            height: 100%;
            width: auto;
        }

        .hero-right {
            flex-grow: 1;
            background-color: #007BFF;
            /* warna biru */
            height: 100%;
        }
        /*batas hero statistik*/

        .chart-box {
            background: #fff;
            padding: 20px;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .chart-box h5 {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 0;
        }

        .chart-box-donut {
            background: #fff;
            padding: 20px;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            height: 100%;
        }

        .chart-box-donut h5 {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        .chart-box-stack {
            background: #fff;
            padding: 20px;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .chart-box-stack h5 {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 0;
        }

        .info-box {
            background: #fff;
            padding: 20px 35px;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .info-title {
            font-size: 26px;
            font-weight: bold;
            margin: 0;
        }



        .nib-text,
        .kbli-text {
            font-size: 20px;
            font-weight: bold;
            color: black;
        }

        .divider-nib {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            margin: 8px 0;
            padding: 4px 0;
            font-weight: bold;
            font-size: 13px;
            text-align: right;
        }

        .divider-kbli {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            margin: 8px 0;
            padding: 4px 0;
            font-weight: bold;
            font-size: 13px;
            text-align: right;
        }

        .info-subtext {
            font-size: 18px;
            font-weight: bold;
            margin: 12px 0 0;
            white-space: pre-line;
            /* agar "berdasarkan Lokasi" bisa dibagi dua baris */
        }

        .info-box h1 {
            font-size: 2.5rem;
            margin: 0;
        }

        .highlight-blue {
            font-size: 40px;
            font-weight: bold;
            color: #018FFB;
        }

        .highlight-green {
            font-size: 40px;
            font-weight: bold;
            color: #01E496;
        }

        .chart-container {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .chart-box>div {
            flex-grow: 1;
        }

        .bar-chart {
            height: 100%;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .col-md-3,
        .col-md-6 {
            display: flex;
            flex-direction: column;
        }

        /* --- Custom Styling for Input Alignment --- */

        /* Override default form-label margin-bottom for better vertical alignment in flex context */
        .form-label {
            margin-bottom: .25rem;
            font-size: 13px;
            font-weight: bold;
            display: block;
        }

        /* Define a consistent height, font-size, and font-weight for all form controls */
        .form-control,
        .form-select,
        .input-group-text,
        .btn {
            height: 38px;
            font-size: 14px;
            font-weight: bold;
            box-sizing: border-box;
        }

        /* Add border to form-control and form-select for consistency */
        .form-control,
        .form-select {
            border: 1px solid #dee2e6;
        }

        /* Select2 Specific Overrides to match the consistent height and styling */
        .select2-container--bootstrap-5 .select2-selection--single {
            height: 38px !important;
            padding: .375rem .75rem;
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: bold;
            box-sizing: border-box;
            position: relative;
            padding-right: 48px; /* Contoh: 38px (panah) + 10px (padding) */
        }

        /* Sesuaikan posisi teks yang dirender di dalam Select2 */
        .select2-container--bootstrap-5 .select2-selection__rendered {
            line-height: 1;
            display: flex;
            align-items: center;
            height: 100%;
            padding-left: 0;
            padding-right: 0; /* Dihapus karena sudah di handle di .select2-selection--single */
            font-weight: bold;
            flex-grow: 1; /* Tambahkan flex-grow untuk mengisi ruang yang tersisa */
        }

        /* Sesuaikan panah dropdown Select2 */
        .select2-container--bootstrap-5 .select2-selection__arrow {
            height: 100%;
            width: 38px;
            top: 0;
            right: 0;
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            background-color: transparent;
            border-left: 1px solid #dee2e6;
            border-top-right-radius: .375rem;
            border-bottom-right-radius: .375rem;
            z-index: 2;

            /* --- Perbaikan untuk menampilkan SVG/Icon kustom --- */
            background-image: url('<?= base_url() ?>assets_new/black_dropdown.svg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: 13px auto;
        }
        /* Sembunyikan elemen <b> yang digunakan Select2 untuk panah default */
        .select2-container--bootstrap-5 .select2-selection__arrow b {
            display: none !important;
        }

        /* Global width for Select2 container */
        .select2-container--bootstrap-5 {
            width: 100% !important;
        }

        /* Internal search field in Select2 dropdown */
        .select2-container--bootstrap-5 .select2-search__field {
            width: 100% !important;
            height: 38px;
            font-size: 14px;
            font-weight: bold;
            box-sizing: border-box;
        }

        /* Make Select2 dropdown options bold */
        .select2-container--bootstrap-5 .select2-results__option {
            font-weight: bold;
            font-size: 14px;
        }

        /* --- Styling for Select2 dropdown list --- */
        .select2-container--open .select2-dropdown {
            border: 1px solid #dee2e6;
            border-top: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .select2-results__options {
            max-height: 200px; /* Batasi tinggi maksimum dropdown, sesuaikan nilainya */
            overflow-y: auto; /* Aktifkan scroll vertikal jika konten melebihi max-height */
            padding: 0; /* Pastikan tidak ada padding ekstra yang mendorong konten */
            margin: 0; /* Pastikan tidak ada margin ekstra */
        }

        /* Hover effect for Select2 dropdown options */
        .select2-container--bootstrap-5 .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #5897fb !important;
            color: white !important;
        }
        
        .chart-wrapper {
          display: flex;
          align-items: center;
          background: #fff;
          padding-bottom: 20px;
        }
    
        .chart-left {
          flex: 0 0 200px;
          text-align: center;
          padding-right: 20px;
          border-right: 2px solid #eee;
        }
    
        .chart-left h1 {
          font-size: 60px;
          font-weight: bold;
          margin: 0;
        }
    
        .chart-left p {
          font-size: 16px;
          font-weight: bold;
          margin: 0;
        }
    
        .chart-right {
          flex-grow: 1;
          padding-left: 20px;
        }
    
        #barSebaran {
          height: 250px;
        }
    
        /* --- END Custom Styling --- */
    </style>
</head>

<body>
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="#"><img src="<?php echo base_url() ?>assets_new/logo.png" alt="DPMPTSP" height="32" class="me-3"></a>
                <div class="me-3 text-white fw-bold custom-font font-montserrat">Potensi Lampung Selatan</div>
            </div>
            <div class="d-flex align-items-center font-montserrat">
                <a class="me-3 text-white fw-bold custom-font nav-link" href="<?php echo base_url() ?>test">Beranda</a>
                <a class="me-3 text-white fw-bold custom-font nav-link" href="<?php echo base_url() ?>test/berita">Berita</a>
                <a class="me-3 text-white fw-bold custom-font nav-link" href="#">Kontak</a>
                <div class="btn btn-light btn-sm fw-bold custom-font hover-blue-btn" onclick="handleLogin()">Login</div>
            </div>
        </div>
    </div>
    <div class="p-4">
        <div class="chart-wrapper">
            <!-- Kiri -->
            <div class="chart-left">
                <h1>5</h1>
                <p>Kecamatan dengan<br> Sebaran Proyek Terbanyak</p>
            </div>

            <!-- Kanan -->
            <div class="chart-right">
                <div id="barSebaran" class="bar-chart" style="max-height: 190px;"></div>
            </div>
        </div>
        <form action="<?= base_url('test/statistik') ?>" method="post" id="filterForm"> <div class="row mb-4 align-items-end">
                <div class="col-md-4">
                    <label for="kecamatan_filter" class="form-label">Filter by Kecamatan:</label>
                    <select class="form-select" id="kecamatan_filter" name="kecamatan_filter">
                        <option value="">Semua Kecamatan</option>
                        <option value="Natar" <?= ($selected_kecamatan == 'Natar') ? 'selected' : '' ?>>
                            Natar
                        </option>
                        <option value="Jati Agung" <?= ($selected_kecamatan == 'Jati Agung') ? 'selected' : '' ?>>
                            Jati Agung
                        </option>
                        <option value="Tanjung Bintang" <?= ($selected_kecamatan == 'Tanjung Bintang') ? 'selected' : '' ?>>
                            Tanjung Bintang
                        </option>
                        <option value="Tanjung Sari" <?= ($selected_kecamatan == 'Tanjung Sari') ? 'selected' : '' ?>>
                            Tanjung Sari
                        </option>
                        <option value="Merbau Mataram" <?= ($selected_kecamatan == 'Merbau Mataram') ? 'selected' : '' ?>>
                            Merbau Mataram
                        </option>
                        <option value="Katibung" <?= ($selected_kecamatan == 'Katibung') ? 'selected' : '' ?>>
                            Katibung
                        </option>
                        <option value="Way Sulan" <?= ($selected_kecamatan == 'Way Sulan') ? 'selected' : '' ?>>
                            Way Sulan
                        </option>
                        <option value="Candi Puro" <?= ($selected_kecamatan == 'Candi Puro') ? 'selected' : '' ?>>
                            Candi Puro
                        </option>
                        <option value="Sidomulyo" <?= ($selected_kecamatan == 'Sidomulyo') ? 'selected' : '' ?>>
                            Sidomulyo
                        </option>
                        <option value="Way Panji" <?= ($selected_kecamatan == 'Way Panji') ? 'selected' : '' ?>>
                            Way Panji
                        </option>
                        <option value="Palas" <?= ($selected_kecamatan == 'Palas') ? 'selected' : '' ?>>
                            Palas
                        </option>
                        <option value="Kalianda" <?= ($selected_kecamatan == 'Kalianda') ? 'selected' : '' ?>>
                            Kalianda
                        </option>
                        <option value="Sragi" <?= ($selected_kecamatan == 'Sragi') ? 'selected' : '' ?>>
                            Sragi
                        </option>
                        <option value="Ketapang" <?= ($selected_kecamatan == 'Ketapang') ? 'selected' : '' ?>>
                            Ketapang
                        </option>
                        <option value="Penengahan" <?= ($selected_kecamatan == 'Penengahan') ? 'selected' : '' ?>>
                            Penengahan
                        </option>
                        <option value="Raja Basa" <?= ($selected_kecamatan == 'Raja Basa') ? 'selected' : '' ?>>
                            Raja Basa
                        </option>
                        <option value="Bakauheni" <?= ($selected_kecamatan == 'Bakauheni') ? 'selected' : '' ?>>
                            Bakauheni
                        </option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Filter by Tanggal:</label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?= !empty($start_date) ? htmlspecialchars($start_date) : '' ?>">
                        <span class="input-group-text">sampai</span>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?= !empty($end_date) ? htmlspecialchars($end_date) : '' ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Temukan</button>
                </div>
            </div>
        </form>
        <div class="row">
            <div class="col-md-3">
                <div class="chart-box-donut">
                    <h5>Uraian Skala Usaha</h5>
                    <?php
                    $skalaUsahaData = $skala_usaha_counts;
                    $totalSkalaUsaha = 0;
                    foreach ($skalaUsahaData as $item) {
                        $totalSkalaUsaha += (int)$item['count'];
                    }
                    if ($totalSkalaUsaha > 0) {
                    ?>
                        <div id="donutSkalaUsaha"></div>
                    <?php
                    } else {
                    ?>
                        <div id="noSkalaUsahaData" style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 190px; color: #6c757d;">
                            <p style="font-weight: bold; font-size: 1.2rem;">Tidak ada Proyek</p>
                            <p>pada Kecamatan dalam rentang waktu ini</p>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-3">
                <div class="chart-box-donut">
                    <h5>Risiko Proyek</h5>
                    <?php
                    $risikoProyekData = $risiko_proyek_counts;
                    $totalRisikoProyek = 0;
                    foreach ($risikoProyekData as $item) {
                        $totalRisikoProyek += (int)$item['count'];
                    }
                    if ($totalRisikoProyek > 0) {
                    ?>
                        <div id="donutRisikoProyek"></div>
                    <?php
                    } else {
                    ?>
                        <div id="noRisikoProyekData" style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 190px; color: #6c757d;">
                            <p style="font-weight: bold; font-size: 1.2rem;">Tidak ada Proyek</p>
                            <p>pada Kecamatan dalam rentang waktu ini</p>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="chart-box-stack">
                    <h5>Perbandingan PMA dan PMDN</h5>
                    <?php
                    $pma_pmdn_data = $pma_pmdn_counts; // Data dari controller
                    $pma_count = 0;
                    $pmdn_count = 0;
                    $lainnya_count = 0;

                    // Loop melalui data dan kumpulkan hitungan untuk setiap kategori
                    foreach ($pma_pmdn_data as $item) {
                        if (isset($item['categorized_status'])) {
                            if ($item['categorized_status'] == 'PMA') {
                                $pma_count = (int)$item['count'];
                            } elseif ($item['categorized_status'] == 'PMDN') {
                                $pmdn_count = (int)$item['count'];
                            } else {
                                $lainnya_count = (int)$item['count'];
                            }
                        } else {
                            if ($item['status_penanaman_modal'] == 'PMA') {
                                $pma_count = (int)$item['count'];
                            } elseif ($item['status_penanaman_modal'] == 'PMDN') {
                                $pmdn_count = (int)$item['count'];
                            } else {
                                $lainnya_count = (int)$item['count'];
                            }
                        }
                    }
                    
                    // Modified: $total_pma_pmdn_all now only sums PMA and PMDN
                    $total_pma_pmdn = $pma_count + $pmdn_count;

                    if ($total_pma_pmdn > 0) { // Render chart hanya jika ada data PMA atau PMDN
                    ?>
                        <div id="stackedModal"></div>
                    <?php
                    } else {
                    ?>
                        <div id="noPMA_PMDNData" style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 250px; color: #6c757d;">
                            <p style="font-weight: bold; font-size: 1.2rem;">Tidak ada Data PMA/PMDN</p>
                            <p>pada Kecamatan dalam rentang waktu ini</p>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="chart-box">
                    <h5>Jenis Proyek Terbanyak per Tahun</h5>
                    <div id="splineJenisProyek"></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <p class="info-title">Total</p>
                    <h1 class="highlight-blue">
                        <?= number_format($total_nib, 0, ',', '.') ?>
                        <span class="nib-text">NIB</span>
                    </h1>
                    <div class="divider-nib">Nomor Induk Berusaha</div>
                    <p class="info-subtext">Terdaftar berdasarkan Lokasi</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <p class="info-title">Total</p>
                    <h1 class="highlight-green">
                        <?= number_format($total_kbli, 0, ',', '.') ?>
                        <span class="kbli-text">KBLI</span>
                    </h1>
                    <div class="divider-kbli">Klasifikasi Baku Lapangan Usaha Indonesia</div>
                    <p class="info-subtext">Tervalidasi</p>
                </div>
            </div>
        </div>

        
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.10-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Initialize Select2 on your dropdown
        $(document).ready(function() {
            $('#kecamatan_filter').select2({
                width: '100%', // Makes Select2 responsive within its parent column
                theme: 'bootstrap-5', // Essential for Bootstrap 5 styling integration
                minimumResultsForSearch: 0,
            });
        });

        // Donut Chart - Skala Usaha
        const skalaUsahaData = <?php echo json_encode($skala_usaha_counts); ?>;
        const skalaUsahaSeries = [];
        const skalaUsahaLabels = [];

        // Map the data to the expected order and handle missing categories
        const skalausahacategoriesOrder = ['Usaha Kecil', 'Usaha Mikro', 'Usaha Menengah', 'Usaha Besar'];
        const skalausahamappedData = {};
        skalaUsahaData.forEach(item => {
            skalausahamappedData[item.skala_usaha] = parseInt(item.count);
        });

        skalausahacategoriesOrder.forEach(category => {
            skalaUsahaLabels.push(category);
            skalaUsahaSeries.push(skalausahamappedData[category] || 0); // Use 0 if category is not found
        });

        new ApexCharts(document.querySelector("#donutSkalaUsaha"), {
            series: skalaUsahaSeries,
            chart: {
                type: 'donut',
                width: 190,
                height: 190
            },
            labels: skalaUsahaLabels,
            plotOptions: {
                pie: {
                    donut: {
                        size: '45%'
                    }
                }
            },
            legend: {
                show: false
            }
        }).render();

        // Donut Chart - Risiko Proyek
        const risikoProyekData = <?php echo json_encode($risiko_proyek_counts); ?>;
        const risikoProyekSeries = [];
        const risikoProyekLabels = [];

        // Map the data to the expected order and handle missing categories
        const categoriesOrder = ['Rendah', 'Menengah Rendah', 'Menengah Tinggi', 'Tinggi'];
        const mappedData = {};
        risikoProyekData.forEach(item => {
            mappedData[item.risiko_proyek] = parseInt(item.count);
        });

        categoriesOrder.forEach(category => {
            risikoProyekLabels.push(category);
            risikoProyekSeries.push(mappedData[category] || 0); // Use 0 if category is not found
        });

        new ApexCharts(document.querySelector("#donutRisikoProyek"), {
            series: risikoProyekSeries,
            chart: {
                type: 'donut',
                width: 190,
                height: 190
            },
            labels: risikoProyekLabels,
            plotOptions: {
                pie: {
                    donut: {
                        size: '45%'
                    }
                }
            },
            legend: {
                show: false
            }
        }).render();

        // Stacked Column 100% - Perbandingan PMA dan PMDN
        const pmaPmdnData = <?php echo json_encode($pma_pmdn_counts); ?>;
        let pmaCount = 0;
        let pmdnCount = 0;
        // let lainnyaCount = 0; // Removed as it's not part of the 100% calculation

        pmaPmdnData.forEach(item => {
            if (item.status_penanaman_modal === 'PMA') { // <--- UBAH KE item.status_penanaman_modal
                pmaCount = parseInt(item.count);
            } else if (item.status_penanaman_modal === 'PMDN') { // <--- UBAH KE item.status_penanaman_modal
                pmdnCount = parseInt(item.count);
            }
            // 'Lainnya' counts are ignored for this specific percentage calculation
        });

        const totalPmaPmdn = pmaCount + pmdnCount; // Total for PMA and PMDN only
        console.log("PMA Count (JS):", pmaCount);
        console.log("PMDN Count (JS):", pmdnCount);
        console.log("Total PMA+PMDN (JS):", totalPmaPmdn);

        if (totalPmaPmdn > 0) { // Render chart only if there is data for PMA or PMDN
            new ApexCharts(document.querySelector("#stackedModal"), {
                series: [{
                    name: 'PMA',
                    data: [pmaCount]
                },
                {
                    name: 'PMDN',
                    data: [pmdnCount]
                }],
                chart: {
                    type: 'bar',
                    height: '100%',
                    stacked: true,
                    stackType: '100%',
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            selection: true,
                            zoom: true,
                            zoomin: true,
                            zoomout: true,
                            pan: true,
                            reset: true
                        },
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px'
                    },
                    formatter: function(val, { seriesIndex, w }) {
                        // Karena stackType: '100%', 'val' sudah merupakan persentase
                        // dalam bentuk angka. Cukup format menjadi 1 desimal dan tambahkan '%'
                        return parseFloat(val).toFixed(1) + '%'; 
                    }
                },
                xaxis: {
                    categories: ['Total'],
                    labels: {
                        show: true,
                        style: {
                            fontSize: '14px',
                            fontWeight: 'bold'
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                    }
                },
                legend: {
                    show: true,
                    position: 'bottom',
                    horizontalAlign: 'center'
                },
                colors: ['#008ffb', '#00e396'] // Only PMA and PMDN colors
            }).render();
        } else {
            document.querySelector("#stackedModal").innerHTML = `
                <div id="noPMA_PMDNData" style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 250px; color: #6c757d;">
                    <p style="font-weight: bold; font-size: 1.2rem;">Tidak ada Data PMA/PMDN</p>
                    <p>pada Kecamatan dalam rentang waktu ini</p>
                </div>
            `;
        }

        // Spline Area Chart (dummy data)
        const splineOptions = {
            series: [{
                    name: 'Proyek A',
                    data: [42, 50, 90, 100, 80, 60, 40, 30]
                },
                {
                    name: 'Proyek B',
                    data: [34, 40, 70, 80, 70, 50, 20, 10]
                }
            ],
            chart: {
                height: '100%',
                type: 'area',
                toolbar: {
                    show: true
                }
            },
            stroke: {
                curve: 'smooth'
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: ['2017', '2018', '2019', '2020', '2021', '2022', '2023', '2024']
            },
            legend: {
                show: true
            }
        };
        new ApexCharts(document.querySelector("#splineJenisProyek"), splineOptions).render();


        // Horizontal Bar Chart (dummy data)
        const data = [453, 248, 229, 145, 64];
        const categories = ['Natar', 'Kalianda', 'Bakauheni', 'Katibung', 'Candipuro'];
        const total = data.reduce((acc, val) => acc + val, 0);
        
        new ApexCharts(document.querySelector("#barSebaran"), {
            series: [{
                data: data
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                }
            },
            grid: {
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 5,
                    right: 0
                }
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: '60%',
                    distributed: true,
                }
            },
            colors: ['#008ffb', '#00e396', '#feb019', '#008ffb', '#00e396'],
            dataLabels: {
                enabled: true,
                style: {
                    colors: ['#fff'],
                    fontWeight: 'bold'
                },
                formatter: function(val, opts) {
                    const category = categories[opts.dataPointIndex];
                    const percent = ((val / total) * 100).toFixed(1);
                    return `${category}  ${percent}%`;
                }
            },
            xaxis: {
                categories: categories,
                labels: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    show: true,
                    style: {
                        fontWeight: 'bold'
                    }
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function(val) {
                        return `${val} proyek`;
                    }
                }
            },
            legend: {
                show: false
            }
        }).render();

        
        
    </script>
</body>

</html>