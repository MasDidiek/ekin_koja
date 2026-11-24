<!doctype html>
<html>

<head>

	<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
	<link rel="shortcut icon" href="https://i.imgur.com/QRAUqs9.png">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

</head>


<style>
	body {
		background: #32be8f;
		font-family: Arial;
	}

	.info {
		background: #FFF;
		width: 1000px;
		height: 500px;
		margin: 100px auto;
		padding: 10px;
		border-radius: 10px;
	}

	.top {
		width: 100%;
		padding: 5px;
		margin-bottom: 10px;
	}

	.left {
		width: 50%;
		float: left;
		text-align: center;
	}

	.left img {
		width: 80%;
		text-align: center;
	}

	.login-form {
		width: 43%;
		float: left;
		padding-left: 50px;
		border-left: 1px solid #EEE;
	}

	.form-control {
		padding: 10px;
		width: 90%;
		border: 1px solid #DDD;
		border-radius: 5px;
		margin-top: 5px;
		margin-bottom: 15px;
	}

	.form-control:focus {
		border: 1px solid #71C7E5;
	}

	label {
		font-size: 14px;
		font-weight: bold;
	}

	.btnlogin {
		background: #38d39f;
		padding: 15px 20px;
		color: #FFF;
		cursor: pointer;
		border: none;
		width: 96%;
		border-radius: 5px;
		font-weight: bold;
	}

	.btnlogin:hover {
		background: #32be8f;
	}

	.form-login{
		width: 100%;
		padding: 10px;
	}
	.info-terbaru{
		color: cadetblue;
		font-weight: bold;
		font-size: 24px;
	}
	.info1{
		font-size: 16px;
		text-align: center;
		text-transform: uppercase;
		font-weight: bold;
		color: #f00;
	}

	.left p{
		font-size: 18px;
		font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		text-align: center;
		font-weight: bold;
	}


	.alert-danger{
		background-color: #ffeeec;
		color: #a82211;
		padding: 10px;
		font-size: 14px;
		margin-bottom: 10px;
		text-align: center;
	}


	@media only screen and (max-width: 600px) {
		.info {
			background: #FFF;
			width: 85%;
			height: auto;
			margin: 20px auto;
			padding: 20px;
			border-radius: 10px;
		}


		.top {
			width: 95%;
			text-align: center;
			border-bottom: 1px solid #F8F8F8;
		}

		.left {
			width: 100%;
			float: none;
			padding-top: 20px;
			text-align: center;
		}

		
		.left img{
			width: 100px;
		}

		.login-form {
			width: 100%;
			float: none;
			padding-left: 0;
			margin-top: 10px;
			border: none;
		}


		.login-form img {
			width: 80%;
		}

		.alert-danger{
			background-color: #ffeeec;
			color: #a82211;
			padding: 10px;
			font-size: 12px;
			margin-bottom: 10px;
			text-align: center;
		}



	}
</style>

<body>

	<div class="info">
		<div class="top">

		</div>

		<div class="left">
			<!-- <img src="http://puskesmascilincing.id/e-survey/assets/login_page/img/bg.svg"> -->
			
			<img src="<?php echo base_url();?>new_assets/images/logo-ekin-baru.png" width="100">
			<!-- <div class="info1">Hari ini adalah hari terakhir pengisian ekinerja !!</div>
			 <p>Segera isi aktifitas kinerja anda sebelum tanggal 06/03/2023 Pukul 23:59:59</p> -->
		</div>

		<div id="myModal" class="modal fade">
			<div class="modal-dialog modal-xl">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Welcome to ekinerja Puskesmas Cilincing</h5>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>
					<div class="modal-body">
				
						<div class="pengumuman">

						
					
								<div class="alert alert-info">
									<h4>Hari ini tanggal <strong>04 <?php echo date('F Y');?></strong> Segera input aktifitas kinerja anda untuk bulan April 2023, 
									penginputan kinerja bulan April akan ditutup tanggal 06 Mei 2023, dan pastikan anda sudah menginput kinerja anda</h4>
								</div>

								 <!-- <h5>Segera lakukan penginputan aktifitas kinerja anda sebelum tanggal 06/04/2023 Pukul 00:01:59. </h5> -->

								 <hr>

								 <h3>Informasi Notulen Hasil Rapat Tanggal 28 Maret 2023</h3>
								 <ul>
									<li>Batas maksimal penginputan Ekin Non PNS sampai dengan tgl 5 setiap bulannya, lewat dari tanggal tersebut dianggap sudah sesuai dan tidak bisa diganggu gugat.</li>
									<li>Batas konfirmasi absensi maksimal sampai tanggal 5 setiap bulannya lewat dari tanggal tersebut dianggap sesuai dan tidak bisa diganggu gugat.</li> 
									<li>Data absensi yang tidak terdeteksi diinfokan disertai hasil photo dari cctv maupun timestamp dengan terlihat waktu pada jam absensi jika tidak ada bukti photo dianggap kosong/aIfa/tidak masuk.</li>
									<li>Untuk Layanan 24 Jam ataupun Layanan yang mengatur Jadwal Shift setiap Bulan Harus mengikuti ketentuan jadwal yang telah dibuat oleh Koordinator dan dilaporkan kepada Kasatpek UKP, KTU dan Kepala Puskesmas.Bila karyawan / pegawai tersebut jika sesuatu hal diperlukan doble Shift atau lanjut sampai 24 Jam (PSM ) maksima! 3x setiap (bulan kecuali untuk backup yg cuti atau tukeran karena sakit).</li>
									<li>Pegawai yang tidak masuk masuk mendadak tanpa pengajuan cuti sebelumnya, harus sepengetahuan koordinator, terinfo sebelum jadwal shifting dimulai, dan mencari pengganti. Jika tdk ada kabar sampai jam shifting sudah berjalan, tdk diperkenannya bertukar jadwal, dianggap alpa dan mengurangi capaian menit efektif.</li>
								</ul>
								
						</div>
							
					

					</div>
				</div>
			</div>
		</div>

		<?php

  		$msg_login  = $this->session->flashdata('msg_login');
		 ?>

		<div class="login-form">
			<center> <img src="<?php echo base_url();?>assets/images/logo_puskes_ori.png" width="250"></center> <Br><Br>
			<form id="sign_in" action="<?php echo EKIN; ?>Login/do_login" method="post">

				<div class="msg">Sign in to <strong>ekinerja cilincing</strong></div>

				<br>

				<?php if ($msg_login !='') {

					echo '<div class="alert-danger">
					   <i class="fa fa-exclamation-triangle"></i> &nbsp;'.$msg_login.'
					</div>';
					// code...
				} ?>


				<div class="input-group">
					
						<label>NIP</label> <br>
				
						<input type="text" class="form-login" name="idpegawai" placeholder="masukkan NIP" required autofocus>
					
				</div>
				<br>
				<div class="input-group">
					
						<label>Password</label><br>
				
			
						<input type="password" class="form-login" name="password" placeholder="masukkan password" required>
					
				</div>
			
					<!--  <div class="col-xs-8 p-t-5">
                            <input type="checkbox" name="rememberme" id="rememberme" class="filled-in chk-col-pink">
                            <label for="rememberme">Remember Me</label>

                        </div>-->
						<br><br>
						<center>
						<button class="btnlogin" type="submit">LOGIN</button>
						</center>
						
						<br><br>

						Belum punya akun? <a href="<?php echo base_url(); ?>register/index">Daftar disini</a>
				


				


			</form>

		</div>

	</div>


</body>

<script>
	$(document).ready(function(){
		$("#myModal").modal('show');
	});
</script>

</html>
