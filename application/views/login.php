<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Potensi Lamsel</title>
	<link rel="shortcut icon" href="http://sso.itera.ac.id/assets/img/logo%20itera%20oke.png" />
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets_new/login/'); ?>bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets_new/login/'); ?>fontawesome-all.min.css">
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets_new/login/'); ?>iofrm-style.css">
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets_new/login/'); ?>iofrm-theme9.css">
</head>

<body>
	<div class="form-body">
		<div class="row">
			<div class="img-holder">
				<div class="bg"></div>
				<div class="info-holder">
					<h2 class="text-center">PETA POTENSI INVESTASI DAERAH
						<br/> LAMPUNG SELATAN
					</h2>
					<img src="<?= base_url('assets_new/login/'); ?>logo_lamsel.png" alt="">
				</div>
			</div>
			<div class="form-holder">
				<div class="form-content">
					<div class="form-items">
						<h4 class="text-white" style="font-weight: bold;">Peta Potensi Investasi V 2.0</h4>
						<p style="font-size: 14px;">Gunakan alamat email dan Password yang telah dibagikan sebelumnya</p>

						<form method="post" action="<?= base_url('auth/login'); ?>">
							<?= $this->session->flashdata('message'); ?>

							<input class="form-control" type="email" name="email" id="email" placeholder="E-mail Address" value="<?= set_value('email'); ?>" required>

							<input class="form-control" type="password" name="password" id="password" placeholder="Password" required>

							<!-- <input class="form-control" type="text" name="captcha" id="captcha" placeholder="Masukkan kode captcha di atas" required> -->

							<div class="form-button">
								<button id="submit" type="submit" class="ibtn">Login</button>
								<a href="">Belum punya akun?</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="<?= base_url('assets_new/login/'); ?>jquery.min.js"></script>
	<script src="<?= base_url('assets_new/login/'); ?>popper.min.js"></script>
	<script src="<?= base_url('assets_new/login/'); ?>bootstrap.min.js"></script>
	<script src="<?= base_url('assets_new/login/'); ?>main.js"></script>
</body>

</html>
