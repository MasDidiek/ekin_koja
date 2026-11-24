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
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <style>
	.container-flex
	{
		width:100%;
		background:#FFF;
		display: flex;
		justify-content: space-between;
		padding:20px 0;
		
	}
   
   .grid{
	    flex: 1;
		margin-right:20px;
		height:200px;
		background:#FFF;
		border-radius:3px;
   }
   .home
   {
	   background:#FFE6E7; 
	    height:100%;
		color:#8A1315;
	    
   }
   .logout
   {
	
	    background:#FFFEF2;
		 height:100%;
   }
   .search{
	  background:#E0E8FC;
	  height:100%;
	  color:#104174;
   }
   .bobot
   {
	  background:#FDFBE4;
	   height:100%;
	   color:#B37605;
	  
   }
   
     .total
   {
		background:#DFFFE2;
		flex:1.5;
		margin-right:0;
		height:100%;
		color:#13720C;
	   
   }
   
   .note{
	   width:55%;
	   height:100px;
	   float:left;
	   padding:10px;
   }
   
   .value{
		
		width:43%;
		height:100px;
		float:right;
		padding:10px;
		font-size:26px;
		text-align:center;
		font-weight:bold;
		padding-top:30px;
   }
   
   .mytable{
    width:100% ;
   }
   .mytable td{
     border:1px solid #F8F8F8;
     padding: 8px 0;
	 font-size:14px;
  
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
					$id_pegawai = $this->uri->segment(3);
					$usergroup = $this->session->userdata('usergroup');
					$tahun 		= $this->session->userdata('periode_tahun');
					$bulan 		= $this->session->userdata('periode_bulan');
					$day = date('d');
					$month =$bulan;
					$year = $tahun;
					
					$bulanNow = date('m');
					$now = date('Y-m-d');
					$arrayBulan = array_bulan();
					
					$totalJam   	= $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
			
					
			?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Capaian</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Capaian Kinerja Pegawai</p>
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
                  <p class="card-title">Capaian Kinerja Pegawai</p>
				  
                    
                    <p>
                      <form method="post" name="search" action="<?php echo EKIN;?>capaian/change_date">
                    
                        <select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
                        <?php
                          for($b=0; $b < 13; $b++)
                          {
                            if($bulan==$b)
                            {
                              $slc = 'selected="selected"';
                            }else{
                              $slc = '';
                            }
                            echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                          }
                        ?>
                        </select>
                        <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
                        <?php
                          for($c=2019; $c < 2025; $c++)
                          {
                            if($tahun==$c)
                            {
                              $sl = 'selected="selected"';
                            }else{
                              $sl = '';
                            }
                            echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';
                          }
                        ?>
                        </select>
                      <button type="submit"  class="btn btn-primary">
                        Submit
                      </button>
                    
                      </form>
                    </p>
                  
                  
                  <?php
				  
				  //print_array($rekap_tkd);
				  
					$cuti 		 = $rekap_tkd[0]->cuti;
					$izin 		 = $rekap_tkd[0]->izin;
					$sakit 		 = $rekap_tkd[0]->sakit;
					$telat 		 = $rekap_tkd[0]->telat;
					$alpa 		 = $rekap_tkd[0]->alpa;
					$total_menit = $rekap_tkd[0]->total_menit;
					
					$totalMenitIzin  = $izin*300;
					$totalMenitSakit = $sakit*300;
					$totalMenitCuti  = $cuti*300;
					$totalMenitAlpa  = $alpa*600;
					
					//$totalPengurang = $totalMenitIzin+$totalMenitSakit+$telat;
					
					$waktuEfektif = $totalJam-$total_menit ;
					
					
					$bobot_aktifitas = $rekap_tkd[0]->bobot_aktifitas;
					$perilaku = $rekap_tkd[0]->perilaku;
					$serapan = $rekap_tkd[0]->serapan;
					$total = $rekap_tkd[0]->total;
					
				  
				  ?>
                  <br><br>
                         <div class="row">
                               <div class="col-md-3"> 
                                    <div class="home">
                                    	
                                    	<div class="note">
                                            <i class="mdi mdi-buffer text-danger" style="font-size:56px;"></i>
                                            <br>
                                             Bobot Aktifitas
                                         </div>
                                         <div class="value">
                                           <?php echo $bobot_aktifitas;?> <small>%</small>
                                         </div>
                                         
                                    </div>
                               
                               </div>
                              <div class="col-md-3">
                                    <div class="search">
                                        <div class="note">
                                            <i class="mdi mdi-emoticon-happy   text-info" style="font-size:56px;"></i>
                                            <br>
                                             Perilaku
                                         </div>
                                         <div class="value">
                                           <?php echo $perilaku;?> <small>%</small>
                                         </div>
                                    </div>
                              </div>
                              
                               <div class="col-md-3">
                                    <div class="bobot">
                                        <div class="note">
                                            <i class=" mdi mdi-coin  text-warning" style="font-size:56px;"></i>
                                            <br>
                                             Serapan
                                         </div>
                                         <div class="value">
                                           <?php echo $serapan;?> <small>%</small>
                                         </div>
                                    </div>
                              </div>
                              
                               <div class="col-md-3">
                                    <div class="total">
                                        <div class="note">
                                            <i class=" mdi mdi-elevation-rise  text-success" style="font-size:56px;"></i>
                                            <br>
                                             Total Capaian
                                         </div>
                                         <div class="value">
                                           <?php echo $total;?> <small>%</small>
                                         </div>
                                    </div>
                              </div>
                              
                              <div class="cleaner"></div>
                          <p>
                            <a href="<?php echo base_url();?>pegawai/profile_pegawai/<?php echo $id_pegawai;?>">Profile</a>
                          </p>
                        </div>   
			     
                    <div class="row">

						<div class="col-md-5 grid-margin stretch-card">
                              <div class="card">
                                <div class="card-body">
                                  <h4 class="card-title text-primary">Kehadiran</h4>
                                      <p>
                                           <table class="mytable">
                                            <tr>
                                               <td>Terlambat</td>
                                               <td align="right"><strong><?php echo $telat;?></strong> menit</td>
                                            </tr>
                                            <tr>
                                               <td>Izin</td>
                                               <td align="right"><strong><?php echo $izin;?></strong> hari (<?php echo $totalMenitIzin;?> menit) </td>
                                            </tr>
                                            <tr>
                                               <td>Sakit</td>
                                               <td align="right"><strong><?php echo $sakit;?></strong> hari (<?php echo $totalMenitSakit;?> menit)</td>
                                            </tr>
                                            <tr>
                                               <td>Alpa</td>
                                               <td align="right"><strong><?php echo $alpa;?></strong> hari (<?php echo $totalMenitAlpa;?> menit)</td>
                                            </tr>
                                            <tr>
                                               <td>Total Menit Pengurang <br>
                                                <small class="text-danger">(<em>terlambat+izin+sakit+alpa</em>)</small>
                                               </td>
                                               <td align="right"><strong><?php echo rupiah($total_menit);?></strong> menit</td>
                                            </tr>
                                            <tr>
                                               <td>Total Jam Kerja &nbsp;( <strong><?php echo getBulan($bulan);?> &nbsp;  <?php echo $tahun;?> </strong>)</td>
                                               <td align="right"><strong> <?php echo rupiah($totalJam);?> </strong> menit</td>
                                            </tr>
                                            <tr>
                                               <td>Waktu Efektif <br>  <small class="text-warning">(<em>maksimal waktu kerja efektif</em>)</small></td>
                                               <td align="right">
                                                 <h3> <?php echo rupiah($waktuEfektif);?>  menit</h3> 
                                               </td>
                                            </tr>
                                         
                                           </table>
                                    </div>
                                  </div>
                            </div>
                            
                         
                                <div class="col-md-3 grid-margin stretch-card">
                                      <div class="card">
                                        <div class="card-body">
                                          <h4 class="card-title text-info">Kinerja</h4>
                                          <p class="card-description">
                                             Total Menit input kegiatan
                                          </p>
                                          <h3><?php echo rupiah($total_input);?> menit</h3>
                                          <br>
                                          <p class="card-description">
                                             Total Menit  kegiatan  disetujui
                                          </p>
                                            <h3><?php echo rupiah($input_accept);?> menit</h3>
                                           <br>
                                          <p class="card-description">
                                             Total Menit  kegiatan ditolak
                                          </p>
                                            <h3><?php echo rupiah($input_reject);?> menit</h3>
                                       
                                        </div>
                                     
                                      </div>
                                    </div>
                                    
                                     <div class="col-md-4 grid-margin stretch-card">
                                           <div class="card"  style="background:#EFFFF1">
                                                <div class="card-body">
                                                  <h4 class="card-title text-success">Perhitungan Nilai Aktifitas</h4>
                                                  
                                                  <?php
												    if($cuti <> 0)
													{
														
														echo ' <p class="card-description">
																	 Menit Penambah
																  </p>
																   Cuti :  <strong>'.$cuti.'</strong> x 300 &nbsp; 
																   = <strong>'.$totalMenitCuti.' </strong> menit';
																   
																   
																   
													 $input_accept = $input_accept+$totalMenitCuti;
													}
												  ?>
                                             <br><br> 
                                             <p>
                                             	Bobot Aktifitas = <strong>(Nilai Aktifitas * 70 ) / 100</strong>
                                             </p>   
                                             <p>Nilai Aktifitas = (<strong>Min</strong> /<strong> Total Menit</strong>) x 100</p>
                                             <br>    
                                             <p> = Min [<strong>waktu efektf</strong> - <strong>kinerja</strong>]</p>
                                             <p> = Min [<strong><?php echo rupiah($waktuEfektif);?> </strong> - <strong><?php echo rupiah($input_accept);?></strong>]</p>
                                             <?php
											   $min = $waktuEfektif;
											   if($waktuEfektif > $input_accept)
											   {
												     $min = $input_accept;
											   }
											   
											   
											   $nilaiAktifitas  = round(($min/$totalJam)*100,2); 
											   $AktifitasBobot  = round(($nilaiAktifitas*70)/100,2); 
											 ?>
                                             <h5> =  <?php echo rupiah($min);?></h5>
                                             <br>
                                             
                                             <p>Nilai Aktifitas = (<strong><?php echo rupiah($min);?>
                                             	</strong> / <strong><?php echo rupiah($totalJam);?></strong>) *  <strong>100</strong>
                                             </p>
                                         
                                             <p>
                                             	Nilai Aktifitas = <strong><?php echo $nilaiAktifitas;?></strong>
                                             </p>
                                             <br>
                                             <p>Bobot Aktifitas = (<strong><?php echo $nilaiAktifitas;?></strong> * <strong>70</strong>) /<strong>100</strong></p>
                                             
                                             <h3 class="text-success"> = <?php echo $AktifitasBobot;?> %</h3>
                                             
                                            </div>
                                       </div>
                                    </div>
                                    
                              </div>   
                              
                              
                          
                            
                       
             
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
  <!-- Plugin js for this page-->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>
 
</body>
</html>
