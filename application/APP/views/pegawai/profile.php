<!DOCTYPE html>
<html lang="en">
<head>
 <?php $this->load->view('master/meta'); ?>
<style>
.profile-image{
    width:100%;
}
.text-orange{
    color:#ffc607;
}

.table-profile td{
    color:#333;
   
}
.badge{
	border-radius:5px;
}

.change-status{
	font-size:13px;
	color:#166F9A;
	cursor:pointer;
	padding:5px;
	border-radius:3px;
}

#status_kerja{
	border:1px solid #CCC;
	padding:5px;
	display:none;
	font-size:12px;
}
</style>
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
          <a class="navbar-brand brand-logo" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/new_logo.PNG" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-sort-variant"></span>
          </button>
        </div>  
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-4 w-100">
          <li class="nav-item nav-search d-none d-lg-block w-100">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="search">
                  <i class="mdi mdi-magnify"></i>
                </span>
              </div>
              <input type="text" class="form-control" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <?php
            $this->load->view('master/top_profile');
        ?>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
 
      <?php  
	  		$this->load->view('master/new_menu');

			$id_pegawai = $this->uri->segment(3);
			$usergroup = $this->session->userdata('usergroup');
			$tahun 		= $this->session->userdata('periode_tahun');
			$bulan 		= $this->session->userdata('periode_bulan');
			$day       = date('d');
			$month     = $bulan;
			$year      = $tahun;
			
		
	?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Profile pegawai</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Data pegawai</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                </div>
              </div>
            </div>
          </div>
		  
        
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title">Profile pegawai</p>
		
                  
                 <?php
                     $id_pegawai = $this->uri->segment(3);
					$usergroup = $this->session->userdata('usergroup');
					
					$tahun 		= $this->session->userdata('periode_tahun');
					$bulan 		= $this->session->userdata('periode_bulan');
					
					$today 		= date('Y-m-d');
					$day   		= date('d');
					$month 		= $bulan;
					$year  		= $tahun;
				
					$arrayBulan = array_bulan();
					
					$nama_bulan = getBulan($bulan);
					
					$totalJam   	= $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
					
					//print_array($detail_pegawai);
					$id_pegawai = $detail_pegawai[0]->id_pegawai;
					$nama = $detail_pegawai[0]->nama;
					$tgl_masuk = $detail_pegawai[0]->tgl_masuk;
					$jabatan = $detail_pegawai[0]->jabatan;
					$status = $detail_pegawai[0]->status;
					$pendidikan = $detail_pegawai[0]->id_pend;
					$NIP = $detail_pegawai[0]->nip;
					$photo = $detail_pegawai[0]->photo;
					$no_ktp = $detail_pegawai[0]->no_ktp;
					$npwp = $detail_pegawai[0]->npwp;
					$no_hp = $detail_pegawai[0]->no_hp;
					$status = $detail_pegawai[0]->status;
					$id_puskesmas = $detail_pegawai[0]->id_puskesmas;
					$kota_lahir = $detail_pegawai[0]->kota_lahir;
					$tgl_lahir = $detail_pegawai[0]->tgl_lahir;
					
					$alamat = $detail_pegawai[0]->alamat;
					$jns_kel = $detail_pegawai[0]->jns_kel;
					$status_pernikahan = $sp = $detail_pegawai[0]->status_pernikahan;
					$status_pegawai = $detail_pegawai[0]->status_pegawai;
					$status_kerja   = $detail_pegawai[0]->status_kerja;
					$id_bagian      = $detail_pegawai[0]->id_bagian;
					$sel = 'selected="selected"';
					
					$nama_jabatan = $detail_pegawai[0]->nama_jabatan;
					$puskesmas = $detail_pegawai[0]->puskesmas;
					
					
					
					
					$id_validator = $detail_pegawai[0]->id_validator;
					$no_rekening = $detail_pegawai[0]->no_rekening;
					
					$validator = $this->master_model->getNamaValidator($id_validator);
					
					if($photo==''){
						$photo ='user.png';
					}
					
					if($jns_kel==1){
					     $sex = 'Laki-laki';
					}else{
					     $sex = 'Perempuan';
					}
					
					if($status_kerja==1){
						$jobStatus = '<span class="badge badge-success">Active</span>';
					}else if($status_kerja==2){
						$jobStatus = '<span class="badge badge-danger">Non Active</span>';
					}else{
						$jobStatus = '<span class="badge badge-warning">Cuti Hamil</span>';
					}
					
					
					
					if($status_pernikahan==1){
					    $status_kawin = 'Lajang';
					}else if($status_pernikahan==2){
					     $status_kawin = 'Menikah';
					}else if($status_pernikahan==3){
					     $status_kawin = 'Duda/Janda';
					}else{
					    
					}
					
					$usia = datediff('yyyy', $tgl_lahir, $today);
					
					$masaKerja  = hitungMasaKerja($tgl_masuk, $today);
					$masa_kerja = $masaKerja['tahun'].' tahun '.$masaKerja['bulan'].' bulan'; 
					//print_array($masaKerja);
                 ?>
                  <div class="cleaner"></div>
                  	
                         <div class="row">
                           <div class="col-md-4"> 
                            
                                <img src="<?php echo base_url();?>uploads/photo/<?php echo $photo;?>" alt="profile" class="profile-image">
       
                           </div>
                           
                            <div class="col-md-6">
                                <div style="padding-left:20px">
                                    <h1 class="text-orange"><?php echo $nama;?></h1>   
                                    <h5><?php echo $nama_jabatan;?> <span class="text-primary">@<?php echo $puskesmas;?></h5></span>
                                    Join Date : <?php echo format_slash($tgl_masuk);?> <strong> (<?php echo $masa_kerja;?>)</strong>
                                    <p>&nbsp; </p>
                                    
                                  
                                    <table class="table-profile">
                                         <tr>
                                              <td width="200">NIP</td>
                                              <td width="20">:</td>
                                              <td><?php echo $NIP;?></td>
                                         </tr>
                                           
                                       
                                          <tr height="30">
                                              <td>Birtdate</td>
                                              <td width="20">:</td>
                                              <td><?php echo format_view($tgl_lahir);?></td>
                                         </tr>
                                           <tr>
                                              <td>Birth at</td>
                                              <td width="20">:</td>
                                              <td><?php echo $kota_lahir;?></td>
                                         </tr>
                                           <tr>
                                              <td>Age</td>
                                              <td width="20">:</td>
                                              <td><?php echo $usia ;?> tahun</td>
                                         </tr>
                                            <tr height="30">
                                              <td>Sex</td>
                                              <td width="20">:</td>
                                              <td><?php echo $sex;?></td>
                                         </tr>
                                          <tr height="30">
                                              <td>Status</td>
                                              <td width="20">:</td>
                                              <td><?php echo $status_kawin;?></td>
                                         </tr>
                                           <tr height="60">
                                              <td>Address</td>
                                              <td width="20">:</td>
                                              <td><?php echo $alamat;?></td>
                                         </tr>
                                         
                                          <tr>
                                              <td>ID Card No</td>
                                              <td width="20">:</td>
                                              <td><?php echo $no_ktp;?></td>
                                         </tr>
                                         
                                          <tr height="30">
                                              <td>NPWP</td>
                                              <td width="20">:</td>
                                              <td><?php echo $npwp;?></td>
                                         </tr>
                                         
                                          <tr>
                                              <td>Phone</td>
                                              <td width="20">:</td>
                                              <td><?php echo $no_hp;?></td>
                                         </tr>
                                          <tr height="50">
                                              <td>Status</td>
                                              <td width="20">:</td>
                                              <td><?php echo $jobStatus;?> &nbsp;&nbsp;&nbsp;

                                      <a href="<?php echo base_url();?>pegawai/change_status_kerja/<?php echo $id_pegawai;?>/1" class="btn tbn-default">Active</a>
                                      <a href="<?php echo base_url();?>pegawai/change_status_kerja/<?php echo $id_pegawai;?>/2" class="btn tbn-default">Non Active</a>
                                      <a href="<?php echo base_url();?>pegawai/change_status_kerja/<?php echo $id_pegawai;?>/3" class="btn tbn-default">Cuti Melahirkan</a>
                                  
                                                  
                                              </td>
                                         </tr>
                                         
                                           <tr height="80">
                                              <td>Penanggung Jawab</td>
                                              <td width="20">:</td>
                                              <td><?php echo $validator;?></td>
                                         </tr>
                                         
                                         
                                         
                                    </table>
                                </div> 
                                 
                               
                           
                           </div>
                         </div>   
                              
                              
             
      
                </div>
              </div>
            </div>
        
          </div>
        
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2018 <a href="https://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->

 
  <!-- Custom js for this page-->
  <script src="<?php echo base_url();?>assets/js/custom/dashboard.js"></script>
  <script>
    $(document).ready(function(e) {
		$("#ganti_status").click(function(e) {
             $("#status_kerja").show();
        });
		
		$("#status_kerja").change(function() {
            var status_baru = $(this).val();
			var id_pegawai  = '<?php echo $id_pegawai;?>';
			     $(".loader2").show();
				 $.ajax({
						type: "POST",
						dataType: "html",
						url: "<?php echo base_url();?>pegawai/change_status_kerja",
						data:"id_pegawai="+id_pegawai+"&status_kerja="+status_baru,
						success: function(msg){
							setTimeout(function(){location.reload()}, 1000);
						}
					});
			
        });
        
    });
  </script>
</body>
</html>
