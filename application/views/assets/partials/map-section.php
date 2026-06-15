<div id="map" style="height: 440px; margin-bottom: 30px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);">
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
            <img src="<?= base_url() ?>assets_new/arrow.svg" alt="Toggle Sidebar" id="toggle-icon" class="toggle-icon">
        </button>
    </div>
    
    <div class="sorting-sektor">
        <div class="kecamatan-dropdown" id="kecamatan-dropdown">
            <span id="kecamatan-terpilih" class="text-terpotong">Kecamatan</span>
            <img src="<?= base_url() ?>assets_new/black_dropdown.svg" alt="Dropdown Icon" class="dropdown-icon" height="13">
            <div class="kecamatan-list" id="kecamatan-list">
                <input type="text" placeholder="Cari kecamatan" id="search-kecamatan" class="kecamatan-input w-full px-2 py-1 border rounded mb-2">
                <div class="kecamatan-opsi">
                    <div><input type="checkbox" class="checkbox" data-value="All">All</div>
                    <div><input type="checkbox" class="checkbox" data-value="Null">Null</div>
                    <div><input type="checkbox" class="checkbox" data-value="Natar">Natar</div>
                    <div><input type="checkbox" class="checkbox" data-value="Tanjung-bintang">Tanjung Bintang</div>
                    <div><input type="checkbox" class="checkbox" data-value="Kalianda">Kalianda</div>
                    <div><input type="checkbox" class="checkbox" data-value="Sidomulyo">Sidomulyo</div>
                    <div><input type="checkbox" class="checkbox" data-value="Katibung">Katibung</div>
                    <div><input type="checkbox" class="checkbox" data-value="Penengahan">Penengahan</div>
                    <div><input type="checkbox" class="checkbox" data-value="Palas">Palas</div>
                    <div><input type="checkbox" class="checkbox" data-value="Jati-agung">Jati Agung</div>
                    </div>
                
            </div>
        </div>

        <div class="kelurahan-dropdown" id="kelurahan-dropdown">
            <span style="margin-right: 8px;">Kelurahan</span>
            <img src="<?= base_url() ?>assets_new/black_dropdown.svg" alt="Dropdown Icon" class="dropdown-icon" height="13">
            <div class="kelurahan-list" id="kelurahan-list">
            </div>
        </div>
        <button class="cari-button" id="cari-button">Cari</button>
    </div>
    <div class="sorting-checkbox">
        <div class="peta-potensi">
            <input type="checkbox" id="investation-checkbox" class="checkbox" checked/> Investation Existi
        </div>
        <div class="titik-sebaran">
            <input type="checkbox" class="checkbox" /> Titik Sebaran
        </div>
    </div>
</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        // Toggle sidebar functionality
        const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebarContainer = document.getElementById('sidebar-container');
    const toggleIcon = document.getElementById('toggle-icon');

    sidebarToggle.addEventListener('click', function () {
        sidebarContainer.classList.toggle('collapsed');
    toggleIcon.classList.toggle('rotated');
        });

    // Event listener untuk tombol Cari
    const cariButton = document.getElementById('cari-button');
    const messageContainer = document.getElementById('message-container');
    const sectorsList = document.getElementById('sectors-list');

    cariButton.addEventListener('click', function() {
        // Reset semua radio button
        document.querySelectorAll('.sector-radio').forEach(radio => {
            radio.checked = false;
        });

    // Tampilkan daftar sektor
    messageContainer.style.display = 'none';
    sectorsList.style.display = 'block';

    // Update pesan jika ada filter kecamatan/kelurahan
    const selectedKecamatan = kecamatan_span.textContent !== 'Kecamatan' ? kecamatan_span.textContent : null;
    const selectedKelurahan = kelurahan_span.textContent !== 'Kelurahan' ? kelurahan_span.textContent : null;

    if (selectedKecamatan || selectedKelurahan) {
        const filterInfo = document.createElement('div');
    filterInfo.className = 'filter-info';
    filterInfo.style.color = 'white';
    filterInfo.style.marginTop = '10px';
    filterInfo.style.fontWeight = 'bold';

    let filterText = 'Pilih Sektor di : ';
    if (selectedKecamatan) filterText += `Kecamatan ${selectedKecamatan}`;
    if (selectedKelurahan) filterText += `, Kelurahan ${selectedKelurahan}`;

    filterInfo.textContent = filterText;

    // Hapus info filter sebelumnya jika ada
    const oldFilterInfo = document.querySelector('.filter-info');
    if (oldFilterInfo) oldFilterInfo.remove();

    sectorsList.insertBefore(filterInfo, sectorsList.firstChild);
    }
});

    // Event listener untuk radio button sektor
    const radioButtons = document.querySelectorAll('.sector-radio');
            radioButtons.forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.checked) {
                const selectedSector = this.nextElementSibling.textContent.trim();

                // Map label radio ke nilai sektor di markersData
                const sectorMap = {
                    "Sektor Pertanian, Kehutanan, dan Perikanan": "Pertanian, Kehutanan, dan Perikanan",
                    "Sektor Pertambangan dan Penggalian": "Pertambangan dan Penggalian",
                    "Sektor Industri Pengolahan": "Industri Pengolahan",
                    "Sektor Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin": "Pengadaan Listrik, Gas, Uap/Air Panas Dan Udara Dingin",
                    "Sektor Konstruksi": "Konstruksi"
                    // Tambahkan mapping lainnya jika perlu
                };

                const sectorValue = sectorMap[selectedSector] || selectedSector;

                // Tampilkan data dengan filter kecamatan/kelurahan yang aktif
                showSectorData(sectorValue);
            }
        });
});

        });

    const kecamatanKelurahanMap = {
        "Katibung": ["Babatan", "Karya Tunggal", "Neglasari"],
    "Natar": ["Bandarejo", "Banjarnegeri", "Branti Raya"],
    "Tanjung Bintang": ["Budi Lestari", "Galih Lunik", "Jati Baru"],
    "Candipuro": ["Batuliman Indah", "Banyumas", "Beringin Kencana"],
    "Bakauheni": ["Bakauheni", "Hatta", "Kelawi", "Semanak", "Totoharjo"],
    "Sidomulyo": ["Girikarto", "Giriklopomulyo", "Hargomulyo"],
    "Palas": ["Bali Agung", "Bangunan", "Bandan Hurip"]
};

    // Script untuk Dropdown-Kecamatan
    const kecamatan_dropdown = document.getElementById('kecamatan-dropdown');
    const kecamatan_list = document.getElementById('kecamatan-list');
    const kecamatan_span = kecamatan_dropdown.querySelector('span');
    const searchKecamatanInput = document.getElementById('search-kecamatan'); // Ambil elemen input pencarian
    const kecamatanOpsiDiv = document.querySelector('.kecamatan-opsi'); // Ambil div yang berisi opsi kecamatan

    // Script untuk Dropdown-Kelurahan
    const kelurahan_dropdown = document.getElementById('kelurahan-dropdown');
    const kelurahan_list = document.getElementById('kelurahan-list');
    const kelurahan_span = kelurahan_dropdown.querySelector('span');

    // Event listener untuk kecamatan dropdown
    kecamatan_dropdown.addEventListener('click', function (e) {
        e.stopPropagation();
    kecamatan_list.style.display = kecamatan_list.style.display === 'block' ? 'none' : 'block';
});

    // Tambahkan di event listener kelurahan_dropdown
    kelurahan_dropdown.addEventListener('click', function (e) {
    if (kecamatan_span.textContent === 'Kecamatan') {
        alert('Pilih Kecamatan terlebih dahulu');
    return;
    }
    e.stopPropagation();
    kelurahan_list.style.display = kelurahan_list.style.display === 'block' ? 'none' : 'block';
});

    // Close dropdowns when clicking outside
    document.addEventListener('click', function () {
        kecamatan_list.style.display = 'none';
    kelurahan_list.style.display = 'none';
});

// Event listener untuk memilih kecamatan
document.querySelectorAll('.kecamatan-opsi > div').forEach(item => {
        item.addEventListener('click', function () {
            const selectedKecamatan = this.textContent.trim();
            // Handle "All" and "Null" separately if they are selected
            if (selectedKecamatan === "All" || selectedKecamatan === "Null") {
                kecamatan_span.textContent = 'Kecamatan'; // Reset text if "All" or "Null" is selected for main display
                // Logic to handle "All" or "Null" filter for map
                // You might want to update a hidden input or global variable here
            } else {
                kecamatan_span.textContent = selectedKecamatan;
            }
            
            kecamatan_list.style.display = 'none';
            updateKelurahanDropdown(selectedKecamatan);
        });
});
    const kelurahanDropdownButton = document.getElementById('kelurahan-dropdown');
    kelurahanDropdownButton.addEventListener('click', function () {
        kecamatan_list.style.display = 'none';
});



// Event listener untuk memilih kelurahan
document.querySelectorAll('.kelurahan-opsi > div').forEach(item => {
        item.addEventListener('click', function () {
            const selectedKelurahan = this.textContent.trim();
            kelurahan_span.textContent = selectedKelurahan;
            kelurahan_list.style.display = 'none';
        });
});
    const kecamatanDropdownButton = document.getElementById('kecamatan-dropdown');
    kecamatanDropdownButton.addEventListener('click', function () {
        kelurahan_list.style.display = 'none';
});

    // Fungsi untuk mengupdate dropdown kelurahan berdasarkan kecamatan yang dipilih
    function updateKelurahanDropdown(kecamatan) {
        // Kosongkan dropdown kelurahan
        kelurahan_list.innerHTML = '';
    kelurahan_span.textContent = 'Kelurahan';

    // Jika kecamatan ada di mapping, tambahkan kelurahannya
    if (kecamatanKelurahanMap[kecamatan]) {
        kecamatanKelurahanMap[kecamatan].forEach(kelurahan => {
            const div = document.createElement('div');
            div.textContent = kelurahan;
            kelurahan_list.appendChild(div);

            // Tambahkan event listener untuk item kelurahan yang baru dibuat
            div.addEventListener('click', function () {
                kelurahan_span.textContent = kelurahan;
                kelurahan_list.style.display = 'none';
            });
        });
    } else {
        // Jika kecamatan tidak ada di mapping, tampilkan pesan
        const div = document.createElement('div');
    div.textContent = 'Tidak ada kelurahan';
    kelurahan_list.appendChild(div);
    }
}

    // Titik Sebaran Checkbox
    document.addEventListener('DOMContentLoaded', function () {
    const titikSebaranCheckbox = document.getElementById('titik-sebaran-checkbox');

    // Misalkan markers adalah array yang menyimpan semua marker di peta
    const markers = []; // Gantilah ini dengan array marker yang kamu miliki
    const map = L.map('map').setView([latitude, longitude], zoomLevel); // Inisialisasi peta, ganti dengan nilai yang sesuai

    // Function untuk menambahkan marker ke array
    function addMarker(lat, lon) {
        const marker = L.marker([lat, lon]).addTo(map);
    markers.push(marker);
    }

    // Function untuk menghilangkan semua marker
    function hideMarkers() {
        markers.forEach(marker => {
            map.removeLayer(marker); // Menghilangkan marker dari peta
        });
    }

    // Function untuk menampilkan semua marker
    function showMarkers() {
        markers.forEach(marker => {
            marker.addTo(map); // Menambahkan marker kembali ke peta
        });
    }

    // Event listener untuk checkbox "Titik Sebaran"
    titikSebaranCheckbox.addEventListener('change', function () {
        if (this.checked) {
        hideMarkers(); // Menyembunyikan marker saat checkbox dicentang
        } else {
        showMarkers(); // Menampilkan marker kembali saat checkbox tidak dicentang
        }
    });

    // Menambahkan beberapa marker contoh (gantilah dengan data marker yang sesuai)
    addMarker(-5.397, 105.264); // Contoh koordinat
    addMarker(-5.400, 105.260); // Contoh koordinat
});


// // Tambahkan di fungsi updateKelurahanDropdown
// if (kecamatanKelurahanMap[kecamatan]) {
//     kelurahan_dropdown.classList.remove('disabled');
// } else {
//     kelurahan_dropdown.classList.add('disabled');
// }

// ------------- Kode untuk fitur pencarian pada dropdown kecamatan -------------
searchKecamatanInput.addEventListener('keyup', function() {
    const searchTerm = searchKecamatanInput.value.toLowerCase();
    const kecamatanItems = kecamatanOpsiDiv.querySelectorAll('div');

    kecamatanItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.style.display = 'block'; // Tampilkan item jika cocok
        } else {
            item.style.display = 'none';  // Sembunyikan item jika tidak cocok
        }
    });
});
</script>