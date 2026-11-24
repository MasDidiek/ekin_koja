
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
        <ul class="navbar-nav navbar-nav-right">

          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="http://10.15.39.96/ekinerja-cilincing/uploads/photo/<?php echo $image;?>" alt="profile"/>
              <span class="nav-profile-name"><?php echo $nama;?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="<?php echo  base_url();?>profile/change_profile">
                <i class="mdi mdi-settings text-primary"></i>
                Ubah Profile
              </a>
               <a class="dropdown-item" href="<?php echo  base_url();?>profile/change_password">
                <i class="mdi mdi-settings text-primary"></i>
                Ubah Password

              <a class="dropdown-item" href="<?php echo base_url();?>login/logout">
                <i class="mdi mdi-logout text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
