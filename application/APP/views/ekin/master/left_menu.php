<?php
  //print_array($this->session->userdata);
 
 
  $nip = $this->session->userdata('nip');
  $nama = $this->session->userdata('nama');
  $usergroup = $this->session->userdata('usergroup');
  $id_user = $this->session->userdata('id_user');
  $link = $this->uri->segment(2);
 
 
?>
         <div class="col-md-2" style="background:#2E363F; padding: 0;">
           <div class="sidebar content-box" style="display: block; background:#2E363F; border: none; min-height: 800px">
                <ul class="nav">
                    <!-- Main menu -->
                    <li>
                      <a>
                       <!-- <img src="<?php echo base_url();?>assets/images/user.png" width="40">-->
                      <?php echo $nama;?> <br>
					  <span style="color:#538AF7"><?php echo $nip;?></span>
                        <div style="margin-left: 10px;"> <br>
                          <a href="<?php echo EKIN;?>Master/myprofile" style="background: none; color: #FFF; padding: 8px 15px">
                            <i class="glyphicon glyphicon-info-sign"></i> &nbsp; My Profile</a><br><br>
                          <a href="<?php echo EKIN;?>Master/edit_password" style="background: none; color: #FFF; padding: 8px  15px">
                            <i class="glyphicon  glyphicon-refresh"></i> &nbsp; Change Password</a><br><br>
                          <a href="<?php echo EKIN;?>Useradmin/logout" style="background: none; color: #F00; padding: 8px  15px">
                            <i class="glyphicon glyphicon-off"></i> &nbsp; Logout</a>
                        </div>
                        <p>&nbsp;  </p>
                      </a>
                    </li>
                    <li><a href="<?php echo EKIN?>dashboard/index">
                       <i class="glyphicon glyphicon-home"></i> Dashboard</a>
                    </li>
                   
                    <?php
					 if($usergroup==1) {  //super admin
					
					
					?>
                       <!--   <li><a href="<?php //echo EKIN;?>Master/Kinerja">
                          <i class="glyphicon glyphicon-user"></i> Penilaian Kinerja</a>
                        </li>
                         <li><a href="<?php //echo EKIN;?>Setting/check_validasi_bawahan">
                          <i class="glyphicon glyphicon-user"></i> Check Validasi Bawahan</a>
                        </li>
                      <li><a href="<?php //echo EKIN;?>Kinerja/index">
                          <i class="glyphicon glyphicon-list-alt"></i> Input Kinerja</a>
                        </li>-->
                         <li><a href="<?php echo EKIN;?>Master/validator">
                          <i class="glyphicon glyphicon-list-alt"></i> Validator</a>
                        </li>
                         <li><a href="<?php echo EKIN;?>Master/pegawai">
                          <i class="glyphicon glyphicon-user"></i> Data Pegawai</a>
                        </li>
                        <li><a href="<?php echo EKIN;?>Master/jabatan">
                           <i class="glyphicon glyphicon-star"></i> Data Jabatan</a>
                         </li>
                        <li><a href="<?php echo EKIN;?>Master/kegiatan">
                          <i class="glyphicon glyphicon-transfer"></i> Data Kegiatan afsaf</a>
                        </li>
                        <li <?php if($link=='absensi'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>absensi/index">
                          <i class="glyphicon glyphicon-book"></i> Input Absensi </a>
                        </li>
                         <li <?php if($link=='setting_absensi'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>setting_absensi/index">
                          <i class="glyphicon glyphicon-wrench"></i> Shift Kerja </a>
                        </li>
                       <li <?php if($link=='pertanyaan'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>pertanyaan/index">
                          <i class="glyphicon glyphicon-question-sign"></i> Pertanyaan Penilaian </a>
                        </li>
                        <li <?php if($link=='pengaturan'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>pengaturan/jam_kerja">
                          <i class="glyphicon glyphicon-time"></i>Hari Kerja</a>
                        </li>
                       
                      
                   <?php }else if($usergroup==2){  //admin/validator (bu Nur, admin, bu etty ukm, ?>
				  
				        <li <?php if($link=='penilaian'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>penilaian/index">
                          <i class="glyphicon glyphicon-edit"></i> Penilaian Kinerja</a>
                        </li>
                         <li <?php if($link=='setting'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>setting/check_validasi_bawahan">
                          <i class="glyphicon glyphicon-check"></i> Check Validasi Bawahan</a>
                        </li>
                        <li <?php if($link=='capaian'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>capaian/index">
                          <i class="glyphicon glyphicon-star-empty"></i> Cek Capaian Kinerja</a>
                        </li>
                        <li<?php if($link=='kinerja'){echo ' class="current"';}?>><a href="<?php echo EKIN;?>kinerja/index">
                          <i class="glyphicon glyphicon-list-alt"></i> Input Kinerja</a>
                        </li>
                         <li ><a href="<?php echo EKIN;?>setting/setting_aktifitas_bawahan">
                          <i class="glyphicon  glyphicon-cog"></i> Setting Aktifitas Bawahan </a>
                        </li>
                     
				  
				   <?php
				   }else{ // 3 .  pegawai umum
				  
				  	 echo '<li><a href="'.EKIN.'Kinerja/index">
                          <i class="glyphicon glyphicon-edit"></i> Input Kinerja</a>
                        </li>
						 <li><a href="'.EKIN.'capaian/cek_capaian_kinerja">
                          <i class="glyphicon glyphicon-star-empty"></i> Cek Capaian Kinerja</a>
                        </li>';
				   }
				   ?> 
                  
                </ul>
             </div>
         </div>