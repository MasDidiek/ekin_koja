<!DOCTYPE html>
<html lang="en">
<head>
	<title>Ekinerja Kecatamatan CIlincing</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/vendor/bootstrap/css/bootstrap-grid.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/vendor/animate/animate.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/css/util.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/login/css/main.css">
<!--===============================================================================================-->
</head>
<body>
	<style>
	  .error
	  {
		  background:#FFD2D6;
		  padding:10px;
		  border:1px solid #ED4848;
		  font-size:12px;
		  margin-bottom:10px;
		  font-weight:normal;
		  color:#C91313
	  }
    .btn-login
    {
      background: #df541e;
      color: #FFF;
      width: 100%;
      text-align: center;
      padding: 10px 20px;
      text-decoration: none;
    }
	</style>

    <?php
	 $err= $this->uri->segment(4);
	?>
	<div class="limiter">
		<div class="container-login100">



				<form class="login100-form validate-form"  action="<?php echo EKIN; ?>Login/reset_password" method="post">
					<span class="login100-form-title">
						Forget Password
					</span>
					<?php

					  if($err=='error2')
					  {
						  echo '<div class="error"><strong>Reset Password Gagal !!! </strong> &nbsp;   password tidak cocok. </div>';
					  }elseif ($err=='error1') {
              echo '<div class="error"><strong>Reset Password Gagal !!! </strong> &nbsp;   NIP tidak terdaftar. </div>';
            }

                    ?>
					<div class="wrap-input100 validate-input" data-validate = "Valid email is required: ex@abc.xyz">
						<input class="input100" name="idpegawai" type="text" required="required" placeholder="masukkan nip pegawai">
						<span class="focus-input100"></span>
						<span class="symbol-input100">

						</span>
					</div>

					<div class="wrap-input100 validate-input" data-validate = "Password is required">
						<input class="input100"  name="password" type="password" required="required" placeholder="masukkan password baru">
						<span class="focus-input100"></span>
						<span class="symbol-input100">

						</span>
					</div>
          <div class="wrap-input100 validate-input" data-validate = "Password is required">
						<input class="input100"  name="re_password" type="password" required="required" placeholder="ulangi password baru">
						<span class="focus-input100"></span>
						<span class="symbol-input100">

						</span>
					</div>

					<div class="container-login100-form-btn">
						<button class="login100-form-btn" type="submit">
							Reset Password
						</button>
					</div>
<br><br>
          <div class="container-login100-form-btn ">
            <a href="<?php echo base_url();?>Login/index" class="btn-login">Login</a>
          </div>
				</form>


<br>


		</div>
	</div>





</body>
</html>
