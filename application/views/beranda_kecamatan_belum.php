<?php $this->load->helper('url'); ?>
<style>
    <?php include('style.css'); ?>
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- Loading Screen & topbar -->
    <?php require 'assets/partials/navbar.php'; ?>
    <!-- Update Hero Section & Bupati Section -->
    <?php require 'assets/partials/update_hero_bupati.php'; ?>
    <!-- Hero Section with Logo and Title -->
    <!-- ?php require 'assets/partials/hero.php'; ? -->
    <!-- Bupati Wabupati Profile & Video Section -->
    <!-- ?php require 'assets/partials/bupati.php'; ? -->
    <!-- Navigation Tabs -->
    <?php require 'assets/partials/menu-tabs.php'; ?>
    <!-- Map Content -->
    <div id="map" style="height: 490px; margin-bottom: 30px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);">
        <div class="sidebar-wrapper" id="sidebar-container">
            <div class="map-sidebar" id="sidebar">
                <h5 class="sidebar-title" id="judul-sebaran">Sebaran Titik Usaha</h5>
                <hr>
                <div class="message-container" id="message-container">
                    <h5 class="message-title">Tidak ada inputan !!</h5>
                    <p class="message-description">Lakukan filtering pada peta untuk mendapatkan klasifikasi data</p>
                </div>
                <div class="sectors-list" id="sectors-list">
                    <!-- Radio Button Semua Sektor -->
                    <label class="sector-item">
                        <input type="radio" name="sector" class="sector-radio" value="semua" checked>
                        <span class="sector-label">Semua Sektor</span>
                    </label>

                    <!-- Daftar Sektor dari Database -->
                    <?php if (!empty($sektor_list)): ?>
                        <?php foreach ($sektor_list as $sektor): ?>
                            <label class="sector-item">
                                <input type="radio" name="sector" class="sector-radio" value="<?= html_escape($sektor['deskripsi_sektor']) ?>">
                                <span class="sector-label"><?= html_escape($sektor['deskripsi_sektor']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">Tidak ada data sektor tersedia</p>
                    <?php endif; ?>
                </div>
            </div>
            <button id="sidebar-toggle" class="sidebar-toggle">
                <img src="<?= base_url() ?>assets_new/arrow.svg" alt="Toggle Sidebar" id="toggle-icon" class="toggle-icon">
            </button>
        </div>

        <div class="sorting-sektor">
            <div class="kecamatan-dropdown" id="kecamatan-dropdown">
                <span style="margin-right: 8px;">Kecamatan</span>
                <img src="<?= base_url() ?>assets_new/black_dropdown.svg" alt="Dropdown Icon" class="dropdown-icon" height="13">
                <div class="kecamatan-list" id="kecamatan-list">
                    <div class="input-wrapper">
                        <input type="text" placeholder="Cari kecamatan" id="search-kecamatan" class="kecamatan-input w-full px-2 py-1 border rounded mb-2">
                        <span class="clear-icon" id="clear-kecamatan">&times;</span>
                    </div>

                    <div class="kecamatan-opsi">
                        <div><input type="radio" name="kecamatan" class="kecamatan-radio" value="semua" checked> Semua</div>
                        <?php if (!empty($kecamatan_list)): ?>
                            <?php foreach ($kecamatan_list as $kecamatan): ?>
                                <div>
                                    <input type="radio" name="kecamatan" class="kecamatan-radio" value="<?= html_escape($kecamatan['kecamatan_usaha']) ?>">
                                    <?= html_escape($kecamatan['kecamatan_usaha']) ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Tidak ada data kecamatan tersedia</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="kelurahan-dropdown" id="kelurahan-dropdown" style="display:none;">
                <span style="margin-right: 8px;">Kelurahan</span>
                <img src="<?= base_url() ?>assets_new/black_dropdown.svg" alt="Dropdown Icon" class="dropdown-icon" height="13">
                <div class="kelurahan-list" id="kelurahan-list" style="display:none;">

                    <div class="input-wrapper">
                        <input type="text" placeholder="Cari kelurahan" id="search-kelurahan" class="kelurahan-input w-full px-2 py-1 border rounded mb-2">
                        <span class="clear-icon" id="clear-kelurahan">&times;</span>
                    </div>

                    <div class="kelurahan-opsi">
                        <!-- Daftar kelurahan akan diisi via JavaScript -->
                    </div>
                </div>
            </div>
            <!-- <button class="cari-button" id="cari-button">Cari</button> -->
        </div>
        <div class="sorting-checkbox">
            <div class="peta-potensi">
                <input type="checkbox" id="investation-checkbox" class="checkbox" checked /> Investation Existing
            </div>
            <!--<div class="titik-sebaran">-->
            <!--    <input type="checkbox" class="checkbox" /> Titik Sebaran-->
            <!--</div>-->
        </div>
    </div>

    <!-- Carousel Section -->
    <?php require 'assets/partials/carousel.php'; ?>

    <!-- Form Section -->

    <div class="container form-investasi">
        <div class="form-header">
            <h1>Permintaan Investasi</h1>
            <p>Pada bagian ini, Anda dapat memberi tahu kami tentang informasi apa yang ingin Anda miliki atau perlukan terkait investasi di Kabupaten Lampung Selatan</p>
        </div>

        <div class="form-container">
            <!-- Notifikasi AJAX -->

            <!-- Notifikasi PHP (jika ada) -->
            <?php if ($this->session->flashdata('status')): ?>
                <div class="alert alert-<?= $this->session->flashdata('status') ?> alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('message') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form id="formInvestasi" class="needs-validation" novalidate>
                <div class="row g-3">
                    <!-- Kolom 1 -->
                    <div class="col-md-6">
                        <!-- Nama -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                            <div class="invalid-feedback">
                                Harap isi nama Anda
                            </div>
                        </div>

                        <!-- Perusahaan -->
                        <div class="mb-3">
                            <label for="perusahaan" class="form-label">Perusahaan</label>
                            <input type="text" class="form-control" id="perusahaan" name="perusahaan">
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">
                                Harap isi email yang valid
                            </div>
                        </div>

                        <!-- Sektor Investasi -->
                        <div class="mb-3">
                            <label for="sektor_investasi" class="form-label">Sektor Investasi <span class="text-danger">*</span></label>
                            <select class="form-select" id="sektor_investasi" name="sektor_investasi" required>
                                <option value="">Pilih sektor investasi</option>
                                <option value="Agriculture">Agriculture</option>
                                <option value="Perikanan">Perikanan</option>
                                <option value="Energi">Energi</option>
                                <option value="Industri">Industri</option>
                                <option value="Manufacture">Manufacture</option>
                                <option value="Tourism">Tourism</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Lainnya">Lainnya</option>
                                <!-- Tambahkan opsi lainnya sesuai kebutuhan -->
                            </select>
                            <div class="invalid-feedback">
                                Harap pilih sektor investasi
                            </div>
                        </div>
                    </div>

                    <!-- Kolom 2 -->
                    <div class="col-md-6">
                        <!-- Estimasi Area -->
                        <div class="mb-3">
                            <label for="estimasi_area" class="form-label">Estimasi Area (Ha)</label>
                            <input type="number" class="form-control" id="estimasi_area" name="estimasi_area"
                                step="0.1" min="0">
                            <div class="invalid-feedback">
                                Harap isi angka yang valid
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <select class="form-select" id="lokasi" name="lokasi" required>
                                <option value="">Pilih lokasi</option>
                                <?php foreach ($kecamatan_lamsel as $kcma): ?>
                                    <option value="<?= html_escape($kcma['id_kecamatan']) ?>"><?= html_escape($kcma['nama_kecamatan']) ?></option>
                                <?php endforeach; ?>
                                <!-- Tambahkan opsi lainnya sesuai dengan wilayah Lampung Selatan -->
                            </select>
                            <div class="invalid-feedback">
                                Harap pilih lokasi
                            </div>
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="mb-3">
                            <label for="nomor_telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon" required>
                            <div class="invalid-feedback">
                                Harap isi nomor telepon
                            </div>
                        </div>

                        <!-- Sektor Perusahaan -->
                        <div class="mb-3">
                            <label for="sektor_perusahaan" class="form-label">Sektor Perusahaan <span class="text-danger">*</span></label>
                            <select class="form-select" id="sektor_perusahaan" name="sektor_perusahaan" required>
                                <option value="">Pilih sektor perusahaan Anda</option>
                                <option value="Agriculture">Agriculture</option>
                                <option value="Perikanan">Perikanan</option>
                                <option value="Energi">Energi</option>
                                <option value="Industri">Industri</option>
                                <option value="Manufacture">Manufacture</option>
                                <option value="Tourism">Tourism</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Lainnya">Lainnya</option>
                                <!-- Tambahkan opsi lainnya -->
                            </select>
                            <div class="invalid-feedback">
                                Harap pilih sektor perusahaan
                            </div>
                        </div>
                    </div>

                    <!-- Baris Bawah (Full Width) -->
                    <div class="col-12">
                        <!-- Informasi yang Dibutuhkan -->
                        <div class="mb-3">
                            <label for="informasi_dibutuhkan" class="form-label">Informasi yang Dibutuhkan <span class="text-danger">*</span></label>
                            <select class="form-select" id="informasi_dibutuhkan" name="informasi_dibutuhkan" required>
                                <option value="">Pilih informasi yang dibutuhkan</option>
                                <option value="Perizinan">Proses Perizinan</option>
                                <option value="Lahan">Ketersediaan Lahan</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Insentif">Insentif Investasi</option>
                                <option value="Lainnya">Lainnya</option>
                                <!-- Tambahkan opsi lainnya -->
                            </select>
                            <div class="invalid-feedback">
                                Harap pilih informasi yang dibutuhkan
                            </div>
                        </div>

                        <!-- Catatan Tambahan -->
                        <div class="mb-3">
                            <label for="catatan_tambahan" class="form-label">Catatan Tambahan</label>
                            <textarea class="form-control" id="catatan_tambahan" name="catatan_tambahan" rows="3"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <!-- Tombol Submit -->

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <span id="btnText">Kirim Permintaan</span>
                            <span id="btnLoading" class="spinner-border spinner-border-sm ms-2" style="display: none;"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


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
        // const map = L.map('map', {
        //     center: [-5.547536, 105.303935],
        //     zoom: 10,
        //     zoomControl: false,
        //     maxZoom: 20 // tambahkan ini
        // });
        const map = L.map('map', {
            center: [-5.547536, 105.303935],
            zoom: 10,
            maxZoom: 20
        });


        map.on('moveend', () => {
            console.log('Map move ended. Current center:', map.getCenter(), 'Zoom:', map.getZoom());
            // Log jika ada perubahan yang tak terduga
            setTimeout(() => {
                console.log('Center after moveend (after delay):', map.getCenter());
            }, 500);
        });

        const openStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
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


        const kelurahanInput = document.getElementById('search-kelurahan');
        const kelurahanClearButton = document.getElementById('clear-kelurahan');

        // Event saat pengguna mengetik di input kelurahan
        kelurahanInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const options = document.querySelectorAll('.kelurahan-opsi div');

            options.forEach(option => {
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchValue) ? 'flex' : 'none';
            });

            kelurahanClearButton.style.display = this.value ? 'block' : 'none';
        });

        // Event saat tombol × diklik
        kelurahanClearButton.addEventListener('click', function(e) {
            e.stopPropagation(); // Cegah penutupan dropdown
            kelurahanInput.value = '';
            kelurahanInput.dispatchEvent(new Event('input')); // Trigger ulang pencarian
            kelurahanInput.focus();
            this.style.display = 'none';
        });


        const searchInput = document.getElementById('search-kecamatan');
        const clearButton = document.getElementById('clear-kecamatan');

        // Event saat pengguna mengetik
        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const options = document.querySelectorAll('.kecamatan-opsi div');

            options.forEach(option => {
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchValue) ? 'flex' : 'none';
            });

            clearButton.style.display = this.value ? 'block' : 'none';
        });

        clearButton.addEventListener('click', function(e) {
            e.stopPropagation(); // ← mencegah event click bubble keluar dan menutup dropdown
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
            this.style.display = 'none';
        });



        // Fungsi untuk search kecamatan (tetap sama)
        document.getElementById('search-kelurahan').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const options = document.querySelectorAll('.kelurahan-opsi div');

            options.forEach(option => {
                const text = option.textContent.toLowerCase();
                if (text.includes(searchValue)) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        });

        // Script untuk filter sektor (diperbarui)
        document.addEventListener('DOMContentLoaded', function() {
            const filters = {
                sektor: 'semua',
                kecamatan: 'semua',
                kelurahan: 'semua' // Tambahkan filter kelurahan
            };

            // Event untuk filter sektor
            document.querySelectorAll('.sector-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        filters.sektor = this.value;
                        applyFilters();
                    }
                });
            });

            // Event untuk filter kecamatan (diperbarui)
            document.querySelectorAll('.kecamatan-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        const kecamatan = this.value;
                        filters.kecamatan = kecamatan;

                        // Kelola tampilan dropdown kelurahan
                        const kelurahanDropdown = document.getElementById('kelurahan-dropdown');
                        if (kecamatan === 'semua') {
                            kelurahanDropdown.style.display = 'none';
                            filters.kelurahan = 'semua';
                        } else {
                            kelurahanDropdown.style.display = 'block';
                            fetchKelurahan(kecamatan);
                        }

                        applyFilters();
                    }
                });
            });

            document.addEventListener("DOMContentLoaded", function() {
                const kecamatanRadios = document.querySelectorAll('.kecamatan-radio');
                const kelurahanList = document.querySelector('.kelurahan-opsi');
                const kelurahanDropdown = document.getElementById("kelurahan-dropdown");
                const kelurahanListBox = document.getElementById("kelurahan-list");


                kecamatanRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        const selectedKecamatan = this.value;

                        // Reset kelurahan
                        const kelurahanList = document.querySelector('.kelurahan-opsi');
                        kelurahanList.innerHTML = '<p class="text-muted">Pilih kecamatan terlebih dahulu</p>';
                        document.getElementById("kelurahan-dropdown").style.display = "none";
                        document.getElementById("kelurahan-list").style.display = "none";

                        // Panggil fungsi pindah map (jika ada)
                        if (typeof pindahMap === 'function') {
                            pindahMap(selectedKecamatan);
                        }
                    });
                });

                // 🟡 Auto-trigger event untuk radio yang sudah dicentang (saat pertama load)
                const checkedRadio = document.querySelector('.kecamatan-radio:checked');
                if (checkedRadio) {
                    checkedRadio.dispatchEvent(new Event('change'));
                }
            });


            function fetchKelurahan(kecamatan) {
                fetch(`<?= site_url('map/get_kelurahan') ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `kecamatan=${encodeURIComponent(kecamatan)}`
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        window.kelurahanList = data; // PERBAIKAN: Isi variabel global
                        console.log('Isi window.kelurahanList setelah fetch:', window.kelurahanList); // Tambahkan ini untuk debug
                        const kelurahanListElement = document.querySelector('.kelurahan-opsi');
                        kelurahanListElement.innerHTML = '';

                        // Tambahkan opsi default "Semua"
                        const semuaOption = document.createElement('div');
                        semuaOption.innerHTML = `
            <input type="radio" name="kelurahan" class="kelurahan-radio" value="semua" checked>
            Semua
        `;
                        kelurahanListElement.appendChild(semuaOption);

                        // Tambahkan opsi kelurahan
                        data.forEach(item => {
                            const option = document.createElement('div');
                            option.innerHTML = `
                <input type="radio" name="kelurahan" class="kelurahan-radio" 
                           value="${item.kelurahan_usaha}">
                ${item.kelurahan_usaha}
            `;
                            kelurahanListElement.appendChild(option);
                        });

                        // Tampilkan dropdown kelurahan
                        document.getElementById('kelurahan-list').style.display = 'block';

                        // Event listener untuk kelurahan
                        document.querySelectorAll('.kelurahan-radio').forEach(radio => {
                            radio.addEventListener('change', function() {
                                if (this.checked) {
                                    filters.kelurahan = this.value;
                                    applyFilters();

                                    // Jika bukan "Semua", lakukan zoom ke kelurahan
                                    if (this.value !== 'semua') {
                                        zoomToKelurahan(this.value);
                                    }
                                }
                            });
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching kelurahan:', error);
                        document.querySelector('.kelurahan-opsi').innerHTML = '<div>Gagal memuat data kelurahan</div>';
                    });
            }

            //baru untuk mengatasi nilai latitude dan longitude yang aneh pada kelurahan yang di pilih
            let lastZoomedKelurahan = null;
            let lastZoomTime = 0;

            // Fungsi validasi koordinat
            function isValidCoordinate(value) {
                return typeof value === 'string' &&
                    !value.includes(',') &&
                    !isNaN(parseFloat(value)) &&
                    isFinite(value);
            }

            // Fungsi ambil titik representatif pertama yang valid
            function getRepresentativeCoordinate(dataList, anomalyCollector) {
                for (const item of dataList) {
                    const lat = item.latitude;
                    const lng = item.longitude;

                    if (isValidCoordinate(lat) && isValidCoordinate(lng)) {
                        return {
                            avg_latitude: parseFloat(lat).toFixed(8),
                            avg_longitude: parseFloat(lng).toFixed(8)
                        };
                    } else {
                        anomalyCollector.push({
                            ...item,
                            reason: 'Invalid coordinate'
                        });
                    }
                }

                // Jika tidak ada yang valid
                return {
                    avg_latitude: '0.00000000',
                    avg_longitude: '0.00000000'
                };
            }

            // Proses data kelurahan dari database (window.kelurahanList)
            (function processKelurahanData() {
                const rawKelurahanList = window.kelurahanList; // Data awal dari database

                const grouped = {};
                const anomalyCollector = [];

                rawKelurahanList.forEach(item => {
                    const kel = item.kelurahan_usaha;
                    if (!grouped[kel]) grouped[kel] = [];
                    grouped[kel].push(item);
                });

                // Hitung data representatif dan simpan hasil akhir
                window.kelurahanList = Object.entries(grouped).map(([kelurahan, items]) => {
                    const {
                        avg_latitude,
                        avg_longitude
                    } = getRepresentativeCoordinate(items, anomalyCollector);
                    return {
                        kelurahan_usaha: kelurahan,
                        avg_latitude,
                        avg_longitude
                    };
                });

                // Optional: log data anomali
                if (anomalyCollector.length > 0) {
                    console.warn('Data kelurahan dengan koordinat anomali:', anomalyCollector);
                }
            })();



            // let lastZoomedKelurahan = null;

            // 
            function zoomToKelurahan(kelurahan) {
                console.log('Fungsi zoomToKelurahan dipanggil untuk kelurahan:', kelurahan);

                // Cek apakah kelurahan yang sama sudah dipilih sebelumnya
                if (lastZoomedKelurahan === kelurahan) {
                    console.log('Kelurahan ini sudah di-zoom, tidak perlu zoom lagi');
                    return;
                }

                const kelurahanData = window.kelurahanList.find(item => item.kelurahan_usaha === kelurahan);
                console.log('Data kelurahan yang ditemukan:', kelurahanData);

                if (
                    kelurahanData &&
                    kelurahanData.latitude_desa &&
                    kelurahanData.longitude_desa &&
                    kelurahanData.latitude_desa !== '0.00000000' &&
                    kelurahanData.longitude_desa !== '0.00000000'
                ) {
                    const latitude = parseFloat(kelurahanData.latitude_desa);
                    const longitude = parseFloat(kelurahanData.longitude_desa);

                    const currentCenter = map.getCenter();
                    const tolerance = 0.0001;
                    const latDiff = Math.abs(latitude - currentCenter.lat);
                    const lngDiff = Math.abs(longitude - currentCenter.lng);

                    if (latDiff > tolerance || lngDiff > tolerance) {
                        console.log('Perbedaan signifikan, menggunakan flyTo...');
                        map.flyTo([latitude, longitude], 16, {
                            duration: 0.5
                        });
                        lastZoomTime = Date.now();
                    } else {
                        console.log('Perbedaan kecil, menggunakan setView...');
                        map.setView([latitude, longitude], 16);
                    }

                    // Tampilkan pin untuk kelurahan yang dipilih
                    showKelurahanMarker(kelurahanData);

                    // Menyimpan kelurahan yang terakhir di-zoom
                    lastZoomedKelurahan = kelurahan;
                } else {
                    console.warn(`Tidak ada data koordinat yang valid untuk kelurahan: ${kelurahan}`);

                    // Fallback view
                    if (filters && filters.kecamatan && filters.kecamatan !== 'semua') {
                        console.log('Fallback ke tampilan kecamatan');
                        map.setView([-5.547536, 105.303935], 12);
                    } else {
                        console.log('Fallback ke tampilan default');
                        map.setView([-5.547536, 105.303935], 10);
                    }
                }
            }


            // Fungsi untuk menampilkan marker berdasarkan data kelurahan
            // function showKelurahanMarker(kelurahanData) {
            //     if (!kelurahanData || !kelurahanData.avg_latitude || !kelurahanData.avg_longitude) {
            //         console.warn('Data kelurahan tidak lengkap untuk menampilkan marker');
            //         return;
            //     }

            //     // Bersihkan marker sebelumnya jika ada
            //     if (window.markersGroup) {
            //         map.removeLayer(window.markersGroup);
            //     }

            //     window.markersGroup = L.layerGroup().addTo(map);

            //     const latitude = parseFloat(kelurahanData.avg_latitude);
            //     const longitude = parseFloat(kelurahanData.avg_longitude);

            //     // Buat custom icon untuk kelurahan
            //     let markerIcon;

            //     try {
            //         // Coba gunakan getCustomIcon jika tersedia
            //         markerIcon = getCustomIcon('kelurahan');
            //     } catch (error) {
            //         // Jika tidak tersedia, gunakan icon default
            //         markerIcon = L.icon({
            //             iconUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-icon.png',
            //             iconSize: [25, 41],
            //             iconAnchor: [12, 41],
            //             popupAnchor: [1, -34]
            //         });
            //     }

            //     const marker = L.marker([latitude, longitude], { icon: markerIcon });

            //     marker.bindPopup(`
            //         <b>Kelurahan ${kelurahanData.kelurahan_usaha}</b><br>
            //         <small>Koordinat: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}</small>
            //     `);

            //     marker.addTo(window.markersGroup);

            //     console.log(`Marker kelurahan ditampilkan pada koordinat: ${latitude}, ${longitude}`);
            // }

            function showKelurahanMarker(kelurahanData) {
                if (!kelurahanData || !kelurahanData.latitude_desa || !kelurahanData.longitude_desa) {
                    console.warn('Data kelurahan tidak lengkap untuk menampilkan marker');
                    return;
                }

                // Bersihkan marker sebelumnya jika ada
                if (window.markersGroup) {
                    map.removeLayer(window.markersGroup);
                }

                window.markersGroup = L.layerGroup().addTo(map);

                const latitude = parseFloat(kelurahanData.latitude_desa);
                const longitude = parseFloat(kelurahanData.longitude_desa);

                // Buat custom icon untuk kelurahan
                let markerIcon;

                try {
                    // Coba gunakan getCustomIcon jika tersedia
                    markerIcon = getCustomIcon('kelurahan');
                } catch (error) {
                    // Jika tidak tersedia, gunakan icon default
                    markerIcon = L.icon({
                        iconUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-icon.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34]
                    });
                }

                const marker = L.marker([latitude, longitude], {
                    icon: markerIcon
                });

                marker.bindPopup(`  
        <b>Kelurahan ${kelurahanData.kelurahan_usaha}</b><br>
        <small>Koordinat: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}</small>
    `);

                marker.addTo(window.markersGroup);

                console.log(`Marker kelurahan ditampilkan pada koordinat: ${latitude}, ${longitude}`);
            }


            // let lastZoomTime = 0;

            function updateMapMarkers(data, suppressZoom = false) {
                const LAMPUNG_BOUNDS = {
                    minLat: -6.5,
                    maxLat: -3.5,
                    minLng: 103.5,
                    maxLng: 106.5
                };

                // Pastikan data tidak null atau undefined
                if (!data || data.length === 0) {
                    console.warn('Data kosong, tidak ada marker yang akan ditampilkan');
                    return;
                }

                const uniqueSectors = [...new Set(data.map(item => item.deskripsi_sektor).filter(Boolean))];
                console.log('Daftar Sektor dalam Data:', uniqueSectors);

                if (window.markersGroup) {
                    map.removeLayer(window.markersGroup);
                }

                window.markersGroup = L.layerGroup().addTo(map);

                const validMarkers = data
                    .map(proyek => {
                        // Periksa apakah proyek memiliki koordinat yang valid
                        if (!proyek || !proyek.latitude || !proyek.longitude) {
                            console.error('Koordinat invalid atau tidak lengkap:', proyek ? proyek.id : 'unknown', proyek ? proyek.nama_proyek : 'unknown');
                            return null;
                        }

                        const lat = parseFloat(proyek.latitude);
                        const lng = parseFloat(proyek.longitude);

                        if (isNaN(lat) || isNaN(lng)) {
                            console.error('Koordinat invalid:', proyek.id, proyek.nama_proyek);
                            return null;
                        }

                        const isInLampung = (
                            lat >= LAMPUNG_BOUNDS.minLat &&
                            lat <= LAMPUNG_BOUNDS.maxLat &&
                            lng >= LAMPUNG_BOUNDS.minLng &&
                            lng <= LAMPUNG_BOUNDS.maxLng
                        );

                        if (!isInLampung) {
                            console.warn('Di luar Lampung:', proyek.id, lat, lng);
                            return null;
                        }

                        return {
                            ...proyek,
                            lat,
                            lng
                        };
                    })
                    .filter(Boolean);

                console.log(`Valid: ${validMarkers.length}/${data.length}`);

                const markers = [];

                validMarkers.forEach(proyek => {
                    try {
                        // Pastikan deskripsi_sektor tidak undefined
                        if (!proyek.deskripsi_sektor) {
                            console.warn('Sektor tidak didefinisikan untuk proyek:', proyek.id, proyek.nama_proyek);
                            proyek.deskripsi_sektor = 'Lainnya'; // Beri nilai default
                        }

                        const icon = getCustomIcon(proyek.deskripsi_sektor);

                        const marker = L.marker([proyek.lat, proyek.lng], {
                            icon
                        });
                        marker.proyek = proyek;

                        marker.bindPopup(`
                <b>${proyek.nama_proyek || 'Tidak ada nama'}</b><br>
                <small>Sektor: ${proyek.deskripsi_sektor || 'Tidak ada sektor'}</small><br>
                <small>Kelurahan: ${proyek.kelurahan_usaha || 'Tidak ada kelurahan'}</small><br>
                <small>Investasi: Rp${parseInt(proyek.jumlah_investasi || 0).toLocaleString()}</small>
            `);

                        marker.on('click', () => {
                            map.flyTo(marker.getLatLng(), 16, {
                                duration: 0.5,
                                easeLinearity: 0.25
                            });
                        });

                        marker.addTo(window.markersGroup);
                        markers.push(marker);
                    } catch (error) {
                        console.error('Gagal membuat marker:', proyek.id, error);
                    }
                });

                if (!suppressZoom) {
                    const timeSinceZoom = Date.now() - (lastZoomTime || 0);
                    if (timeSinceZoom < 1000) {
                        console.log('Melewati auto-zoom karena baru saja di-zoom ke kelurahan');
                        return;
                    }

                    const lastCenter = map.getCenter();

                    if (markers.length === 1) {
                        const target = markers[0].getLatLng();
                        const distance = Math.abs(target.lat - lastCenter.lat) + Math.abs(target.lng - lastCenter.lng);
                        if (distance > 0.01) {
                            map.flyTo(target, 16, {
                                duration: 0.5
                            });
                        } else {
                            map.setView(target, 16);
                        }
                    } else if (markers.length > 1) {
                        const allKelurahans = new Set(validMarkers.map(p => p.kelurahan_usaha));
                        if (allKelurahans.size === 1) {
                            // Zoom to average location of all markers in the kelurahan
                            const avgLat = validMarkers.reduce((sum, p) => sum + p.lat, 0) / validMarkers.length;
                            const avgLng = validMarkers.reduce((sum, p) => sum + p.lng, 0) / validMarkers.length;
                            console.log(`Zooming to kelurahan center: ${avgLat}, ${avgLng}`);
                            map.setView([avgLat, avgLng], 17);
                        } else {
                            // Zoom to fit all markers
                            const group = new L.featureGroup(markers);
                            map.flyToBounds(group.getBounds(), {
                                padding: [50, 50],
                                maxZoom: 14,
                                duration: 0.5
                            });
                        }
                    } else {
                        console.warn('Tidak ada marker valid');
                        map.setView([-5.547536, 105.303935], 10); // Default view
                    }
                } else {
                    console.log('Zoom dibatalkan karena suppressZoom = true');
                }
            }

            // Fungsi apply filter (diperbarui)
            function applyFilters() {
                const params = new URLSearchParams();

                // Tambahkan parameter filter hanya jika bukan 'semua'
                if (filters.sektor !== 'semua') params.append('sektor', filters.sektor);
                if (filters.kecamatan !== 'semua') params.append('kecamatan', filters.kecamatan);
                if (filters.kelurahan !== 'semua') params.append('kelurahan', filters.kelurahan);

                fetch(`<?= site_url('map/filter_proyek') ?>?${params}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        updateMapMarkers(data);
                        updateTitle();
                    })
                    .catch(error => {
                        console.error('Error applying filters:', error);
                        // Tambahkan penanganan error yang sesuai
                    });
            }

            // Fungsi update judul (diperbarui)
            function updateTitle() {
                let title = "Sebaran Titik Usaha";

                if (filters.sektor !== 'semua') {
                    const sektorLabel = document.querySelector(`.sector-radio[value="${filters.sektor}"]`).nextElementSibling.textContent;
                    // title += ` - Sektor: ${sektorLabel}`;
                }

                if (filters.kecamatan !== 'semua') {
                    title += ` - ${filters.kecamatan}`;
                }

                // if (filters.kelurahan !== 'semua') {
                //     title += ` - Kel: ${filters.kelurahan}`;
                // }

                document.getElementById('judul-sebaran').textContent = title;
            }

            // Inisialisasi peta (tetap sama)
            // const map = L.map('map').setView([-5.547536, 105.303935], 10);
            // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            // window.markersGroup = L.layerGroup().addTo(map);
        });



        function getCustomIcon(sektor) {
            const basePath = '<?= base_url() ?>assets_new/';
            console.log('Memproses sektor:', sektor); // Debug 1

            const sectorMap = {
                'pertanian': 'A.svg',
                'kehutanan': 'A.svg',
                'perikanan': 'A.svg',
                'pertambangan': 'B.svg',
                'penggalian': 'B.svg',
                'industri': 'C.svg',
                'pengolahan': 'C.svg',
                'konstruksi': 'F.svg',
                'perdagangan': 'G.svg',
                'eceran': 'G.svg',
                'reparasi': 'G.svg',
                'pengangkutan': 'H.svg',
                'pergudangan': 'H.svg',
                'akomodasi': 'I.svg',
                'makan minum': 'I.svg',
                'informasi': 'J.svg',
                'komunikasi': 'J.svg',
                'pendidikan': 'P.svg',
                'aktivitas n': 'N.svg',
                'kesehatan': 'Q.svg',
                'sosial': 'Q.svg',
                'profesional': 'M.svg',
                'ilmiah': 'M.svg',
                'teknis': 'M.svg',
                'jasa lainnya': 'S.svg'
            };

            const normalizedSektor = sektor.toLowerCase().trim();
            console.log('Sektor normalisasi:', normalizedSektor); // Debug 2

            let iconFile = 'E.svg'; // Default

            // Cek semua kemungkinan
            for (const [key, value] of Object.entries(sectorMap)) {
                if (normalizedSektor.includes(key)) {
                    iconFile = value;
                    console.log(`Match ditemukan: ${key} -> ${value}`); // Debug 3
                    break;
                }
            }

            console.log('Ikon akhir:', iconFile); // Debug 4
            return L.divIcon({
                className: 'custom-marker',
                html: `<img src="${basePath}${iconFile}" alt="${sektor}" 
               onerror="this.onerror=null;this.src='${basePath}E.svg'">`,
                iconSize: [50, 70],
                iconAnchor: [25, 70]
            });
        }

        // Script Leaflet
        // const if (map !== undefined && map !== null) {
        //     map.remove();
        //     document.getElementById('map').innerHTML = "";
        // }
        // const map = L.map('map', {
        //     center: [-5.547536, 105.303935],
        //     zoom: 10,
        //     zoomControl: false
        // });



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

        // Mapping data Kepala dan Wakil Camat
        const camatData = {
            "Kalianda": {
                kepala: "Budi Santoso",
                wakil: "Andi Saputra"
            },
            "Katibung": {
                kepala: "Dewi Lestari",
                wakil: "Rian Kurniawan"
            },
            "Way Sulan": {
                kepala: "Agus Wijaya",
                wakil: "Linda Sari"
            },
            "Way Panji": {
                kepala: "Slamet Riyadi",
                wakil: "Tika Maharani"
            },
            "Palas": {
                kepala: "Hendra Gunawan",
                wakil: "Dian Safitri"
            },
            "Penengahan": {
                kepala: "Siti Aminah",
                wakil: "Arif Pratama"
            },
            "Jati Agung": {
                kepala: "Ahmad Fauzi",
                wakil: "Nurul Huda"
            },
            "Tanjung Bintang": {
                kepala: "Bambang Setiawan",
                wakil: "Yulia Rahma"
            },
            "Tanjung Sari": {
                kepala: "Rahmat Hidayat",
                wakil: "Fitria Sari"
            },
            "Candi Puro": {
                kepala: "Surya Dharma",
                wakil: "Mega Indah"
            },
            "Raja Basa": {
                kepala: "Ismail Hasan",
                wakil: "Dina Ayu"
            },
            "Bakauheni": {
                kepala: "Bayu Saputra",
                wakil: "Lina Marlina"
            },
            "Natar": {
                kepala: "Heri Susanto",
                wakil: "Siska Amalia"
            },
            "Sidomulyo": {
                kepala: "Fadli Anwar",
                wakil: "Maya Sari"
            },
            "Sragi": {
                kepala: "Anang Sutrisno",
                wakil: "Rika Putri"
            },
            "Ketapang": {
                kepala: "Dedi Kurniawan",
                wakil: "Sari Melati"
            },
            "Merbau Mataram": {
                kepala: "Taufik Hidayat",
                wakil: "Reni Kusuma"
            }
        };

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

        const allowedNames = ["Kalianda", "Katibung", "Way Sulan", "Way Panji", "Palas", "Penengahan", "Jati Agung",
            "Tanjung Bintang", "Tanjung Sari", "Candi Puro", "Raja Basa", "Bakauheni", "Natar", "Sidomulyo", "Sragi", "Ketapang", "Merbau Mataram"
        ];

        // Simpan semua polygon ke array
        const polygons = [];

        allAreas.forEach(area => {
            if (allowedNames.includes(area.objek_name)) {
                const coordinates2D = area.coordinates.map(coord => [coord[1], coord[0]]); // lat, lng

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
                        color = "black";
                }

                const polygon = L.polygon(coordinates2D, {
                    color: color,
                    weight: 2,
                    opacity: 0.4,
                    fillOpacity: 0.4
                });

                const camatInfo = camatData[area.objek_name];

                const popupContent = `
            <div style="width: 300px; text-align: center;">
                <img src="<?= base_url() ?>assets_new/banner-peta-potensi.png" alt="Banner" style="width: 100%; border-radius: 10px 10px 0 0;">
                <div style="background: white; padding: 5px; border-radius: 0 0 10px 10px; text-align: left; font-size: 9px; font-family: 'Montserrat', sans-serif;">
                    <p style="margin: 5px 0;"><strong>Kecamatan:</strong> ${area.objek_name}</p>
                    <p style="margin: 5px 0;"><strong>Kepala Camat:</strong> ${camatInfo ? camatInfo.kepala : '-'}</p>
                    <p style="margin: 5px 0;"><strong>Wakil Camat:</strong> ${camatInfo ? camatInfo.wakil : '-'}</p>
                </div>
            </div>
        `;

                polygon.bindPopup(popupContent);

                // Simpan polygon ke array
                polygons.push(polygon);
            }
        });

        // Buat LayerGroup dari semua polygons
        const polygonsGroup = L.layerGroup(polygons).addTo(map); // langsung ditambahkan saat awal load

        // Event untuk checkbox
        const investationCheckbox = document.getElementById('investation-checkbox');
        investationCheckbox.addEventListener('change', function() {
            if (this.checked) {
                polygonsGroup.addTo(map); // Tampilkan semua polygon
            } else {
                polygonsGroup.removeFrom(map); // Hapus semua polygon dari map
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

        zoomIn.addEventListener('click', function() {
            console.log('Zoom In');
            // Implement zoom in functionality here
        });

        zoomOut.addEventListener('click', function() {
            console.log('Zoom Out');
            // Implement zoom out functionality here
        });
    </script>


    <script>
        // var map;
        // Script untuk Sidebar
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar functionality
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarContainer = document.getElementById('sidebar-container');
            const toggleIcon = document.getElementById('toggle-icon');
            const messageContainer = document.getElementById('message-container');
            const sectorsList = document.getElementById('sectors-list');


            sidebarToggle.addEventListener('click', function() {
                sidebarContainer.classList.toggle('collapsed');
                toggleIcon.classList.toggle('rotated');
            });

            // Tampilkan daftar sektor
            messageContainer.style.display = 'none';
            sectorsList.style.display = 'block';


            // Event listener untuk radio button sektor
            const radioButtons = document.querySelectorAll('.sector-radio');
            radioButtons.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        const selectedSector = this.nextElementSibling.textContent.trim();

                        // Map label radio ke nilai sektor di markersData
                        const sectorMap = {
                            // "Sektor Pertanian, Kehutanan, dan Perikanan": "Pertanian, Kehutanan, dan Perikanan",
                            // "Sektor Pertambangan dan Penggalian": "Pertambangan dan Penggalian",
                            // "Sektor Industri Pengolahan": "Industri Pengolahan",
                            // "Sektor Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin": "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin",
                            // "Sektor Konstruksi": "Konstruksi"
                            // Tambahkan mapping lainnya jika perlu
                        };

                        const sectorValue = sectorMap[selectedSector] || selectedSector;

                        // Tampilkan data dengan filter kecamatan/kelurahan yang aktif
                        // showSectorData(sectorValue);

                        // document.getElementById('judul-sebaran').textContent = `Sebaran ${selectedSector}`;
                    }
                });
            });
        });




        // Ambil semua elemen
        const kecamatan_dropdown = document.querySelector('.kecamatan-dropdown');
        const kecamatan_span = document.querySelector('.kecamatan-dropdown span');
        const kecamatan_list = document.querySelector('.kecamatan-list');
        const kecamatan_input = document.querySelector('.kecamatan-input');
        const kecamatan_opsi_container = document.querySelector('.kecamatan-opsi');
        const kelurahan_dropdown = document.querySelector('.kelurahan-dropdown');
        const kelurahan_span = document.querySelector('.kelurahan-dropdown span');
        const kelurahan_list = document.querySelector('.kelurahan-list');
        const kelurahan_input = document.querySelector('.kelurahan-input');
        const kelurahan_opsi_container = document.querySelector('.kelurahan-opsi');

        // Mapping Kecamatan - Kelurahan
        const kecamatanKelurahanMap = {
            "Katibung": ["Babatan", "Karya Tunggal", "Neglasari"],
            "Natar": ["Bandarejo", "Banjarnegeri", "Branti Raya"],
            "Tanjung Bintang": ["Budi Lestari", "Galih Lunik", "Jati Baru"],
            "Candipuro": ["Batuliman Indah", "Banyumas", "Beringin Kencana"],
            "Bakauheni": ["Bakauheni", "Hatta", "Kelawi", "Semanak", "Totoharjo"],
            "Sidomulyo": ["Girikarto", "Giriklopomulyo", "Hargomulyo"],
            "Palas": ["Bali Agung", "Bangunan", "Bandan Hurip"]
        };


        // Buka tutup kecamatan_list saat klik dropdown
        kecamatan_dropdown.addEventListener('click', function(e) {
            kecamatan_list.style.display = (kecamatan_list.style.display === 'block') ? 'none' : 'block';
            kelurahan_list.style.display = 'none'; // Tutup kelurahan list kalau buka kecamatan
            e.stopPropagation(); // Supaya klik di dropdown tidak trigger document click
        });

        // Buka tutup kelurahan_list saat klik dropdown
        kelurahan_dropdown.addEventListener('click', function(e) {
            kelurahan_list.style.display = (kelurahan_list.style.display === 'block') ? 'none' : 'block';
            kecamatan_list.style.display = 'none'; // Tutup kecamatan list kalau buka kelurahan
            e.stopPropagation();
        });

        // Klik diluar -> Tutup semua list
        document.addEventListener('click', function(e) {
            if (!kecamatan_dropdown.contains(e.target)) {
                kecamatan_list.style.display = 'none';
            }
            if (!kelurahan_dropdown.contains(e.target)) {
                kelurahan_list.style.display = 'none';
            }
        });

        // Supaya klik di input "Cari Kecamatan" tidak menutup list
        kecamatan_input.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        kelurahan_input.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Tangani klik pada checkbox opsi di kecamatan_list
        kecamatan_opsi_container.addEventListener('click', function(e) {
            e.stopPropagation();
            const target = e.target;

            if (target.tagName === 'INPUT' && target.type === 'checkbox') {
                const value = target.getAttribute('data-value');

                if (value === 'all') {
                    // Klik All
                    kecamatan_span.textContent = 'All';
                    kecamatan_list.style.display = 'none';
                    kelurahan_list.innerHTML = '';
                    kelurahan_span.textContent = 'Kelurahan';
                    for (const kecamatan in kecamatanKelurahanMap) {
                        kecamatanKelurahanMap[kecamatan].forEach(kelurahan => {
                            const div = document.createElement('div');
                            div.textContent = kelurahan;
                            kelurahan_list.appendChild(div);

                            div.addEventListener('click', function() {
                                kelurahan_span.textContent = kelurahan;
                                kelurahan_list.style.display = 'none';
                            });
                        });
                    }
                } else if (value === 'null') {
                    // Klik Null
                    kecamatan_opsi_container.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
                    kecamatan_span.textContent = 'Kecamatan';
                    kelurahan_list.innerHTML = '';
                    kelurahan_span.textContent = 'Kelurahan';
                    // Tidak tutup kecamatan_list saat klik Null
                } else {
                    // Klik kecamatan biasa
                    if (target.checked) {
                        const selectedText = target.parentElement.textContent.trim();
                        kecamatan_span.textContent = selectedText;
                        kecamatan_list.style.display = 'none';

                        // Update kelurahan sesuai kecamatan
                        updateKelurahanDropdown(selectedText);
                    }
                }
            }
        });

        // Update daftar kelurahan saat kecamatan dipilih
        function updateKelurahanDropdown(kecamatan) {
            kelurahan_list.innerHTML = '';
            kelurahan_span.textContent = 'Kelurahan';

            const kelurahanArray = kecamatanKelurahanMap[kecamatan] || [];
            kelurahanArray.forEach(kelurahan => {
                const div = document.createElement('div');
                div.textContent = kelurahan;
                kelurahan_list.appendChild(div);

                div.addEventListener('click', function() {
                    kelurahan_span.textContent = kelurahan;
                    kelurahan_list.style.display = 'none';
                });
            });
        }
    </script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            const form = $('#formInvestasi');
            const btnSubmit = $('#btnSubmit');
            const btnText = $('#btnText');
            const btnLoading = $('#btnLoading');

            form.on('submit', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation(); // ⬅⬅ ini penting mencegah submit ganda

                console.log('Submit form triggered'); // ← Debug log

                if (!form[0].checkValidity()) {
                    e.stopPropagation();
                    form.addClass('was-validated');
                    return;
                }

                btnSubmit.prop('disabled', true);
                btnText.text('Mengirim...');
                btnLoading.show();

                $.ajax({
                    url: '<?= site_url('PermintaanInvestasi/simpan_ajax'); ?>',
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function(data) {
                        resetButton();
                        showNotification(data.status, data.message);

                        if (data.status === 'success') {
                            form[0].reset();
                            form.removeClass('was-validated');
                            form.find('.is-invalid').removeClass('is-invalid');
                        } else if (data.errors) {
                            displayFieldErrors(data.errors);
                        }
                    },
                    error: function(xhr, status, error) {
                        resetButton();
                        console.error('AJAX Error:', error);
                        console.log(xhr.responseText);
                        showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
                    }
                });
            });

            function resetButton() {
                btnSubmit.prop('disabled', false);
                btnText.text('Kirim Permintaan');
                btnLoading.hide();
            }

            function showNotification(status, message) {
                Swal.fire({
                    icon: status === 'success' ? 'success' : 'error',
                    title: status === 'success' ? 'Berhasil!' : 'Gagal!',
                    text: message,
                    timer: 4000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }

            function displayFieldErrors(errors) {
                form.find('.is-invalid').removeClass('is-invalid');
                $.each(errors, function(fieldName, errorMessage) {
                    const field = $('#' + fieldName);
                    if (field.length) {
                        field.addClass('is-invalid');
                        const feedback = field.next('.invalid-feedback');
                        if (feedback.length) {
                            feedback.text(errorMessage);
                        }
                    }
                });
            }
        });
    </script>

</body>

</html>