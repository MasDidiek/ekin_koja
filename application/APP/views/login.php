<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>ekinerja | Puskesmas Kecamatan Cilinicing</title>

	<?php

		define('ASSET', base_url().'assets/');
	   $err= $this->uri->segment(3);

	?>

 
 <style>
   body
   {
	   background:#096192;
	   font-family:Arial;
	   font-size:12px;
   }
   
   .login-box
   {
	   width:320px;
	   margin:10% auto;
	   background:#FFF;
	   padding:20px;
	   border:1px solid #999;
	   color:#333;
   }
   
   .form-control
   {
	   padding:5px;
	   margin:10px 0;
	   height:25px;
	   width:95%;
	   background:#F8F8F8;
	   border:1px solid #DDD;
   }
   .btn-block
   {
	   background:#0A629A;
	   padding:8px;
	   border:none;
	   color:#FFF;
	   width:100%;
	   margin:10px 0;
	   cursor:pointer;
   }
   
   .btn-block:hover
   {
	   background:#043358;
   }
   .alert-danger
   {
	   color:#F01519;
   }
   label
   {
	   font-weight:bold;
   }
   
 </style>

</head>


<body class="login-page">

    <div class="login-box">

    <div class="header">

        <div class="logo" style="background:#FFF; padding:15px; border-bottom:1px solid #CCC;">
            <img src="<?php echo base_url();?>assets/images/logo_puskes.png"alt="IMG" width="160">
        </div>
       </div> 

        <div class="card">
inin

            <div class="body">

                
                <form id="sign_in" action="<?php echo EKIN; ?>Login/do_login" method="post">
<br>
                    <div class="msg">Sign in to <strong>ekinerja cilincing</strong></div>     
                    <?php
					  if($err=='error')

					  {
						  echo '<div class="alert-danger"><strong>Login gagal !!! </strong> &nbsp;  NIP atau password salah. </div>';
					  }
                    ?>

  
                    <br>            
                     <div class="input-group">
                        <span class="input-group-addon">
                            <label>NIP</label>
                        </span>
                        <div class="form-line">
                            <input type="text" class="form-control"  name="idpegawai" placeholder="masukkan NIP" required autofocus>
                        </div>
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <label>Password</label>
                        </span>
                        <div class="form-line">
                            <input type="password" class="form-control" name="password" placeholder="masukkan password" required>
                        </div>
                    </div>
               
                    <div class="row">
                      <!--  <div class="col-xs-8 p-t-5">
                            <input type="checkbox" name="rememberme" id="rememberme" class="filled-in chk-col-pink">
                            <label for="rememberme">Remember Me</label>

                        </div>-->
                        <div class="col-xs-4">
                            <button class="btn-block" type="submit">LOGIN</button>
                        </div>
                    </div>

                    <div class="row m-t-15 m-b--20">

                        <div class="col-xs-6">
Belum punya akun?
                            <a href="<?php echo EKIN; ?>Login/register">daftar disini!</a>

                        </div>
<br>
                        <!--<div class="col-xs-6 align-right">

                            <a href="forgot-password.html">Forgot Password?</a>

                        </div>-->

                    </div>

                </form>

            </div>

        </div>

    </div>


</body>



</html>