<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<style>
.fixed_header{
    width: 100%;
    border-collapse: collapse;
}

.fixed_header tbody{
  display:block;
  width: 100%;
  overflow: auto;
  height:400px;
}

.fixed_header thead tr {
   display: block;
}

.fixed_header thead {
  background: #EEE;
  color:#fff;
}

.fixed_header th, .fixed_header td {
  padding: 10px;
  text-align: left;
  width: 200px;
  border:1px solid #CCC;
}

.top-box
{

	height:230px;
	width:100%;
	font-size:14px;
	color:#393535;
	font-family:Arial;
	
}
.title
{
	margin-bottom:10px;
}
.left-box
{
	width:170px;
	height:230px;
	float:left;
	font-family:Arial;
}

.left-box img
{
	width:170px;
	height:200px;
	border-radius:1px;
}

.right-box
{
	width:800px;
	height:230px;
	float:left;
	margin-left:30px;
	font-size:23px;
	line-height:20px;
}

.right-box span
{
	font-size:14px;
	line-height:10px;
	color:#454545;

}
table tr td
{
	border:none;
	background:#FFF;
	font-size:14px;
	font-family:"Gill Sans", "Gill Sans MT", "Myriad Pro", "DejaVu Sans Condensed", Helvetica, Arial, sans-serif;
	color:#272727;
}


</style>

</head>
<body>

<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php

					$nip 			= $this->session->userdata('nip');
					$nama 			= $this->session->userdata('nama');
					$usergroup 		= $this->session->userdata('usergroup');
					$id_user 		= $this->session->userdata('id_user');
					$link 			= $this->uri->segment(1);
					$funct 			= $this->uri->segment(2);
					$id_pegawai 	= $this->uri->segment(3);
					
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			   = $profilePegawai[0]->photo;
					$nama_jabatan 	   = $profilePegawai[0]->nama_jabatan;
					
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
 
  <h3>Capaian Kinerja </h3>
   <hr style="background:#DDD; border:none; height:1px">
  <a href="" class="btn btn-danger btn-sm" onClick="window.history.go(-1); return false;"><i class="glyphicon glyphicon-arrow-left"></i> Kembali </a>
  <br>  <br>
  
			<div id="result_ajax">

				   <div class="wrapper wrapper-content animated fadeInRight">
                   <?php
				    $tahun 			= $this->session->userdata('periode_tahun');
					$bulan 			= $this->session->userdata('periode_bulan');
					$id_validator_session	= $this->session->userdata('id_validator_session');
					
					
					if($bulan=='')
					{
						$bulan= date('m')-1;
						$tahun = date('Y');
					}
				   
					//$capaian 		 = $this->master_model->getTotalCapaian($id_pegawai, $bulan, $tahun);
					$data_pegawai    = $this->Ekin_model->getEditPegawai($id_pegawai);
					
					$namaPeg			 = $data_pegawai[0]->nama;
					$nipPeg			     = $data_pegawai[0]->nip;
					$photoPeg 			 = $data_pegawai[0]->photo;
					$rumpun              = $data_pegawai[0]->rumpun;
					$nama_jabatan_peg    = $data_pegawai[0]->nama_jabatan;
					$puskesmas           = $data_pegawai[0]->puskesmas;
					
					

					if($rumpun==0)
					{
						$rumpun_kerja = 'Semua';
					}else if($rumpun==1){
						$rumpun_kerja = 'Admen';
					}else if($rumpun==2){
						$rumpun_kerja = 'UKP';
					}else{
						$rumpun_kerja = 'UKM';
					}
					
					if ($photoPeg <> '')
					{
						$imagePeg = base_url().'uploads/photo/'.$photoPeg.'" ';
					}else{
						$imagePeg = base_url().'uploads/photo/dummy.jpg"  ';
					}
					
					
						$WHERE 			  = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bulan AND periode_tahun = $tahun";
						$getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
						
						$total_penilaian 			  = $getDataPenilaian[0]->total;
						if($total_penilaian=='')
						{
							$perilaku = '-';
							$hasil = 0;
						   
						}else{
							$hasil = ($total_penilaian/250)*10;
							$perilaku = ' Poin : <strong>'.$total_penilaian.'</strong> &nbsp;  Score :<strong> '.$hasil.'</strong>';
							
						}
						
						$nama_bulan = getBulan($bulan);
						
						  if($bulan=='')
						  {
							  // print_array($data_pegawai);
							  $tahun = date('Y');
							  $bulan = date('m');
						  }
						  
						  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
						  
						  
						  	
						$datajamKerja  = $this->Ekin_model->select_in('mst_hari_kerja', 'jumlah_hari, jam_kerja_perhari', "WHERE bulan = $bulan AND tahun = '$tahun' ");
						$jamKerja 	   = $datajamKerja[0]->jam_kerja_perhari;
						$jumlah_hari   = $datajamKerja[0]->jumlah_hari;
						$totalJam      = $jamKerja*$jumlah_hari;
						
						$bulanName     = getBulan($bulan);
						  
						$total = $this->Ekin_model->getTotalInputKinerja($bulan,$tahun, $id_pegawai);  
						$dataKinerja = $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun);
						
						$hasilTotal       = 0;
						$hasilTotalValid  = 0;
						$hasilTotalReject = 0;
						
						for($a=0; $a < count($dataKinerja); $a++)
						{
							$volume  = $dataKinerja[$a]->volume;
							$waktu   = $dataKinerja[$a]->waktu;
							$status  = $dataKinerja[$a]->status;
							
							$total_volume = $volume*$waktu ;
							
							//yg disetujui
							if($status==1)
							{
								$totalValid = $volume*$waktu;
								$hasilTotalValid = $hasilTotalValid+$totalValid;
							}
							
							if($status==2)
							{
								$totalReject = $volume*$waktu;
								$hasilTotalReject = $hasilTotalReject+$totalReject;
							}
							
							
							$hasilTotal = $hasilTotal+$total_volume;
						}
						
						
						$getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
						if(!empty($getRakapAbsensi))
						{
							$cuti 		= $getRakapAbsensi[0]->cuti;
							$sakit 	    = $getRakapAbsensi[0]->sakit;
							$izin 		= $getRakapAbsensi[0]->izin;
							
							$total_dl 		= $getRakapAbsensi[0]->dl;
							$totalTelat 	= $getRakapAbsensi[0]->terlambat;
						}else{
							$cuti 		= 0;
							$sakit 	    = 0;
							$izin 		= 0;
							$total_dl 		= 0;
							$totalTelat 	= 0;
						}
						
						
						
						$totalJamPengurang = ($sakit*300)+($izin*300)+$totalTelat;
						  
						$totalAktifitas =  ceil(($totalJam-$totalJamPengurang)/$totalJam*70);
						
						$getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
						$total_penilaian  = $getDataPenilaian[0]->total;
						 if($total_penilaian=='')
						  {
							  $perilaku = 'Belum dilakukan penilaian';
							 
						  }else{
							  $hasil = ($total_penilaian/250)*10;
							  $perilaku = ' Poin : <strong>'.$total_penilaian.'</strong> &nbsp;  Score :<strong> '.$hasil.'</strong>';
							
						  }
						  
						  
						  $totalTKD = $hasil+20+$totalAktifitas;
						  
				   ?>
                     
                     
                     <div class="top-box">
                       <div class="left-box"> <img src="<?php echo $imagePeg;?>"></div>
                       <div class="right-box">
                          <?php 
						  	echo '<strong>'.$namaPeg.'</strong><br><br>
							<span><strong>'.$nipPeg.'</strong><br>'.$nama_jabatan_peg.' <br> <strong>'.$puskesmas.'</strong></span>';
							?>
                            
                            <p>
                             <div style="font-size:12px"> Score/penilaian : </div>
                             <?php echo  $hasil;?>
                            </p>
                       </div>
                       <div class="cleaner"></div>
                     
                     </div>
                     <hr style="background:#DDD; border:none; height:1px">
                     <div class="top-box" style="height:400px;"> 
                     	 <br>
                       
                        <p>
                        Capaian Kinerja Periode : <strong> <?php echo $bulanName;?> 2019</strong>
                        </p>
                        
                        
                      
                        
                       <div class="left-box" style=" height:400px; width:50%;">  
                         
                            <table>
                              <tr>
                                <td colspan="2" style="background:#E9F8FF; color:#27618B"> <strong>Absensi</strong></td>
                              </tr>
                               <tr>
                                 <td width="200" >Sakit/Hari </td>
                                 <td align="right"><?php echo $sakit;?> hari/300</td>
                               </tr>
                                <tr>
                                 <td>Izin/Hari</td>
                                 <td align="right"><?php echo $izin;?> hari/300</td>
                               </tr>
                                <tr>
                                 <td>Alpha/Hari</td>
                                 <td align="right">0 hari/300</td>
                               </tr>
                                <tr>
                                 <td>Terlambat/menit</td>
                                 <td align="right"><?php echo $totalTelat;?> menit</td>
                               </tr>
                                 <tr>
                                 <td><strong>Total</strong></td>
                                 <td align="right"><strong style="font-size:16px"><?php echo $totalJamPengurang;?> menit</strong></td>
                               </tr>
                               
                            </table>
                            
                             <p>&nbsp;</p>
                       		<table>
                             <tr>
                                <td colspan="2" style="background:#E9F8FF; color:#27618B"> <strong>Kinerja</strong></td>
                              </tr>
                               <tr>
                                 <td width="200">Total Jam Kerja</td>
                                 <td align="right"><?php echo $totalJam ;?> jam</td>
                               </tr>
                                <tr>
                                 <td> Total Input Aktifititas</td>
                                 <td align="right"><?php echo $hasilTotal;?></td>
                               </tr>
                                <tr>
                                 <td>Aktifititas Disetujui</td>
                                 <td align="right"><?php echo $hasilTotalValid;?></td>
                               </tr>
                                <tr>
                                 <td>Aktifititas Ditolak</td>
                                 <td align="right"><?php echo $hasilTotalReject;?></td>
                               </tr>
                             
                               
                            </table>
                            
                       
                       
                      
                         
                         </div>
                         
                          <div class="left-box" style="background:#FFF; height:400px; width:40%; margin-left:50px; padding:20px;">  
                          
                          
                         	 <div class="title"> 
                             		TOTAL CAPAIAN WAKTU EFEKTIF :  <br>
                                    <?php
									 $totalJamCuti = $cuti*300;
									 $totalPenambah = $hasilTotalValid+ $totalJamCuti ;
									?>
                                    <strong><?php echo number_format($hasilTotalValid);?> + <?php echo number_format($totalJamCuti);?> = <?php echo number_format($totalPenambah);?></strong>
                             </div>
                          
                          
                            <div class="title">Total Jam Efektif : 
                            <br><strong><?php echo number_format($totalJam);?></strong></div>
                            
                            
                            <div class="title">TOTAL BATAS MAKSIMAL WAKTU EFEKTIF : <br>
                            <strong><?php echo number_format($totalJam) .' - '.number_format($totalJamPengurang).' = '.number_format($totalJam-$totalJamPengurang);?></strong></div>
                            <p>&nbsp;</p>
                            
                                
                              <div class="title"> 
                              <strong>Nilai Aktifitas =</strong>
                                  <div style="border-bottom:1px solid #999; width:200px; text-align:center"> min[capaian, batas max]</div>
                                   Waktu Efektif bulan september
                                 <p>&nbsp;</p>
                                 
                                   <strong>Nilai Aktifitas =</strong>
                                  <div style="border-bottom:1px solid #999; width:150px; text-align:center"> min [ <strong><?php echo number_format($totalPenambah);?></strong>, 
                                  <strong><?php echo number_format($totalJam-$totalJamPengurang);?></strong>]</div>
                                   <strong><?php echo number_format($totalJam);?></strong>
                                   
                                   
                                   <?php
                                   
                                    
                                     $batasMax  = $totalJam-$totalJamPengurang;//batas maksimum penginputan kinerja
                                     $min 		= $totalPenambah;//
                                    
                                     if($totalPenambah > $batasMax)
                                     {
                                         $min =$batasMax;
                                     }
                                     
                                     $capaian = round(($min/$totalJam)*100,2); 
                                     
                                    echo '<br><br><strong> = '.number_format($min).'/'.number_format($totalJam).'<h2> = '.$capaian.' %</h2></strong>' ;
                                    
                                   ?>
                                 
                                 
                              </div>   
                       
                          </div>
                          
                     </div>
                     
                      <div style="clear:both"></div>
                      <hr>
						<?php
                            $AktifitasBobot  = round(($capaian*70)/100,2);                         
                            $totalPersen = $AktifitasBobot +$hasil+20;
							$serapan = 20;
							
							//print_array($rekap_tkd);
							
							if(empty($rekap_tkd))
							{
								$tgl_rekap = 'un-updated';
							}else{
								$tgl_rekap =$rekap_tkd[0]->date_in;
								
							}
                        ?>
                            
         <form method="post" name="update_penilaian" action="<?php echo base_url();?>penilaian/update_rekap_tkd/<?php echo $id_pegawai;?>" id="update_rekap_tkd">
         		<input type="hidden" name="nilai_aktifitas" value="<?php echo $capaian;?>">
                <input type="hidden" name="bobot_aktifitas" value="<?php echo $AktifitasBobot;?>">
                <input type="hidden" name="nilai_perilaku" value="<?php echo $hasil;?>">
                <input type="hidden" name="serapan" value="<?php echo $serapan;?>">
                <input type="hidden" name="total" value="<?php echo $totalPersen;?>">
                
                <button type="submit" name="simpan">update penilaian</button>
               <span style=" font-size:12px">  Last Update :  <strong><?php echo $tgl_rekap ;?></strong></span>
         
         </form>
                      
                       	 <div style="padding:10px; color:#0B5106; font-size:20px">
                             <strong>Total Penilaian </strong> <br>
                            <table>
                               <tr>
                               		<th>Nilai Aktifitas</th>
                                    <th>Aktifitas (bobot 70%)<br>
                                    ( <?php echo $capaian;?> % x 70%)</th>
                                    <th>Perilaku (bobot 10%)</th>
                                    <th>Serapan (bobot 20%)</th>
                                     <th>Total Persen</th>
                                    
                               </tr>
                               
                                <tr>
                               		<th><?php echo $capaian;?> % </th>
                                    <th><?php echo $AktifitasBobot;?> %</th>
                                    <th><?php echo $hasil;?></th>
                                    <th><?php echo $serapan;?></th>
                                    <th><?php echo $totalPersen;?></th>
                                    
                               </tr>
                                 
                            </table>
                       
                        </div>  
                     <br>
                      </div>
                           
                </div>
            </div>
             
         </div>  <!--ajax result-->
        </div>
	</div>
    
    

<p>&nbsp;</p>
</div>
    
    
    
    
 <p>&nbsp;</p>

</body>
</html>
