<div class="modal fade" id="sectorModal" tabindex="-1" aria-labelledby="sectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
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
                            <th>Sektor</th>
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

<script>
    // Fungsi untuk menampilkan data berdasarkan filter dan mengisi modal
    function showSectorData(selectedSector) {
        // Ambil nilai kecamatan dan kelurahan yang dipilih
        const selectedKecamatan = kecamatan_span.textContent !== 'Kecamatan' ? kecamatan_span.textContent : null;
        const selectedKelurahan = kelurahan_span.textContent !== 'Kelurahan' ? kelurahan_span.textContent : null;

        // Filter data berdasarkan pilihan
        const filteredData = markersData.filter(data => {
            const sectorMatch = data.sektor === selectedSector;
            const kecamatanMatch = !selectedKecamatan || data.kecamatan === selectedKecamatan;
            const kelurahanMatch = !selectedKelurahan || data.kelurahan === selectedKelurahan;

            return sectorMatch && kecamatanMatch && kelurahanMatch;
        });

        // Dapatkan referensi ke elemen tabel body dan judul modal
        const tableBody = document.getElementById('sectorTableBody');
        const modalTitle = document.getElementById('sectorModalLabel');

        // Kosongkan isi tabel sebelum menambahkan data baru
        tableBody.innerHTML = '';

        if (filteredData.length > 0) {
            // Iterasi melalui data yang difilter dan tambahkan ke tabel
            filteredData.forEach((data, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${data.sektor}</td>
                    <td>${data.kecamatan}${data.kelurahan ? ', ' + data.kelurahan : ''}</td>
                    <td>${data.lat.toFixed(6)}, ${data.lng.toFixed(6)}</td>
                    <td>${data.popup.replace(/<[^>]*>/g, '')}</td>
                `;
                tableBody.appendChild(row);
            });

            // Update judul modal dengan informasi sektor dan lokasi
            let titleText = `Detail ${selectedSector}`;
            if (selectedKecamatan) {
                titleText += ` - ${selectedKecamatan}`;
                if (selectedKelurahan) {
                    titleText += `, ${selectedKelurahan}`;
                }
            }
            modalTitle.textContent = titleText;

            // Tampilkan modal
            const modal = new bootstrap.Modal(document.getElementById('sectorModal'));
            modal.show();
        } else {
            // Tampilkan pesan jika tidak ada data yang cocok
            let alertMessage = `Tidak ada data untuk sektor ${selectedSector}`;
            if (selectedKecamatan) {
                alertMessage += ` di kecamatan ${selectedKecamatan}`;
                if (selectedKelurahan) {
                    alertMessage += `, kelurahan ${selectedKelurahan}`;
                }
            }
            alert(alertMessage);
        }
    }
</script>