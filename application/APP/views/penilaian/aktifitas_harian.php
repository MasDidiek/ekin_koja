<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Ekinerja Cilincing</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>materialdesignicons.min.css">
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>dataTables.bootstrap4.css">
  <link rel="stylesheet" href=" https://cdn.jsdelivr.net/npm/pretty-checkbox@3.0/dist/pretty-checkbox.min.css">
 
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
 <style>
 	  table tr td, th
	{
	  padding:10px !important;
	  font-size:13px !important;
	}
	
	.mybtn
	{
		padding:5px 10px;
		text-decoration:none;
		font-size:12px;
	}
	
	
	.btn-check_all
	{
		background:#219327;
		color:#FFF;
		padding:5px 10px;
		font-size:14px;
		margin-right:5px;
	}
	.btn-check_all:hover
	{
		background:#1B7620;
		color:#FFF;
		text-decoration:none;
	}
	
	.btn-reset
	{
		background:#C11A1C;
		color:#FFF;
		padding:5px 10px;
		font-size:14px;
	}
	
	.btn-reset:hover
	{
		background:#782021;
		text-decoration:none;
		color:#FFF;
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
 
      <?php  $this->load->view('master/new_menu');?>
      
      <?php
				$id_pegawai 	= $this->uri->segment(3);
				$bln 	= $this->session->userdata('bln');
				$bln_db  = $this->session->userdata('bln_db');
				$tahun = $this->session->userdata('periode_tahun');
				$bulan = $this->session->userdata('periode_bulan');
				if($bulan=='')
				{
				// print_array($data_pegawai);
				$tahun = date('Y');
				$bulan = date('m');
				}else{
				if($bulan < 10)
				{
				  $bulan = '0'.$bulan;
				}
				}
				$id_validator_session	= $this->session->userdata('id_validator_session');
				
				$arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
				$from = $this->uri->segment(3);
				if($from=='')
				{
				$offset = 0;
				}else{
				$offset = $from;
				}		
					
	  ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Penilaian Kinerja</h2>
                    <p class="mb-md-0">Penilaian Kinerja Pegawai</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Penilaian Kinerja</p>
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
                  <p class="card-title">Penilaian Kinerja Pegawai</p>
				  
				  <h4> 
					<?php echo $detPegawai[0]->nama;?><br>
                     <small>[<?php echo $detPegawai[0]->nip;?>]</small>
                   </h4>
                   
                   <h5> Penilaian Aktifitas &nbsp; - &nbsp; Periode  <?php echo getBulan($bulan);?> <?php echo $tahun;?></h5>
                                             
                  <div class="panel-options">
                            <?php
                                $pending = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 'nol');
                                $setujui = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 1);
                                $tolak  = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 2);
                                $total = $setujui+$tolak;
                            ?>
                          <a href="#" class="btn btn-success btn-xs"><?php echo $setujui;?> disetujui</a>
                          <a href="#" class="btn btn-danger btn-xs"> <?php echo $tolak;?> ditolak</a>
                          <a  href="#" class="btn btn-warning btn-xs"><?php echo $pending;?> belum </a>
                      
                       
                  </div>
                       
                       <br><br>                   
                            
					 	<form method="post" action="<?php echo EKIN;?>penilaian/save_validasi/<?php echo $id_pegawai.'/'.$bulan.'/'.$tahun;?>">
                              <a href="<?php echo base_url();?>penilaian/index" class="btn btn-danger btn-sm">Kembali</a>
                              
                               <br><br>   
                                  <?php
								    if(count($datalist) > 0)
								    {
									  $tgl_inisial = '';
									  
									  for($i=0; $i < count($datalist); $i++)
									  {
										  $tgl = $datalist[$i]->tgl;
										  $neDate = format_slash($tgl);
										  
										  if($tgl <> $tgl_inisial)
										  {
											  
											$no = 0;
										 	 echo ' <div class="alert alert-primary">
											 '.format_hari($tgl).', '.format_semi($tgl).'
											  		<a href="'.base_url().'penilaian/reset_validasi/'.$tgl.'/'.$id_pegawai.'" class="btn-reset" style="float:right" onClick="return confirm(\'reset validasi tanggal '.$neDate.'?\');"> <i class="mdi mdi-reload"></i> Reset</a>
											 	 <a href="'.base_url().'penilaian/check_all/'.$tgl.'/'.$id_pegawai.'" class="btn-check_all" style="float:right" onClick="return confirm(\'setujui semua aktifitas tanggal '.$neDate.'?\');"> <i class="mdi mdi-check-all"></i> Setujui Semua</a>
                                          		<div style="clear:both"></div>
											 </div>';
											 
											 echo '
												 <table class="table table-bordered">
											   		<thead>
                                             			 <tr>
                                                            <th style="text-align:center">No.</th>
                                                            <th width="100">Waktu</th>
                                                            <th width="400">Kegiatan</th>
															<th width="600">Deskripsi Pekerjaan</th>
															<th>Volume</th>
															<th>Total</th>
                                                            <th style="text-align:center" colspan="2"> Action <br>
                                                            </th>
                                                        </tr>
                                                    </thead>';
											 
											 
											 
											 
											 
											 echo ' <tbody>';
											 $tgl_inisial = $tgl;  
											 
											  $totalKinerjaHarian=0;
											 	 for($a=0; $a < count($datalist); $a++)
									 			 {
													 	$tgl2 = $datalist[$a]->tgl;
														$id = $datalist[$a]->id;
														$jam_mulai = $datalist[$a]->jam_mulai;
														$jam_selesai = $datalist[$a]->jam_selesai;
														$volume = $datalist[$a]->volume;
														$ket = $datalist[$a]->ket;
														$status = $datalist[$a]->status;
														$nama_kegiatan = $datalist[$a]->nama_kegiatan;
														$waktu = $datalist[$a]->waktu;
														
														$jns_kegiatan = $datalist[$a]->jns_kegiatan;
														
														$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');
														
														if($status==0)
														{
														  $flag = '<span class="badge badge-warning">Belum</span>';
														}elseif($status==1){
														  $flag = '<span class="badge badge-success">Disetujui</span>';
														}else{
														  $flag = '<span class="badge badge-danger">Ditolak</span>';
														}
													 	
													    
														if($status==1)
														{
															$checkYes = 'checked';
															$checkNo = '';
														}elseif($status==2){
															$checkYes = '';
															$checkNo = 'checked';
														}else{
															$checkYes = '';
															$checkNo = '';
														}
														
														
														 if($tgl_inisial == $tgl2)
														 {
															$totalHarian 		= $waktu*$volume;	
															$totalKinerjaHarian = $totalKinerjaHarian +$totalHarian;
												 
												 			$no = $a+1;
															 echo ' <tr>
															 			<input type="hidden" name="id_kinerja[]" value="'.$id.'">
																		<td style="text-align:center; width:50px;">'.$no.'</td>
																		<td style="text-align:center; width:120px;">'.date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai)).'</td>
																		<td><strong>'.$jns.'</strong> - '.$nama_kegiatan.' ('.$waktu.')</td>
																		<td>'.$ket.' </td>
																		<td style="text-align:center; width:50px;">'.$volume .' </td>
																		
																		<td style="text-align:right; width:50px;">'.$totalHarian.'</td>
																		
																		<td  style="text-align:center;"> 
																		<div class="pretty p-svg p-curve"> 
																			<input type="checkbox" class="approve" name="checkid" value="'.$id.'" '.$checkYes.' id="approve_'.$id.'"/>
																			<div class="state p-success">
																				<!-- svg path -->
																				<svg class="svg svg-icon" viewBox="0 0 20 20">
																					<path d="M7.629,14.566c0.125,0.125,0.291,0.188,0.456,0.188c0.164,0,0.329-0.062,0.456-0.188l8.219-8.221c0.252-0.252,0.252-0.659,0-0.911c-0.252-0.252-0.659-0.252-0.911,0l-7.764,7.763L4.152,9.267c-0.252-0.251-0.66-0.251-0.911,0c-0.252,0.252-0.252,0.66,0,0.911L7.629,14.566z" style="stroke: white;fill:white;"></path>
																				</svg>
																				<label>Setujui</label>
																			</div>
																		</td>
																		<td style="text-align:center;">
																		
																		  
																		  
																			
																			<div class="pretty p-svg p-curve"> 
																			<input type="checkbox"  class="reject" name="checkid" value="'.$id.'" '.$checkNo.' id="reject_'.$id.'"/>
																			<div class="state p-danger">
																				<!-- svg path -->
																				<svg class="svg svg-icon" viewBox="0 0 20 20">
																					<path d="M7.629,14.566c0.125,0.125,0.291,0.188,0.456,0.188c0.164,0,0.329-0.062,0.456-0.188l8.219-8.221c0.252-0.252,0.252-0.659,0-0.911c-0.252-0.252-0.659-0.252-0.911,0l-7.764,7.763L4.152,9.267c-0.252-0.251-0.66-0.251-0.911,0c-0.252,0.252-0.252,0.66,0,0.911L7.629,14.566z" style="stroke: white;fill:white;"></path>
																				</svg>
																				<label>Tolak</label>
																			</div>
    </div>	
																		</td>
															 	 </tr>';
														 }
												}
											 echo '
												<tr style="background:#FFF"> 
												  <td colspan="6"><strong>Total Kinerja Harian</strong></td>
												 <td style="text-align:right;"><strong>'.$totalKinerjaHarian.'</strong></td>
												 <td>&nbsp;</td>
												</tr>
												</tbody>';
											 
											echo ' </table>';
										  }
									
										
										
									  } // close for
								  
								  } //close if
								  ?>   
                                  
                                  <br><br>
                                  <a href="<?php echo base_url();?>penilaian/index" class="btn btn-danger btn-sm">Kembali</a>

                                    
                              </form>
                  <div id="cash-deposits-chart-legend" class="d-flex justify-content-center pt-3"></div>
                  <canvas id="cash-deposits-chart"></canvas>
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

  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>
 
 
 
        
 <script>
 	$(document).ready(function(e) {
        $(".approve").click(function() {
            var id = $(this).val();
			$("#reject_"+id).prop("checked", false);
			
				$.ajax({
                    type: 'POST',
                    url: '<?php echo MAIN_URL;?>penilaian/change_status_approve',
                    data: "id="+id,
                    success: function(msg) {
                    }
                })
               
        });
		
		$(".reject").click(function() {
            var id = $(this).val();
			
			$("#approve_"+id).prop("checked", false);
			$.ajax({
                    type: 'POST',
                    url: '<?php echo MAIN_URL;?>penilaian/change_status_reject',
                    data: "id="+id,
                    success: function(msg) {
                    }
                })

			
        });
    });
</script>




</body>
</html>
