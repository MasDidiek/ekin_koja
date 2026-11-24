 <?php
	$id_pegawai = $this->session->userdata('id_user');
	$tahun 		= $this->session->userdata('periode_tahun');
	$bulan 		= $this->session->userdata('periode_bulan');
	$nip = $this->session->userdata('nip');
	$nama = $this->session->userdata('nama');
	
	$profilePegawai     = $this->Ekin_model->getEditPegawai($id_pegawai);
	$photo 			    = $profilePegawai[0]->photo;
	
	if ($photo <> '')
	{
		$image = $photo;
	}else{
		$image = 'dummy.jpg';
	}
 ?>
 
 <div class="top-header">
          <div class="title-kinerja"> </div>
          <div class="login-info"> 
            <img src="<?php echo base_url();?>uploads/photo/<?php echo $image;?>">
            <a href="#" class="open-profile"><?php echo strtolower($nama);?> &nbsp;  <i class="fa fa-caret-down"></i></a>
            
            
              <div class="info-account">
                <ul>
                   <li><a href="<?php echo  base_url();?>profile/change_profile"><i class="fa fa-user"></i> &nbsp; Ubah Data Profil</a></li>
                   <li><a href="<?php echo  base_url();?>profile/change_photo"> <i class="fa fa-user-circle"></i>  &nbsp; Ubah Foto Profil</a></li>
                   <li><a href="<?php echo  base_url();?>profile/change_password"><i class="fa fa-key"></i> &nbsp;  Ubah Password</a></li>
                   <li class="logout"><a href="<?php echo  base_url();?>login/logout"><i class="fa fa-power-off"></i> &nbsp;  Logout</a></li>
                 </ul>
           </div>
           
           </div>
           
         
           
      </div>