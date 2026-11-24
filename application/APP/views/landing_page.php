<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>
  <!--url(<?php //echo base_url();?>assets/images/puskesmas.jpg)-->
 <style> 
  @import url(http://fonts.googleapis.com/css?family=Open+Sans);
		.btn { padding: 4px 10px 4px; margin-bottom: 0; font-size: 13px; line-height: 18px; color: #333333; text-align: center;text-shadow: 0 1px 1px rgba(255, 255, 255, 0.75); vertical-align: middle; background-color: #f5f5f5; background-image: -moz-linear-gradient(top, #ffffff, #e6e6e6); background-image: -ms-linear-gradient(top, #ffffff, #e6e6e6); background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#ffffff), to(#e6e6e6)); background-image: -webkit-linear-gradient(top, #ffffff, #e6e6e6); background-image: -o-linear-gradient(top, #ffffff, #e6e6e6); background-image: linear-gradient(top, #ffffff, #e6e6e6); background-repeat: repeat-x; filter: progid:dximagetransform.microsoft.gradient(startColorstr=#ffffff, endColorstr=#e6e6e6, GradientType=0); border-color: #e6e6e6 #e6e6e6 #e6e6e6; border-color: rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.25); border: 1px solid #e6e6e6; -webkit-border-radius: 4px; -moz-border-radius: 4px; border-radius: 4px; -webkit-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.05); -moz-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.05); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.05); cursor: pointer; }
		.btn:hover, .btn:active, .btn.active, .btn.disabled, .btn[disabled] { background-color: #e6e6e6; }
		.btn-large { padding: 9px 14px; font-size: 15px; line-height: normal; -webkit-border-radius: 5px; -moz-border-radius: 5px; border-radius: 5px; }
		.btn:hover { color: #333333; text-decoration: none; background-color: #e6e6e6; background-position: 0 -15px; -webkit-transition: background-position 0.1s linear; -moz-transition: background-position 0.1s linear; -ms-transition: background-position 0.1s linear; -o-transition: background-position 0.1s linear; transition: background-position 0.1s linear; }
		.btn-primary, .btn-primary:hover { text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25); color: #ffffff; }
		.btn-primary.active { color: rgba(255, 255, 255, 0.75); }
		.btn-primary { background-color: #4a77d4; background-image: -moz-linear-gradient(top, #6eb6de, #4a77d4); background-image: -ms-linear-gradient(top, #6eb6de, #4a77d4); background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#6eb6de), to(#4a77d4)); background-image: -webkit-linear-gradient(top, #6eb6de, #4a77d4); background-image: -o-linear-gradient(top, #6eb6de, #4a77d4); background-image: linear-gradient(top, #6eb6de, #4a77d4); background-repeat: repeat-x; filter: progid:dximagetransform.microsoft.gradient(startColorstr=#6eb6de, endColorstr=#4a77d4, GradientType=0);  border: 1px solid #3762bc; text-shadow: 1px 1px 1px rgba(0,0,0,0.4); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.5); }
		.btn-primary:hover, .btn-primary:active, .btn-primary.active, .btn-primary.disabled, .btn-primary[disabled] { filter: none; background-color: #4a77d4; }
		.btn-block { width: 50%;  }
		
	* { -webkit-box-sizing:border-box; -moz-box-sizing:border-box; -ms-box-sizing:border-box; -o-box-sizing:border-box; box-sizing:border-box}
	
		html { width: 100%; height:100%; overflow:hidden; }
		
		body { 
			width: 100%;
			height:100%;
			font-family: 'Open Sans', sans-serif;
			background: url(http://www.akperhusada.ac.id/appinclude/images/navy_bg.jpg);

		}
		.login { 

			margin:10% auto;
			width:400px;
			height:400px;
			text-align:center;
			background:#FFF;
			padding:30px;
			border-radius: 4px;
		}
		.login h1 { color: #fff; text-shadow: 0 0 10px rgba(0,0,0,0.3); letter-spacing:1px; text-align:center; }
		
	.main
	{
		width:900px;
		height:auto;
		margin:8% auto;
		text-align:center;
		background:#FFF;
		padding: 10px;
		border-radius: 5px;
		
	}
	.menu
	{
		width: 45%;
		height: 160px;
		padding: 5px;
		background: #FFF;
		border: 1px solid #EEE;
		text-align: left;
		margin: 10px;
		display: inline-block;
		-webkit-box-shadow: 15px 14px 7px -12px rgba(204,204,204,0.63);
		-moz-box-shadow: 15px 14px 7px -12px rgba(204,204,204,0.63);
		box-shadow: 15px 14px 7px -12px rgba(204,204,204,0.63);
		 transition: .5s ease;

	}
	.menu:hover
	{
		-webkit-box-shadow: 3px 14px 10px -1px rgba(158,158,158,1);
-moz-box-shadow: 3px 14px 10px -1px rgba(158,158,158,1);
box-shadow: 3px 14px 10px -1px rgba(158,158,158,1);
	}
	.menu img
	{
		background: #FFF;
		width: 130px;
		height: 130px;
		padding: 5px;
	}
	.kanan
	{
		 width: 50%;
		 height: 140px;
		 background: #FFF;
		 float: right;
	}

	

	
</style>
</head>
<body>

 <div class="main">
	 
	<img src="<?php echo base_url();?>assets/images/logo_puskes.png" width="300">
	<br><br>
	    
		<div class="menu">
			<img src="<?php echo base_url();?>assets/images/Payroll_icon.png"  width="150">
			<div class="kanan"> <h3>PENGGAJIAN </h3>
				 <a href="<?php echo base_url();?>penggajian/login" class="btn btn-primary btn-block  btn-large">Masuk</a> 
			 </div>
		 </div>

		<div class="menu">
			<img src="<?php echo base_url();?>assets/images/spj.png"  width="150">
			<div class="kanan"> <h3>SPJ </h3>
		 		<a href="<?php echo base_url();?>spj/login" class="btn btn-primary  btn-block btn-large">Masuk</a>
		 	</div>
		</div>
		<div class="menu">
			<img src="<?php echo base_url();?>assets/images/document.png"  width="150">
			<div class="kanan"><h3>PERSEDIAAN </h3>
				<a href="<?php echo base_url();?>" class="btn btn-primary  btn-block btn-large">Masuk</a>
			</div>
		</div>
		<div class="menu">
			<img src="<?php echo base_url();?>assets/images/512.png"  width="150">
			<div class="kanan"><h3> E-KINERJA </h3>
				<a href="<?php echo base_url();?>ekin/login" class="btn btn-primary  btn-block btn-large">Masuk</a>
			</div>
		</div>
	    

      <div style="clear: both;"></div>
  </div> 
</body>
  

</html>

