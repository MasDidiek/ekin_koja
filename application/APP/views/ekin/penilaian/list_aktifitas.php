<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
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
			  /*
			   $bln_now = date('M-Y');
			   if($bln=='')
			   {
				   $bln= $bln_now;
				   $bln_db = date('Y-m');
			   }
				$date = $bln_db;
				$tgl = $date.'-01';
				$tgl_to = date('Y-m-t', strtotime($tgl));
				print_array($this->session->userdata);*/
				
				
				
		  ?>
 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
 
 <style>
  .list-info
  {
	  width:100%;
	  background:#D6EBFF;
	  color:#155FB8;
	  padding:10px;
	  border:1px solid #88C9FD;
	  margin-bottom:10px;
  }
 
 </style>
<body class="theme-red">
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
  <!--  <div class="overlay"></div>-->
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
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">E-KINERJA CILINCING</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    <li><a href="javascript:void(0);" class="js-search" data-close="true"><i class="material-icons">search</i></a></li>
                    <!-- #END# Call Search -->
                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <?php $this->load->view('ekin/master/left_sidebar');?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>Penilaian Aktifitas  </h2>
                       </div>
                        <div class="body">
                        		 <h4> <?php echo $detPegawai[0]->nama;?> [<?php echo $detPegawai[0]->nip;?>]
                                 <br> <br>
                                  <h5> Penilaian Aktifitas &nbsp; - &nbsp; Periode  <?php echo getBulan($bulan);?> <?php echo $tahun;?></h5>
                                 </h4>
                        	  <div class="panel-options">
										<?php
                                            $pending = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 'nol');
                                            $setujui = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 1);
                                            $tolak  = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 2);
                                            $total = $setujui+$tolak;
                                        ?>
                                      <a href="<?php echo EKIN;?>setting/list_aktifitas/<?php echo $id_pegawai;?>/1" class="btn btn-success btn-xs"><?php echo $setujui;?> disetujui</a>
                                      <a href="<?php echo EKIN;?>setting/list_aktifitas/<?php echo $id_pegawai;?>/2" class="btn btn-danger btn-xs"> <?php echo $tolak;?> ditolak</a>
                                      <a  href="<?php echo EKIN;?>setting/list_aktifitas/<?php echo $id_pegawai;?>/0"class="btn btn-warning btn-xs"><?php echo $pending;?> belum </a>
                                        <br>     	<br><br>
                                      <a  href="<?php echo EKIN;?>penilaian/index"class="btn btn-danger btn-sm pull-left"><i class="glyphicon glyphicon-arrow-left"></i> Kembali </a>
                                     <br><br>
                              </div>
                        <div class="cleaner"></div>
                               <form method="post" action="<?php echo EKIN;?>penilaian/save_validasi/<?php echo $id_pegawai.'/'.$bulan.'/'.$tahun;?>">
                                   
                                <p>&nbsp;</p>
                                 <p>&nbsp;</p>
                                    
                                  <?php
								  
								 // print_array($datalist);
								  
								  
								   
								  if(count($datalist) > 0)
								  {
									  $tgl_inisial = '';
									  
									  for($i=0; $i < count($datalist); $i++)
									  {
										  $tgl = $datalist[$i]->tgl;
										  
										  if($tgl <> $tgl_inisial)
										  {
											  
											$no = 0;
											
											
										 	 echo '<div class="list-info">'.format_hari($tgl).', '.format_semi($tgl).'</div>';
											 
											 echo '
											 <table class="table table-bordered table-striped">
											   		<thead>
                                             			 <tr>
                                                            <th style="text-align:center">No.</th>
                                                            <th  width="100">Waktu</th>
                                                            <th>Kegiatan</th>
															<th>Deskripsi Pekerjaan</th>
															<th>Volume</th>
                                                            <th>Status Validasi</th>
                                                            <th style="text-align:center" width="180">
                                                              Action <br>
                                                            </th>
                                                        </tr>
                                                    </thead>';
											 
											 
											 
											 
											 
											 echo ' <tbody class="get_customer">';
											 $tgl_inisial = $tgl;  
											 
											  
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
														  $flag = '<div class="label label-warning" id="status_valid_'.$id.'">Belum Divalidasi</div>';
														}elseif($status==1){
														  $flag = '<div class="label label-success" id="status_valid_'.$id.'">Disetujui</div>';
														}else{
														  $flag = '<div class="label label-danger" id="status_valid_'.$id.'">Ditolak</div>';
														}
													 
													    
														 if($tgl_inisial == $tgl2)
														 {
												 
												 			$no = $a+1;
															 echo ' <tr>
																		<td style="text-align:center; width:50px;">'.$no.'</td>
																		<td style="text-align:center; width:120px;">'.date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai)).'</td>
																		<td><strong>'.$jns.'</strong> - '.$nama_kegiatan.' ('.$waktu.')</td>
																		<td>'.$ket.' </td>
																		<td style="text-align:center; width:50px;">'.$volume .' </td>
																		<td>'.$flag.' </td>
																		<td style="text-align:center; width:50px;">
																			<button type="button" class="btn btn-xs" value="1/'.$id.'" id="1_'.$id.'">Setujui</button> &nbsp;
																			<button type="button" class="btn btn-xs" value="2/'.$id.'" id="2_'.$id.'"> Tolak</button>
																		</td>
															 	 </tr>';
														 }
												}
											 echo '</tbody>';
											 
											echo ' </table>';
										  }
									
										
										
									  } // close for
								  
								  } //close if
								  ?>          
                              </form>
                                   
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
            </div>
        </div>
    </section>
<?php $this->load->view('ekin/master/footer');?>
</body>
</html>
	<script src="<?php echo ASSET;?>plugins/momentjs/moment.js"></script>
    <!-- Autosize Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/autosize/autosize.js"></script>
    <script src="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    
    
<script>

$(document).ready(function(e) {
	
    $(".btn-xs").click(function(e) {
		var data = $(this).val();
		
		var explod = data.split("/");
		
		var status_validasi  = explod[0];
		var id_kinerja		 = explod[1];
		
		$("#status_valid_"+id_kinerja).removeClass("label-warning");
		
		if(status_validasi==1)
		{
			$("#2_"+id_kinerja).removeClass("btn-danger");
			$("#1_"+id_kinerja).addClass("btn-success");
			
			$("#status_valid_"+id_kinerja).removeClass("label-danger");
			$("#status_valid_"+id_kinerja).addClass("label-success");
			
			$("#status_valid_"+id_kinerja).html("Disetujui");
			
		}else{
			$("#2_"+id_kinerja).addClass("btn-danger");
			$("#1_"+id_kinerja).removeClass("btn-success");
			$("#status_valid_"+id_kinerja).addClass("label-danger");
			$("#status_valid_"+id_kinerja).html("Ditolak");
		}
		
		
			 $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>kinerja/ajax_update_validasi",
					 data:"id_kegiatan="+id_kinerja+"&status_validasi="+status_validasi,
					 success: function(msg){
					 }
				  });
		
		
       // alert(data);
    });
	
});




</script>
