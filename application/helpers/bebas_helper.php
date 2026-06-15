<!-- untuk melihat login sama hak akses -->
<!-- tambahin bebas di autoload helper -->
<?php

function is_logged_in()
{
	$ci = get_instance();
	if (!$ci->session->userdata('email')) {
		redirect('test');
	}
	
// 	$menu = $ci->uri->segment(1);
// 	if ($menu == "assets_new" || !$ci->session->userdata('email')) {
// 			redirect('test/index');
// 	}
	
	
	// else {
	// 	$role_id = $ci->session->userdata('role_id');
	// 	$menu = $ci->uri->segment(1);
	// 	$login = $ci->uri->segment(0);

	// 	if ($role_id == 'Petugas HTL' && $menu == "admin") {
	// 		redirect('user');
	// 	} else if ($role_id == '2' && $menu == "mahasiswa") {
	// 		redirect('user');
	// 	} else if ($role_id == '9' && $menu == "admin") {
	// 		redirect('mahasiswa');
	// 	} else if ($role_id == '9' && $menu == "pegawai") {
	// 		redirect('mahasiswa');
	// 	} else if ($role_id == '1' && $menu == "pegawai") {
	// 		redirect('admin');
	// 	} else if ($role_id == '1' && $menu == "mahasiswa") {
	// 		redirect('admin');
	// 	} else if ($role_id == '1' && $menu == "") {
	// 		redirect('admin');
	// 	}
	//  		else if ($role_id == '1' && !$menu) {
	// 		redirect('admin');
	// 	}
	// }
}
?>
