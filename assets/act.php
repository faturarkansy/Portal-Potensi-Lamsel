<script type="text/javascript">

$(document).ready(function(){
	
    $('#daftar').DataTable();

    $('.tgl').datetimepicker({
        //timepicker:false,
        format:'Y-m-d H:i:s',
        formatDate:'Y-m-d H:i:s',
    });
    
    var base_url = '<?=base_url()?>';

    $('#no_search').DataTable( {
          "searching": false
        } );

    });

</script>