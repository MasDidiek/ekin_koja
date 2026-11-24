    <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none" style="background:#2f445c" >
        <div class="container-xl">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="navbar-nav flex-row order-md-last" >
            <div class="d-none d-md-flex">
              <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip"
		   data-bs-placement="bottom">
                <!-- Download SVG icon from http://tabler-icons.io/i/moon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" /></svg>
              </a>
              <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip"
		   data-bs-placement="bottom">
                <!-- Download SVG icon from http://tabler-icons.io/i/sun -->
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" /></svg>
              </a>
       
            </div>

            <?php
                $nama_session =$this->session->userdata('nama');
                $usergroup =$this->session->userdata('usergroup');

                #print_array($this->session->userdata);
                if($usergroup==6){
                  $groupName = 'User';

                }else if($usergroup==7){
                  $groupName = '';
                 

                }else if($usergroup==3){
                  $groupName =$this->session->userdata('jabatan');
                 
                }else{

                  $groupName = 'Kasubbag TU';
                }

                $photo_profile =$this->session->userdata('photo_profile');
                if($photo_profile !=''){
                  $pathPP 	= base_url().'uploads/photo_profile/' . $photo_profile;
                }else{
                  $pathPP 	= base_url().'assets/images/user-pp.png';
                }
                
            ?>
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                <span class="avatar avatar-sm" style="background-image: url(<?php echo $pathPP;?>)"></span>
                <div class="d-none d-xl-block ps-2">
                  <div><?php echo  $nama_session;?></div>
                  <div class="mt-1 small text-secondary"><?php echo $groupName;?></div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                
                <a href="<?php echo base_url();?>profile/my_profile" class="dropdown-item">Profile</a>
                <a href="<?php echo base_url();?>profile/uraian_aktifitas" class="dropdown-item">Aktifitas</a>
                <div class="dropdown-divider"></div>
                <a href="<?php echo base_url();?>profile/change_password" class="dropdown-item">Ubah Password</a>
                <a href="<?php echo base_url();?>login/logout" class="dropdown-item">Logout</a>
              </div>
            </div>
          </div>
          <div class="collapse navbar-collapse" id="navbar-menu">
            <div>
          
            </div>
          </div>
        </div>
      </header>