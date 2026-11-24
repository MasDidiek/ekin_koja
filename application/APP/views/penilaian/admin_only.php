<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>


</head>
<body>

<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			 = $profilePegawai[0]->photo;
					$nama_jabatan 	  = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>
      

		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">

    <div class="header-content">
  		Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
 
  <h3>Penilaian Kinerja </h3>
  <hr style="background:#DDD; border:none; height:1px">
  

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
         <div id="result_ajax">
				<div class="wrapper wrapper-content animated fadeInRight">
                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="ibox ">
                                   
                                    <div class="ibox-content">
            
                                       <a href="" class="btn btn-danger btn-sm pull-left" onClick="window.history.go(-1); return false;"><i class="glyphicon glyphicon-arrow-left"></i> Kembali </a>
                                         <br>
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
                                          
                             <form method="post" action="<?php echo EKIN;?>penilaian/save_validasi/<?php echo $id_pegawai.'/'.$bulan.'/'.$tahun;?>">
                              
                                  <?php
								    if(count($datalist) > 0)
								  {
									  $tgl_inisial = '';
									  
									  for($i=0; $i < count($datalist); $i++)
									  {
										  $tgl = $datalist[$i]->tgl;
										  
										  if($tgl <> $tgl_inisial)
										  {
											  
											$no = 0;
											
											
										 	 echo '
											
											 <div class="alert alert-info">'.format_hari($tgl).', '.format_semi($tgl).'</div>';
											 
											 echo '
											 <table class="table table-bordered">
											   		<thead>
                                             			 <tr>
                                                            <th style="text-align:center">No.</th>
                                                            <th width="100">Waktu</th>
                                                            <th width="400">Kegiatan</th>
															<th width="600">Deskripsi Pekerjaan</th>
															<th>Volume</th>
                                                            <th>Status</th>
															<th>Total</th>
                                                            <th style="text-align:center" width="200">
                                                              Action <br>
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
														  $flag = '<div class="label label-warning" style="width:50px; text-align:center;" id="status_valid_'.$id.'">Belum</div>';
														}elseif($status==1){
														  $flag = '<div class="label label-success"  style="width:50px; text-align:center;" id="status_valid_'.$id.'">Disetujui</div>';
														}else{
														  $flag = '<div class="label label-danger"  style="width:50px; text-align:center;" id="status_valid_'.$id.'">Ditolak</div>';
														}
													 	
													    
														 if($tgl_inisial == $tgl2)
														 {
															$totalHarian = $waktu*$volume;	
															$totalKinerjaHarian = $totalKinerjaHarian +$totalHarian;
												 
												 			$no = $a+1;
															 echo ' <tr>
																		<td style="text-align:center; width:50px;">'.$no.'</td>
																		<td style="text-align:center; width:120px;">'.date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai)).'</td>
																		<td><strong>'.$jns.'</strong> - '.$nama_kegiatan.' ('.$waktu.')</td>
																		<td>'.$ket.' </td>
																		<td style="text-align:center; width:50px;">'.$volume .' </td>
																		<td>'.$flag.' </td>
																		<td style="text-align:right; width:50px;">'.$totalHarian.'</td>
																		<td style="text-align:center; width:50px;">
																			<a href="'.base_url().'penilaian/change_status/'.$id.'/0/'.$id_pegawai.'/'.$bulan.'/'.$tahun.'" class="btn btn-warning btn-mini">P</a>
																			<a href="'.base_url().'penilaian/change_status/'.$id.'/1/'.$id_pegawai.'/'.$bulan.'/'.$tahun.'" class="btn btn-success btn-mini">OK</a>
																			<a href="'.base_url().'penilaian/change_status/'.$id.'/2/'.$id_pegawai.'/'.$bulan.'/'.$tahun.'" class="btn btn-danger btn-mini">T</a>
																		
																			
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
                              </form>
                                      
                                    </div>
                                </div>
                            </div>
                            
                                  
                                  
                        </div>
                    </div>
                </div>
         </div>  <!--ajax result-->
        </div>

    
  

</body>
</html>
