<?php
  //print_array($this->session->userdata);
  $nip = $this->session->userdata('nip');
  $nama = $this->session->userdata('nama');
  $usergroup = $this->session->userdata('usergroup');
  $id_user = $this->session->userdata('id_user');
  $link = $this->uri->segment(1);
  $funct = $this->uri->segment(2);
?>
<style>
.cleaner
{
	clear:both;
}

select
{
	width:100%;
	padding:5px;
	border:1px solid #CCC;
}
.validator_level2
{
	display:none;
}


.text-orange
{
	color:#ff9933;
}
.text-green
{
	color:#4EB815;
}
.text-red
{
	color:#F00;
}
</style>
 <!-- #Top Bar -->
 <?php
		$id_user 		 = $this->session->userdata('id_user');
		$data_pegawai	 = $this->Ekin_model->select_in('mst_pegawai', 'photo', "WHERE id_pegawai = '$id_user'");
		$photo 			 = $data_pegawai[0]->photo;
		// $fileImageName 	= './uploads/photo/'.$photo;
		if ($photo <> '')
		{
		   $image = $photo;
		}else{
		   $image = 'dummy.jpg';
		}
		
		//print_array($this->session->userdata);
 ?>
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar" style="width:250px">
            <!-- User Info -->
            <div class="user-info">
                <div class="image">
                    <img src="<?php echo base_url();?>uploads/photo/<?php echo $image;?>" width="48" height="48" alt="User" />
                </div>
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $nama;?></div>
                    <div class="email"><?php echo $nip;?></div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="<?php echo EKIN;?>Master/myprofile"><i class="material-icons">person</i>Profile</a></li>
                            <li><a href="<?php echo EKIN;?>Master/edit_password"><i class="material-icons">lock</i>Change Password</a></li>
                            <li role="separator" class="divider"></li>
                            <li><a href="<?php echo EKIN;?>Useradmin/logout"><i class="material-icons">input</i>Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <li class="header">MAIN NAVIGATION</li>
                    <li <?php if($link=='dashboard'){echo ' class="active"';}?> >
                        <a href="<?php echo EKIN?>dashboard/index">
                            <i class="material-icons">home</i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <?php if($usergroup==1) {  //super admin?>
                     <li <?php if($funct=='validator'){echo ' class="active"';};?>>
                        <a href="<?php echo EKIN;?>Master/validator">
                            <i class="material-icons">supervisor_account</i>
                            <span>Verifikator</span>
                        </a>
                    </li>
                     <li <?php if($funct=='pegawai'){echo ' class="active"';};?>>
                        <a href="<?php echo EKIN;?>Master/pegawai">
                            <i class="material-icons">contacts</i>
                            <span>Data Pegawai</span>
                        </a>
                    </li>
                     <li <?php if($funct=='jabatan'){echo ' class="active"';};?>>
                        <a href="<?php echo EKIN;?>Master/jabatan">
                            <i class="material-icons">group_work</i>
                            <span>Data Jabatan</span>
                        </a>
                    </li>
                     <li <?php if($funct=='kegiatan'){echo ' class="active"';};?>>
                        <a href="<?php echo EKIN;?>Master/kegiatan">
                            <i class="material-icons">border_color</i>
                            <span>Data Kegiatan</span>
                        </a>
                    </li>
                     <li>
                        <a href="<?php echo EKIN;?>absensi/index">
                            <i class="material-icons">perm_contact_calendar</i>
                            <span>Input Absensi</span>
                        </a>
                    </li>
                     <li>
                        <a href="<?php echo EKIN;?>setting_absensi/index">
                            <i class="material-icons">settings_applications</i>
                            <span>Shift Kerja</span>
                        </a>
                    </li>
                     <li>
                        <a href="<?php echo EKIN;?>pertanyaan/index">
                            <i class="material-icons">help</i>
                            <span>Pertanyaan Penilaian</span>
                        </a>
                    </li>
                     <li>
                        <a href="<?php echo EKIN;?>pengaturan/jam_kerja">
                            <i class="material-icons">insert_invitation</i>
                            <span>Hari Kerja</span>
                        </a>
                    </li>
                       <li <?php if($link=='data_absensi'){echo ' class="active"';}?>>
                        <a href="<?php echo EKIN;?>data_absensi/index">
                            <i class="material-icons">insert_invitation</i>
                            <span>Absensi Pegawai</span>
                        </a>
                    </li>
                      <li <?php if($link=='cuti'){echo ' class="active"';}?>>
                        <a href="<?php echo EKIN;?>cuti/index">
                            <i class="material-icons">insert_invitation</i>
                            <span>Cuti Pegawai</span>
                        </a>
                    </li>
                    <li <?php if($funct=='pengajuan_cuti_pegawai'){echo ' class="active"';}?>>
							<a href="<?php echo EKIN;?>cuti/pengajuan_cuti_pegawai">
								<i class="material-icons">local_activity</i>
								<span>Pengajuan Cuti</span>
							</a>
						</li>
                  <?php }else if($usergroup==2 || $usergroup==3){  //admin/validator (bu Nur, admin, bu etty ukm, ?>
                    <li <?php if($link=='penilaian'){echo ' class="active"';}?>  >
                        <a href="<?php echo EKIN;?>penilaian/index">
                            <i class="material-icons">assignment</i>
                            <span>Penilaian Kinerja</span>
                        </a>
                    </li>
                   <!--<li>
                        <a href="<?php echo EKIN;?>setting/check_validasi_bawahan">
                            <i class="material-icons">playlist_add_check</i>
                            <span>Check Validasi Bawahan</span>
                        </a>
                    </li>
                     <li>
                        <a href="<?php echo EKIN;?>capaian/index">
                            <i class="material-icons">event_available</i>
                            <span> Cek Capaian Kinerja</span>
                        </a>
                    </li>-->
                     <li <?php if($link=='setting'){echo ' class="active"';}?>>
                        <a href="<?php echo EKIN;?>setting/setting_aktifitas_bawahan">
                            <i class="material-icons">build</i>
                            <span>Setting Aktifitas Bawahan</span>
                        </a>
                    </li>
                        <li>
							<a href="<?php echo EKIN;?>cuti/pengajuan_cuti_pegawai">
								<i class="material-icons">local_activity</i>
								<span>Pengajuan Cuti</span>
							</a>
						</li>
                        <li <?php if($link=='data_absensi'){echo ' class="active"';}?>>
                        <a href="<?php echo EKIN;?>data_absensi/index">
                            <i class="material-icons">insert_invitation</i>
                            <span>Absensi Pegawai</span>
                        </a>
                    </li>
                    <?php }else{
						echo '
						 <li'; if($link=='kinerja'){echo ' class="active"';} echo '>
							<a href="'.EKIN.'kinerja/index">
								<i class="material-icons">event_available</i>
								<span> Input Kinerja</span>
							</a>
						</li>
						 <li'; if($link=='capaian'){echo ' class="active"';} echo '>
							<a href="'.EKIN.'capaian/cek_capaian_kinerja">
								<i class="material-icons">assignment_ind</i>
								<span>Cek Capaian Kinerja</span>
							</a>
						</li>
						
						 <li'; if($link=='data_absensi'){echo ' class="active"';} echo '>
							<a href="'.EKIN.'data_absensi/lihat_absensi_kehadiran" target="_blank">
								<i class="material-icons">assignment_ind</i>
								<span>Lihat Absensi</span>
							</a>
						</li>
						  <li'; if($link=='cuti'){echo ' class="active"';} echo '>
							<a href="'.EKIN.'cuti/pengajuan_cuti">
								<i class="material-icons">local_activity</i>
								<span>Pengajuan Cuti</span>
							</a>
						</li>
					  <li'; if($link=='setting_aktifitas'){echo ' class="active"';} echo '>
							<a href="'.EKIN.'setting_aktifitas/index">
							  <i class="material-icons">build</i>
							  <span>Pengaturan Aktifitas</span>
						  </a>
					  </li>
						';
					}?>
                    
                     <li>
							<a href="<?php echo EKIN;?>Useradmin/logout">
								<i class="material-icons">input</i>
								<span>Sign Out</span>
							</a>
						</li>
                </ul>
            </div>
            <!-- #Menu -->
            <!-- Footer -->
            <div class="legal">
                <div class="copyright">
                    &copy; 2016 - 2017 <a href="<?php echo EKIN;?>dashboard/index">E-KINERJA CILINCING</a>.
                </div>
                <div class="version">
                    <b>Version: </b> 1.0.5
                </div>
            </div>
            <!-- #Footer -->
        </aside>
        <!-- #END# Left Sidebar -->
        <!-- Right Sidebar -->
        <aside id="rightsidebar" class="right-sidebar">
            <ul class="nav nav-tabs tab-nav-right" role="tablist">
                <li role="presentation" class="active"><a href="#skins" data-toggle="tab">SKINS</a></li>
                <li role="presentation"><a href="#settings" data-toggle="tab">SETTINGS</a></li>
            </ul>
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade in active in active" id="skins">
                    <ul class="demo-choose-skin">
                        <li data-theme="red" class="active">
                            <div class="red"></div>
                            <span>Red</span>
                        </li>
                        <li data-theme="pink">
                            <div class="pink"></div>
                            <span>Pink</span>
                        </li>
                        <li data-theme="purple">
                            <div class="purple"></div>
                            <span>Purple</span>
                        </li>
                        <li data-theme="deep-purple">
                            <div class="deep-purple"></div>
                            <span>Deep Purple</span>
                        </li>
                        <li data-theme="indigo">
                            <div class="indigo"></div>
                            <span>Indigo</span>
                        </li>
                        <li data-theme="blue">
                            <div class="blue"></div>
                            <span>Blue</span>
                        </li>
                        <li data-theme="light-blue">
                            <div class="light-blue"></div>
                            <span>Light Blue</span>
                        </li>
                        <li data-theme="cyan">
                            <div class="cyan"></div>
                            <span>Cyan</span>
                        </li>
                        <li data-theme="teal">
                            <div class="teal"></div>
                            <span>Teal</span>
                        </li>
                        <li data-theme="green">
                            <div class="green"></div>
                            <span>Green</span>
                        </li>
                        <li data-theme="light-green">
                            <div class="light-green"></div>
                            <span>Light Green</span>
                        </li>
                        <li data-theme="lime">
                            <div class="lime"></div>
                            <span>Lime</span>
                        </li>
                        <li data-theme="yellow">
                            <div class="yellow"></div>
                            <span>Yellow</span>
                        </li>
                        <li data-theme="amber">
                            <div class="amber"></div>
                            <span>Amber</span>
                        </li>
                        <li data-theme="orange">
                            <div class="orange"></div>
                            <span>Orange</span>
                        </li>
                        <li data-theme="deep-orange">
                            <div class="deep-orange"></div>
                            <span>Deep Orange</span>
                        </li>
                        <li data-theme="brown">
                            <div class="brown"></div>
                            <span>Brown</span>
                        </li>
                        <li data-theme="grey">
                            <div class="grey"></div>
                            <span>Grey</span>
                        </li>
                        <li data-theme="blue-grey">
                            <div class="blue-grey"></div>
                            <span>Blue Grey</span>
                        </li>
                        <li data-theme="black">
                            <div class="black"></div>
                            <span>Black</span>
                        </li>
                    </ul>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="settings">
                    <div class="demo-settings">
                        <p>GENERAL SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Report Panel Usage</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Email Redirect</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>SYSTEM SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Notifications</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Auto Updates</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>ACCOUNT SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Offline</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Location Permission</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>
        <!-- #END# Right Sidebar -->
    </section>
