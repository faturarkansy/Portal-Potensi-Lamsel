<!doctype html>
<html lang="en">

<head>

	<meta charset="utf-8" />
	<title>Potensi Lamsel</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
	<meta content="Themesbrand" name="author" />
	<!-- App favicon -->
	<link rel="shortcut icon" href="#">

	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

	<!-- DataTables -->
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" /> 

	<!-- select 2-->
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
	<link href="<?= base_url('assets_new/dashboard/'); ?>libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

	<!-- Bootstrap Css -->
	<link href="<?= base_url('assets_new/dashboard/'); ?>css/admin/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
	<!-- Icons Css -->
	<link href="<?= base_url('assets_new/dashboard/'); ?>css/admin/icons.min.css" rel="stylesheet" type="text/css" />
	<!-- App Css-->
	<link href="<?= base_url('assets_new/dashboard/'); ?>css/admin/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

</head>
<script>
	function toggleField(hideObj, showObj) {
		hideObj.disabled = true;
		hideObj.style.display = 'none';
		showObj.disabled = false;
		showObj.style.display = 'inline';
		showObj.focus();
	}
</script>

<body data-topbar="dark">

	<!-- Begin page -->
	<div id="layout-wrapper">

		<header id="page-topbar">
			<div class="navbar-header">
				<div class="d-flex">
					<!-- LOGO -->

					<div class="navbar-brand-box">
						<a href="#" class="logo logo-light text-white" style="font-size: 20px;">
							<span class="logo-sm">
								Admin
							</span>
							<span class="logo-lg">
								Admin
							</span>
						</a>
					</div>

					<button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect vertical-menu-btn">
						<i class="mdi mdi-menu"></i>
					</button>

				</div>

				<div class="d-flex">
					<div class="dropdown d-none d-lg-inline-block">
						<button type="button" class="btn header-item noti-icon waves-effect">
							<a class="text-white">Admin</a>
						</button>
					</div>

					<div class="dropdown d-inline-block">
						<button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<img class="rounded-circle header-profile-user" src="<?= base_url('assets_new/dashboard/'); ?>images/admin/users/user-8.jpg" alt="Header Avatar">
						</button>
						<div class="dropdown-menu dropdown-menu-end">
							<a class="dropdown-item text-danger" href="<?= base_url('auth/logout'); ?>"><i class="mdi mdi-power font-size-17 text-muted align-middle me-1 text-danger"></i> Logout</a>
						</div>
					</div>

				</div>
			</div>
		</header>

		<!-- ========== Left Sidebar Start ========== -->
		<div class="vertical-menu">

			<div data-simplebar class="h-100">

				<!--- Sidemenu -->
				<div id="sidebar-menu">
					<!-- Left Menu Start -->
					<ul class="metismenu list-unstyled" id="side-menu">
						<li>
							<a href="<?= base_url('authv2/'); ?>" class="waves-effect">
								<i class="mdi mdi-view-dashboard"></i>
								<span>Dashboard</span>
							</a>
						</li>
						
						<li>
							<a href="<?= base_url('admin/'); ?>" class="waves-effect">
								<i class="mdi mdi-account-cog"></i>
								<span>Data Admin</span>
							</a>
						</li>
						
						<li>
							<a href="javascript: void(0);" class="has-arrow waves-effect mm-noactive">
								<i class="mdi mdi-clipboard-list-outline"></i>
								<span>Data Investasi</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url('perusahaan'); ?>">Daftar Perusahaan</a></li>
								<li><a href="<?= base_url('proyek'); ?>">Data Proyek</a></li>
								<li><a href="<?= base_url('proyek/inputv2'); ?>">Data Proyek V2</a></li>
							</ul>
						</li>
						
						<li>
							<a href="javascript: void(0);" class="has-arrow waves-effect mm-noactive">
								<i class="mdi mdi-database"></i>
								<span>Data Master</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url('master/jenisperusahaan'); ?>">Jenis Perusahaan</a></li>
								<li><a href="<?= base_url('master/kecamatan'); ?>">Data Kecamatan</a></li>
								<li><a href="<?= base_url('master/kelurahan'); ?>">Data Kelurahan</a></li>
								<li><a href="<?= base_url('master/sub'); ?>">Data Kategori KBLI</a></li>
								<li><a href="<?= base_url('master/kbli'); ?>">Data KBLI</a></li>
								<li><a href="<?= base_url('master/sektor'); ?>">Data Sektor</a></li>
								<li><a href="<?= base_url('master/galery'); ?>">Galery Foto</a></li>
								
							</ul>
						</li>
						
						<li>
							<a href="javascript: void(0);" class="has-arrow waves-effect mm-noactive">
								<i class="mdi mdi-newspaper-variant-multiple-outline"></i>
								<span>Data Berita</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url('berita/addberita'); ?>">Buat Berita</a></li>
								<li><a href="<?= base_url('berita'); ?>">Data Berita</a></li>
							</ul>
						</li>
						
						<li>
							<a href="#" class="waves-effect">
								<i class="mdi mdi-shield-key-outline"></i>
								<span>Ganti Password</span>
							</a>
						</li>
					</ul>
				</div>
				<!-- Sidebar -->
			</div>
		</div>
		<!-- Left Sidebar End -->

		<div class="main-content">
			<div class="page-content">
				<div class="container-fluid">
