<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>

	<style>
	 .main-menu
	 {
		 background:#FFF;
		 width:100%;
		 height:auto;
		 padding:10px;
	 }
	 table
	 {
		 width:100%;
		 border-collapse:collapse;
	 }
	 
	 table tr th
	 {
		 padding:5px 2px;
		 text-align:center;
		 font-size:11px;
		 border:1px solid #CCC;
	 }
	 
	  table tr td
	 {
		 padding:5px;
		 text-align:left;
		 font-size:11px;
		 border:1px solid #CCC;
	 }
	 
	 .menu-button
	 {
		 width:100%;
		 height: 200px;
		 border-radius:5px;
		 text-align:center;
		 background:#FFF;
		
	 }
	 .menu-button img
	 {
		 margin: 0 auto;
	 }
	 .title-menu
	 {
		 height:auto;
		 margin-top:30px;
		 font-weight:bold;
	 }
	body{
	   background:#f8f8f8;
	}
	.bg_blue
	{
		background:#0097be;

	}
	.myButton {
			-moz-box-shadow: 0px 1px 0px 0px #f0f7fa;
			-webkit-box-shadow: 0px 1px 0px 0px #f0f7fa;
			box-shadow: 0px 1px 0px 0px #f0f7fa;
			background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #33bdef), color-stop(1, #019ad2));
			background:-moz-linear-gradient(top, #33bdef 5%, #019ad2 100%);
			background:-webkit-linear-gradient(top, #33bdef 5%, #019ad2 100%);
			background:-o-linear-gradient(top, #33bdef 5%, #019ad2 100%);
			background:-ms-linear-gradient(top, #33bdef 5%, #019ad2 100%);
			background:linear-gradient(to bottom, #33bdef 5%, #019ad2 100%);
			filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#33bdef', endColorstr='#019ad2',GradientType=0);
			background-color:#33bdef;
			-moz-border-radius:3px;
			-webkit-border-radius:3px;
			border-radius:3px;
			border:1px solid #057fd0;
			display:inline-block;
			cursor:pointer;
			color:#ffffff;
			font-family:Arial;
			font-size:15px;
			font-weight:bold;
			padding:3px 24px;
			text-decoration:none;
			text-shadow:0px -1px 0px #5b6178;
		}
		.myButton:hover {
			background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #019ad2), color-stop(1, #33bdef));
			background:-moz-linear-gradient(top, #019ad2 5%, #33bdef 100%);
			background:-webkit-linear-gradient(top, #019ad2 5%, #33bdef 100%);
			background:-o-linear-gradient(top, #019ad2 5%, #33bdef 100%);
			background:-ms-linear-gradient(top, #019ad2 5%, #33bdef 100%);
			background:linear-gradient(to bottom, #019ad2 5%, #33bdef 100%);
			filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#019ad2', endColorstr='#33bdef',GradientType=0);
			background-color:#019ad2;
		}
		.myButton:active {
			position:relative;
			top:1px;
		}
		
		.today {
			-moz-box-shadow: 0px 1px 0px 0px #fff6af;
			-webkit-box-shadow: 0px 1px 0px 0px #fff6af;
			box-shadow: 0px 1px 0px 0px #fff6af;
			background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #ffec64), color-stop(1, #ffab23));
			background:-moz-linear-gradient(top, #ffec64 5%, #ffab23 100%);
			background:-webkit-linear-gradient(top, #ffec64 5%, #ffab23 100%);
			background:-o-linear-gradient(top, #ffec64 5%, #ffab23 100%);
			background:-ms-linear-gradient(top, #ffec64 5%, #ffab23 100%);
			background:linear-gradient(to bottom, #ffec64 5%, #ffab23 100%);
			filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffec64', endColorstr='#ffab23',GradientType=0);
			background-color:#ffec64;
			-moz-border-radius:3px;
			-webkit-border-radius:3px;
			border-radius:3px;
			border:1px solid #ffaa22;
			display:inline-block;
			cursor:pointer;
			color:#333333;
			font-family:Arial;
			font-size:15px;
			font-weight:bold;
			padding:3px 24px;
			text-decoration:none;
			text-shadow:0px 1px 0px #ffee66;
		}
		.today:hover {
			background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #ffab23), color-stop(1, #ffec64));
			background:-moz-linear-gradient(top, #ffab23 5%, #ffec64 100%);
			background:-webkit-linear-gradient(top, #ffab23 5%, #ffec64 100%);
			background:-o-linear-gradient(top, #ffab23 5%, #ffec64 100%);
			background:-ms-linear-gradient(top, #ffab23 5%, #ffec64 100%);
			background:linear-gradient(to bottom, #ffab23 5%, #ffec64 100%);
			filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffab23', endColorstr='#ffec64',GradientType=0);
			background-color:#ffab23;
		}
	

	</style>
</head>


<?php  $err= $this->uri->segment(3);?>
<body class="theme-cyan" >
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
   
    <?php 
	$this->load->view('ekin/master/navbar');
	$this->load->view('ekin/master/left_sidebar');
	$id_validator_session	= $this->session->userdata('id_validator_session');
	
	$tahun = $this->session->userdata('periode_tahun');
	$bulan = $this->session->userdata('periode_bulan');
	if($bulan=='')
	{
		// print_array($data_pegawai);
		$tahun = date('Y');
		$bulan = date('m');
	}
	
	$today = date('Y-m-d');
	
	
	$newdate  = $this->session->userdata('tgl_dashboard');
	if($newdate=='')
	{
		$newdate  = $today;
	}
		
	
	
	$prev_date = dateMinus($newdate, 1);
	$next_date = datePlus($newdate, 1);
	
	 ?>
     
    <section class="content">
        <div class="container-fluid">
           
            <!-- Widgets -->
               <div class="row">
               
               
                  
                     <div class="block-header">
                        <h2>DASHBOARD</h2>
                    </div>
                    
                     <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>KINERJA HARIAN</h2>
                        </div>
                        <div class="body">
                        	
                             <a href="<?php echo base_url();?>dashboard/createSessionDashboard/<?php echo $prev_date;?>" class="myButton">&laquo; Prev</a> 
                           		<a href="<?php echo base_url();?>dashboard/createSessionDashboard/<?php echo $today;?>" class="today">Hari Ini</a>
                          	<a href="<?php echo base_url();?>dashboard/createSessionDashboard/<?php echo $next_date;?>" class="myButton">Next &raquo;</a>
                            
                           
                        
                        <br><br>
                        
                         <h5><?php echo format_hari($newdate).', &nbsp;'.format_semi($newdate);?></h5>
                         
                          <br><br>
                            <div class="table-responsive">
                                <table border="1">
                                    <thead>
                                    
                                        <tr>
                                          <th style="width:50">No</th>
                                          <th style="width:200">Nama Kegiatan</th>
                                           <th style="width:50">Volume</th>
											<?php
                                            
                                            $time = getWaktu();
                                            
                                        
                                            for($a=0; $a < count($time); $a++)
                                            {
                                                
                                                
                                                echo '  <th>'.$time[$a].'</th>';
                                            }
                                             
                                            ?>
                                         
                                        </tr>
                                    </thead>
                                    
                                    <?php
									
									 for($a=0; $a < count($aktifitas_pegawai); $a++)
										{
											
											$id_aktifitas   = $aktifitas_pegawai[$a]->id;
											$jns_kegiatan   = $aktifitas_pegawai[$a]->jns_kegiatan;
											$jam_mulai 	    = $aktifitas_pegawai[$a]->jam_mulai;
											$jam_selesai    = $aktifitas_pegawai[$a]->jam_selesai;
											$volume 		= $aktifitas_pegawai[$a]->volume;
											$nama_kegiatan  = $aktifitas_pegawai[$a]->nama_kegiatan;
											$ket 		    = $aktifitas_pegawai[$a]->ket;
											$waktu 	        = $aktifitas_pegawai[$a]->waktu;
											$status 	    = $aktifitas_pegawai[$a]->status;
											
											$start = date('H:i', strtotime($jam_mulai));
											$end = date('H:i', strtotime($jam_selesai));
											
											$st = date(strtotime($start));
											$en = date(strtotime($end));
											
											
											
											echo '
											    <tr>
													<td style="text-align:center">'.($a+1).'</td>
													<td>'.$nama_kegiatan.' ('.$waktu .')</td>
													<td  style="text-align:center">'.$volume.'</td>';
													for($i=0; $i < 20; $i++){
														
														$wak = $time[$i];
														$kg = date(strtotime($wak));
														
								
														if($st <= $kg && $en >= $kg)
														{
															$ok3 = ' class="bg_blue"';
														}else{
															$ok3 = '';
														}
														
														
														echo '<td '.$ok3.'> </td>';
														
													}
												echo '
											
												</tr>
											';
											
										}
									?>
                                    
                                 	 
                                 
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                    
                        <div class="body">
                                 
                               <a href="<?php echo base_url();?>Kinerja/input_kinerja_utama"> 
                                    <div class="menu-button green">
                                          
                                         <img src="<?php echo base_url();?>assets/images/add_aktifitas.jpg" width="80">
                                         
                                         <div class="title-menu">Input Aktifitas Utama</div>
                                    </div>
                                </a>
                               
                        </div>
                    </div>
                </div>
                
                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                     
                        <div class="body">
                            
                                <a href="<?php echo base_url();?>Kinerja/input_kinerja_tambahan">  
                                 <div class="menu-button blue">
                                     <img src="<?php echo base_url();?>assets/images/add_new_act.png"  width="80">
                                      <div class="title-menu">Input Aktifitas Tambahan</div>
                                 </div>
                                </a>
                        </div>
                    </div>
                </div>
                
                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                     
                        <div class="body">
                                         
                             <a href="<?php echo base_url();?>capaian/cek_capaian_kinerja"> 
                                 <div class="menu-button red">
                                    <img src="<?php echo base_url();?>assets/images/document.png"  width="80">
                                     <div class="title-menu">Lihat Kinerja</div>
                                 </div>
                             </a>
                        </div>
                    </div>
                </div>
                
                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                      
                        <div class="body">
                            	      
                             <a href="<?php echo base_url();?>cuti/pengajuan_cuti"> 
                                 <div class="menu-button orange">
                                   <img src="<?php echo base_url();?>assets/images/cuti.png"  width="80">
                                    <div class="title-menu">Pengajuan Cuti</div>
                                 </div>
                            </a>
                        </div>
                    </div>
                </div>
                
                
                    
                    <div class="cleaner"></div>
                
              
              
               </div>
            
                <!-- #END# Task Info -->
            </div>
        
    </section>
<?php $this->load->view('ekin/master/footer');?>
	

</body>
</html>
