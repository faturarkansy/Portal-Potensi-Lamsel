</div> <!-- container-fluid -->
</div>

<footer class="footer">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				© 2025 Potensi Lamsel V2 <span class="d-none d-sm-inline-block"></span>
			</div>
		</div>
	</div>
</footer>
</div>
<!-- end main content-->

</div>
<!-- END layout-wrapper -->



<!-- JAVASCRIPT -->



<script src="<?= base_url('assets_new/dashboard/'); ?>libs/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/metismenu/metisMenu.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/simplebar/simplebar.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/node-waves/waves.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/jquery-sparkline/jquery.sparkline.min.js"></script>



<!--Morris Chart-->
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/morris.js/morris.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/raphael/raphael.min.js"></script>


<!-- App js -->
<!-- select 2 -->
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/select2/js/select2.min.js"></script>





<!-- Required datatable js -->
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>





<!-- Buttons examples -->
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
















<script src="<?= base_url('assets_new/dashboard/'); ?>libs/jszip/jszip.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>\








<script src="<?= base_url('assets_new/dashboard/'); ?>libs/spectrum-colorpicker2/spectrum.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/admin-resources/bootstrap-filestyle/bootstrap-filestyle.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>
<!-- Responsive examples -->
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<!-- Datatable init js -->
<script src="<?= base_url('assets_new/dashboard/'); ?>js/admin/pages/datatables.init.js"></script>






<script src="<?= base_url('assets_new/dashboard/'); ?>js/admin/pages/form-advanced.init.js"></script>
<script src="<?= base_url('assets_new/dashboard/'); ?>js/admin/app.js"></script>








<script type="text/javascript">
	$('#nama_pegawai').on('input', function() {
		var value = $(this).val();
		document.getElementById("id_pegawai").value = $('#dpg [value="' + value + '"]').data('customvalue');
		document.getElementById("unit").value = $('#dpg [value="' + value + '"]').data('customvalue');
	});
</script>

<script>
	var exampleModal = document.getElementById('pegawai')
	exampleModal.addEventListener('show.bs.modal', function(event) {
		// Button that triggered the modal
		var button = event.relatedTarget
		// Extract info from data-bs-* attributes
		var recipient = button.getAttribute('data-bs-whatever')
		// If necessary, you could initiate an AJAX request here
		// and then do the updating in a callback.
		//
		// Update the modal's content.
		var modalTitle = exampleModal.querySelector('.modal-title')
		var modalBodyInput = exampleModal.querySelector('.modal-body input')

		modalTitle.textContent = 'New message to ' + recipient
		modalBodyInput.value = recipient
	})
</script>

            <script>
$(document).ready(function() {
  $('#staticBackdrop').on('shown.bs.modal', function () {
    $('#id_kecamatan').select2({
      dropdownParent: $('#staticBackdrop')
    });
  });
});
</script>

 <script>
$(document).ready(function() {
  $('.modal').on('shown.bs.modal', function () {
    $(this).find('.select2-kelurahan').select2({
      dropdownParent: $(this)
    });
  });
});
</script>

<script>
$(document).ready(function() {
  $('.modal').on('shown.bs.modal', function () {
    $(this).find('.select2').each(function() {
      // Optional: destroy dulu kalau sudah pernah init
      if ($(this).hasClass("select2-hidden-accessible")) {
        $(this).select2('destroy');
      }
      $(this).select2({
        dropdownParent: $(this).closest('.modal')
      });
    });
  });
});
</script>




<!-- Sweet alert init js-->




<!--tinymce js-->
<script src="<?= base_url('assets_new/dashboard/'); ?>libs/tinymce/tinymce.min.js"></script>

<!-- init js -->
<script src="<?= base_url('assets_new/dashboard/'); ?>js/admin/pages/form-editor.init.js"></script>
        <!-- App js -->
<script src="<?= base_url('assets_new/dashboard/'); ?>js/admin/app.js"></script>





<script type="text/javascript">
        $(document).ready(function() {
            $('#dataproyek').DataTable({
                "processing": true, // Menampilkan indikator loading
                "serverSide": true, // Aktifkan server-side processing
                "destroy": true,  // Hancurkan DataTable yang sudah ada
                "ajax": {
                    "url": "<?php echo site_url('proyek/get_data'); ?>", // URL untuk mengambil data
                    "type": "POST",
                    "timeout": 5000// Gunakan metode POST
                },
                "columns": [
                    { "data": "id_proyek" }, 
                    { "data": "jenis_proyek" }, 
                    { "data": "nib" }, 
                    { "data": "nama_perusahaan" },
                    { "data": "tanggal_terbit_oss" }, 
                    { "data": "status_penanaman_modal" }, 
                    { "data": "jenis_perusahaan" },
                    { "data": "risiko_proyek" }, 
                    { "data": "nama_proyek" },
                    { "data": "skala_usaha" }, 
                    { "data": "alamat_usaha" }, 
                    { "data": "kab_kota" },
                    { "data": "kecamatan_usaha" },
                    { "data": "kelurahan_usaha" },
                    { "data": "longitude" },
                    { "data": "latitude" },
                    { "data": "tanggal_pengajuan_proyek" },
                    { "data": "kbli" },
                    { "data": "judul_kbli" },
                    { "data": "sektor_pembina" },
                    { "data": "nama_user" },
                    { "data": "email" },
                    { "data": "no_telepon" },
                    { "data": "luas_tanah" },
                    { "data": "satuan_tanah" },
                    { "data": "jumlah_investasi" },
                    { "data": "tki" },
                    { "data": "status" },
                    { 
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `<a href="<?php echo site_url('proyek/detail/'); ?>${row.id_proyek}" class="btn btn-primary btn-sm">Lihat Detail</a>`;
                        }
                    }
                ]
            });
        });
    </script>
    
    
<script type="text/javascript">
        $(document).ready(function() {
            $('#permintaan').DataTable({
                "processing": true, // Menampilkan indikator loading
                "serverSide": true, // Aktifkan server-side processing
                "destroy": true,  // Hancurkan DataTable yang sudah ada
                "ajax": {
                    "url": "<?php echo site_url('PermintaanInvestasi/get_data'); ?>", // URL untuk mengambil data
                    "type": "POST",
                    "timeout": 5000// Gunakan metode POST
                },
                "columns": [
                    { "data": "id" }, 
                    { "data": "tanggal_dibuat" }, 
                    { "data": "nama" }, 
                    { "data": "estimasi_area" }, 
                    { "data": "perusahaan" }, 
                    { "data": "lokasi" }, 
                    { "data": "email" }, 
                    { "data": "sektor_investasi" }, 
                    { "data": "nomor_telepon" }, 
                    { "data": "informasi_dibutuhkan" }, 
                    { "data": "sektor_perusahaan" }, 
                    { "data": "catatan_tambahan" }, 
                    { "data": "status" }, 
                    { 
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `<a href="<?php echo site_url('PermintaanInvestasi/detail/'); ?>${row.id}" class="btn btn-primary btn-sm">Lihat Detail</a>`;
                        }
                    }
                ]
            });
        });
    </script>





</body>

</html>
