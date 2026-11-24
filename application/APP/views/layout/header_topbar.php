<header class="navbar pcoded-header navbar-expand-lg navbar-light header-dark">
<?php 

$photo = $detail_pegawai[0]->photo;
$nama = $detail_pegawai[0]->nama;
$nama = strtolower($nama);
$nama = ucwords($nama);
$nama_jabatan = $detail_pegawai[0]->jabatan;

$imageProfile = base_url().'uploads/photo_profile/'.$photo;
$existFile = false;
$fileImage_thumb 	= './uploads/photo_profile/'.$photo;
if (file_exists($fileImage_thumb))
{
	$existFile = true;
}


if($photo == '' || $existFile==false){
	$imageProfile = base_url().'new_assets/images/doctor_male.png';
}
?>
			
		<div class="m-header">
			<a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
			<a href="#!" class="b-brand">
				<!-- ========   change your logo hear   ============ -->
				<img src="<?php echo base_url();?>new_assets/images/logo-ekin-baru.png" alt="" width="150" class="logo">
				<img src="http://10.15.39.96/e-absensi/assets/images/logo-icon.png" alt="" class="logo-thumb">
			</a>
			<a href="#!" class="mob-toggler">
				<i class="feather icon-more-vertical"></i>
			</a>
		</div>
		<div class="collapse navbar-collapse">
			<ul class="navbar-nav mr-auto">
				<li class="nav-item">
					<a href="#!" class="pop-search"><i class="feather icon-search"></i></a>
					<div class="search-bar">
						<input type="text" class="form-control border-0 shadow-none" placeholder="Search hear">
						<button type="button" class="close" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				</li>
				
			</ul>
			<ul class="navbar-nav ml-auto">
				<li>
					<div class="dropdown drp-user">
                  
						<a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <?php echo  $nama ;?>
							<i class="feather icon-user"></i>
						</a>
						<div class="dropdown-menu dropdown-menu-right profile-notification">
							<div class="pro-head">
								
								<span><?php echo  $nama ;?></span>
								<a href="auth-signin.html" class="dud-logout" title="Logout">
									<i class="feather icon-log-out"></i>
								</a>
							</div>
							<ul class="pro-body">
								<li><a href="<?php echo base_url();?>profile/my_profile" class="dropdown-item"><i class="feather icon-user"></i> Profile</a></li>
								<li><a href="<?php echo base_url();?>profile/change_password" class="dropdown-item"><i class="feather icon-mail"></i> Change Password</a></li>
								<li><a href="<?php echo base_url();?>login/logout" class="dropdown-item"><i class="feather icon-lock"></i> Log Out</a></li>
							</ul>
						</div>
					</div>
				</li>
			</ul>
		</div>
		
	
</header>	<!-- [ Header ] end -->