  
<style>
.pagination
{
	background:#FFF;
	padding:10px;
	text-align:right;
	margin-top:20px;
}
.pagination a
{
	background:#EEE;
	border:1px solid  #CCC;
	padding:5px  10px;
	text-decoration:none;
	margin:0 2px;
	color:#333;
	border-radius:3px;
}
.pagination a:hover
{
	background:#188263;
}

.pagination strong
{
	background:#EEE;
	padding:10px;
	border:1px solid  #CCC;
	color:#999;
	border-radius:3px;
	margin:0 2px;
}



</style>
  <nav class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header">
                
                <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
					
					$profilePegawai	 = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			 = $profilePegawai[0]->photo;
					$nama_jabatan 	 = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>

                    <div class="dropdown profile-element">
                        <img alt="image" class="rounded-circle" src="<?php echo base_url();?>uploads/photo/<?php echo $image;?>" width="50" height="50"/>
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <span class="block m-t-xs font-bold"><?php echo $nama;?></span>
                            <span class="text-muted text-xs block"><?php echo $nama_jabatan ;?> | <?php echo  $nip ;?><b class="caret"></b></span>
                        </a>
                        <ul class="dropdown-menu animated fadeInRight m-t-xs">
                            <li><a class="dropdown-item" href="<?php echo EKIN;?>Master/myprofile">My Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo EKIN;?>Master/edit_password">Change Password</a></li>
                            <li><a class="dropdown-item" href="<?php echo EKIN;?>Useradmin/logou">Logout</a></li>
                          
                        </ul>
                    </div>
                    <div class="logo-element">
                       PKC
                    </div>
                </li>
                <li><a href="<?php echo base_url();?>dashboard/index"><i class="fa fa-th-large"></i> <span class="nav-label">Dashboards</span> <span class="fa arrow"></span></a> </li>
                <li><a href="<?php echo base_url();?>kinerja/index"><i class="fa fa-pencil"></i> <span class="nav-label">Input Kinerja</span></a> </li>
                <li><a href="<?php echo base_url();?>capaian/cek_capaian_kinerja"><i class="fa fa-area-chart"></i> <span class="nav-label">Cek Capaian Kinerja</span></a> </li>
                <li><a href="<?php echo base_url();?>data_absensi/lihat_absensi_kehadiran"><i class="fa fa-calendar"></i> <span class="nav-label">Lihat Absensi</span></a> </li>
                <li><a href="<?php echo base_url();?>setting_aktifitas/aktifitas"><i class="fa fa-gear"></i> <span class="nav-label">Pengaturan Aktifitas</span></a> </li>
                <li><a href="<?php echo base_url();?>cuti/list_cuti"><i class="fa fa-gear"></i> <span class="nav-label">Pengajuan Cuti</span></a> </li>
              
                <li> <a href="<?php echo base_url();?>login/logout"><i class="fa fa-power-off"></i> <span class="nav-label">Logout</span></a></li>
              
            </ul>

        </div>
    </nav>
