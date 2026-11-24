<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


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
				$tahun = $this->session->userdata('periode_tahun');
				$bulan = $this->session->userdata('periode_bulan');
				
				$link = $this->uri->segment(1);
				$funct = $this->uri->segment(2);
				
				$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
				$photo 			   = $profilePegawai[0]->photo;
				$nama_jabatan 	   = $profilePegawai[0]->nama_jabatan;
					
				if($bulan=='')
				{
					// print_array($data_pegawai);
					$tahun = date('Y');
					$bulan = date('m');
				}
				$arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
				
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>
                
        <div class="info">
         <img src="<?php echo base_url();?>uploads/photo/<?php echo $image;?>" width="50">
            <div class="nama"><strong><?php echo $nama;?></strong>
                <span>
                   <?php echo  $nip ;?>
                </span>
                <span>
                   <?php echo $nama_jabatan ;?>
                </span>
            </div>
         </div>

		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">

<div class="bg-modal">
    
</div><!--modal-->

    <div class="header-content">
  		Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
 
  <h3>Aktifitas Harian </h3>
  <hr style="background:#DDD; border:none; height:1px">
	
       
        <strong style="font-size:12px"> Filter : </strong>
         
      		<form method="post" name="search" action="<?php echo EKIN;?>kinerja/create_session_search">
    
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
                                for($c=2018; $c < 2025; $c++)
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
                         <button type="submit"  class="btn  btn-info">
                             Submit
                          </button>
                        </form>
                        
                       
                <div id="result_ajax">
                  <br>
                   <a href="<?php echo EKIN;?>kinerja/index" class="btn btn-danger btn-xs"> Kembali</a>
                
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
											 <br><br>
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
                                                           
                                                        </tr>
                                                    </thead>';
											 
											 
											 
											 
											 
											 echo ' <tbody>';
											 $tgl_inisial = $tgl;  
											 
											  	 $totalKinerjaHarian = 0;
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
												 
												 			$no = $a+1;
															
															$totalHarian = $waktu*$volume;
															
															$totalKinerjaHarian = $totalKinerjaHarian +$totalHarian;
															
															 echo ' <tr>
																		<td style="text-align:center; width:50px;">'.$no.'</td>
																		<td style="text-align:center; width:120px;">'.date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai)).'</td>
																		<td><strong>'.$jns.'</strong> - '.$nama_kegiatan.' ('.$waktu.')</td>
																		<td>'.$ket.' </td>
																		<td style="text-align:center; width:50px;">'.$volume .' </td>
																		<td>'.$flag.' </td>
																		<td style="text-align:right; width:50px;">'.$totalHarian.'</td>
																	
															 	 </tr>';
														 }
												}
												
												 echo '
												<tr> 
												  <td colspan="6"><strong>Total Kinerja Harian</strong></td>
												 <td style="text-align:right; width:50px;"><strong>'.$totalKinerjaHarian.'</strong></td>
												</tr>';
											 echo '</tbody>';
											 
											echo ' </table>';
										  }
									
										
										
									  } // close for
								  
								  } //close if
								  
								  
								 
					?>
                </div>  <!--ajax result-->
 	</div>
 
 	<p>&nbsp;</p>
  
 
</div>



</body>
</html>
