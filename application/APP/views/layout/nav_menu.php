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

<nav class="pcoded-navbar  ">
	 <div class="navbar-wrapper  ">
		<div class="navbar-content scroll-div ">

			<div class="">
				<div class="main-menu-header">
					<img class="img-radius" src="<?php echo $imageProfile;?>" style="width:60px; height:45px" alt="User-Profile-Image">
					<div class="user-details">
						<span><?php echo  $nama ;?></span>
						<div id="more-details"><?php echo  $nama_jabatan ;?><i class="fa fa-chevron-down m-l-5"></i></div>
					</div>
				</div>
				<div class="collapse" id="nav-user-link">
					<ul class="list-unstyled">
						<li class="list-group-item"><a href="<?php echo base_url();?>profile/my_profile"><i class="feather icon-user m-r-5"></i>My Profile</a></li>
						<li class="list-group-item"><a href="<?php echo base_url();?>profile/change_password"></i>Change Password</a></li>
						<li class="list-group-item"><a href="<?php echo base_url();?>login/logout"><i class="feather icon-log-out m-r-5"></i>Logout</a></li>
					</ul>
				</div>
			</div>

			<ul class="nav pcoded-inner-navbar ">
				<li class="nav-item pcoded-menu-caption">
					<label>Navigation</label> <?php echo $existFile;?>
				</li>
				<li class="nav-item">
					<a href="<?php echo base_url();?>dashboard/user_dashboard" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span>
						<span class="pcoded-mtext">Dashboard</span></a>
				</li>

				<li class="nav-item pcoded-menu-caption">
					<label>Forms &amp; table</label>
				</li>
				<li class="nav-item">
					<a href="<?php echo base_url();?>absensi/my_absensi" class="nav-link ">
						<span class="pcoded-micon"><i class="feather icon-clock"></i></span>
						<span class="pcoded-mtext"> Absensi</span>
					</a>
				</li>
                
				<li class="nav-item">
					<a href="<?php echo base_url();?>kinerja/index" class="nav-link ">
						<span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
						<span class="pcoded-mtext"> Input Kinerja</span>
					</a>
				</li>
				

				<li class="nav-item">
					<a href="<?php echo base_url();?>cuti/index" class="nav-link ">
						<span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
						<span class="pcoded-mtext"> Cuti</span>
					</a>
				</li>
				

				
                    <!-- 
				<li class="nav-item">
					<a href="http://10.15.39.96/e-absensi/cuti/index" class="nav-link ">
						<span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span>
						<span class="pcoded-mtext">Data Cuti</span>
					</a>
				</li>


				<li class="nav-item">
					<a href="http://10.15.39.96/e-absensi/shift_kerja/index" class="nav-link ">
						<span class="pcoded-micon"><i class="feather icon-repeat"></i></span>
						<span class="pcoded-mtext"> Shift Kerja</span>
					</a>
				</li>
				<li class="nav-item">
					<a href="http://10.15.39.96/e-absensi/hari_libur/index" class="nav-link ">
						<span class="pcoded-micon"><i class="feather icon-calendar"></i></span>
						<span class="pcoded-mtext"> Hari Libur</span>
					</a>
				</li> -->
			</ul>

		</div>
	</div>
</nav>	<!-- [ navigation menu ] end -->

<?php 

?>
