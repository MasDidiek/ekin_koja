<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<style>
  .div-card-view
  {
	  height:auto;
	  width:100%;
	 
  }
  
  .card-view
  {
	 
	  float:left;
	  min-height:130px;
	  margin-right:20px;
	  margin-bottom:10px;
	  padding-bottom:2px;
	  color:#2F2F2F;
	  border-radius:3px;
	  text-align:center;
  }
  
  .end{
	  margin-right:0;
  }
   .card-view  table tr td
  {
	  background:#FFF !important;
	  border:1px solid #CCC;
	  font-size:11px;
  }
  
  .x25{
	   width:23%;
	   text-align:center;
	   
	   
  }
  
  .top-div
  {
	  height:85px;
	  width:95%;
	  padding:5px;
	  background:none;
  }
  
    .bottom-div
  {
	  padding:5px;
	  height:25px;
	  width:95%;
	  background:#FFF;
	  margin:0 auto;
  }
  
  
  .icon
  {
		height:auto;
		width:25%;
		font-size:40px;
		float:left;
		color:#FFF;

  }
  
   .right-div
  {
		height:auto;
		width:60%;
		float:right;
	    color:#FFF;
		font-size:30px;
		text-align:right;
		margin-top:20px;
		padding-right:5px;
  }
  
  .green
  {
	  background:#59b957;
	  border:1px solid #59b957;
  }
  
   .red
  {
	  background:#db524a;
	  border:1px solid #db524a;
  }
  
  
  .yellow
  {
	  background:#f2ae43;
	  border:1px solid #f2ae43;
  }
  
   .blue
  {
	  background:#2f79ba;
	  border:1px solid #2f79ba;
  }
  
@media screen and (max-width: 500px) {
	.x25{
	   width:95%;
	   text-align:center;
	   
  }
}
  

   .x50{
	   width:47%;
  }
  .infoabsen, .infoaktifitas, .infocapaian
  {
	  display:none;
  }
  
  .title-info
  {
	  border-bottom:1px solid #CCC;
	  padding-bottom:10px;
  }
  .title-info span
  {
	  font-size:15px;
	  margin-left:10px;
	  
  }
  .infoaktifitas
  {
	  font-size:12px;
  }
  
  .button-detail
  {
	 
	  text-align:center;
	  color:#1074B4;
	  font-size:16px;
	  cursor:pointer;
	   transition: 0.3s;
	   padding:5px 0;
  }
  
  .infocapaian
  {
	  margin-top:10px;
	  padding:10px;
	  font-size:12px;
  }
  
  .btn-infoabsen:hover
  {
	  background:#1074B4;
	  color:#FFF;
  }
  
  .btn-infoaktifitas:hover
  {
	  background:#59b957;
	  color:#FFF;
  }
  
  .btn-total:hover
  {
	  background:#f2ae43;
	  color:#FFF;
  }
  
  .value
  {
	  font-size:26px;
	  font-weight:bold;
	  text-center:right;
	  padding-top:20px;
  }
  
 
  
</style>

</head>
<body>


<script>
  $(document).ready(function(e) {
    $(".menu-mobile").click(function() {
          $(".sidebar").toggle();
    });
	
	 $(".btn-infoabsen").click(function() {
          $(".infoabsen").slideToggle(500);
    });
	
	
	$(".btn-infoaktifitas").click(function() {
          $(".infoaktifitas").slideToggle(500);
    });
	
	$(".btn-total").click(function() {
          $(".infocapaian").slideToggle(500);
    });
	
	$(".submit-search").click(function() {
          $(this).html('<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i>  Loading.....');
    });
	
	
	
	
});
</script>


<div class="menu-mobile">
  	   <i class="fa fa-bars"  style="color:#FFF; "></i> &nbsp; <small>Menu</small>
</div>

<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_pegawai = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_pegawai);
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
  	 <span>Ekinerja Puskesmas Kecamatan Cilincing</span>
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  
     <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
 
  <h3>Capaian Kinerja </h3>
  <hr style="background:#DDD; border:none; height:1px">
 <?php
 
 		  $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');
		  $id_validator_session	= $this->session->userdata('id_validator_session');
		  $usergroup = $this->session->userdata('usergroup');
		  
		  
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m');
		  }
		  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
		  $from = $this->uri->segment(3);
		  if($from=='')
		  {
			  $offset = 0;
		  }else{
			  $offset = $from;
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
			
			$totalJamPengurang  = ($sakit*300)+($izin*300)+$totalTelat;		
			
			$getTotalJamKerja =  $this->master_model->getTotalJamKerja($bulan, $tahun);
			$getNilaiAktifitas =  $this->master_model->getNilaiAktifitas($id_pegawai, $bulan, $tahun);
			
			
			$totalAktifitas     = ceil(($getTotalJamKerja-$totalJamPengurang)/$getTotalJamKerja*70);		
			$totalJamCuti 		= $cuti*300;
			$totalPenambah 	    = $getNilaiAktifitas+ $totalJamCuti ;	
			$batasMax  			= $getTotalJamKerja-$totalJamPengurang;//batas maksimum penginputan kinerja
			$min 				= $totalPenambah;//
			
			if($totalPenambah > $batasMax)
			{
				$min =$batasMax;
			}
			
			$capaian = round(($min/$getTotalJamKerja)*100,2); 
			$AktifitasBobot  = round(($capaian*70)/100,2);   
				

			$getDataPenilaian = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);
			$total_perilaku  = $getDataPenilaian[0]->total; 
			if($total_perilaku==''){$perilaku = 0;  }else{  $perilaku = ($total_perilaku/250)*10;}
			$serapan = 20;
			$totalPersen = $AktifitasBobot +$perilaku+$serapan;	
			 
		
 ?>
  		
       
        <strong style="font-size:12px"> Filter : </strong>
         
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
                 <button type="submit"  class="btn  btn-info submit-search">
                     Submit
                  </button>
             </form>
                  <br>
           
     
    
    
    <div class="div-card-view">
    		<div class="card-view x25 blue">
            		<div class="top-div">
                    	 <div class="icon"><i class="fa fa-calendar"></i></div>
                         <div class="right-div">
                         	 <?php echo $totalJamPengurang;?><small> Menit</small><br>
                              <span style="font-size:14px; color:#FFF">Keterlambatan</span> 
                         </div>
                     </div>
                    <div class="bottom-div">
                    	<div class="button-detail btn-infoabsen">Lihat Detail  &nbsp;<i class="fa fa-arrow-circle-down"></i></div> 
                    </div>
                          
                   <div class="infoabsen">
                    <p>&nbsp;</p>
                      <table>
                              <tr>
                                <td colspan="2" style="background:#E9F8FF; color:#27618B"> <strong>Absensi</strong></td>
                              </tr>
                               <tr>
                                 <td width="120" >Sakit/Hari </td>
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
                   </div>
            </div><!--card-view x25 blue-->
            <div class="card-view x25 green">
           			<div class="top-div">
                    	 <div class="icon"><i class="fa fa-area-chart"></i></div>
                         <div class="right-div">
                           <?php echo $AktifitasBobot;?><small>%</small> <br>
                          <span style="font-size:14px; color:#FFF"> Bobot Aktifitas </span>
                         </div>
                     </div>
                    <div class="bottom-div">
                    	<div class="button-detail btn-infoaktifitas">Lihat Detail  &nbsp; <i class="fa fa-arrow-circle-down"></i></div> 
                    </div>
                     <div class="infoaktifitas" style="background:#FFF">
                    	<p>&nbsp;</p>
                        TOTAL CAPAIAN WAKTU EFEKTIF :  <br>
                        <?php
							
							$totalPenambah = $getNilaiAktifitas+ $totalJamCuti ;
                        ?>
                        <strong><?php echo number_format($getNilaiAktifitas);?> + <?php echo number_format($totalJamCuti);?> = <?php echo number_format($totalPenambah);?></strong>
                        
                        <p>Total Jam Efektif ( <?php echo getBulan($bulan);?>  ) : <br><strong><?php echo number_format($getTotalJamKerja);?> </strong> jam </p>
                        
                        <p>
                        	 TOTAL BATAS MAKSIMAL WAKTU EFEKTIF :<br><br>
                             Total Jam Efektif - menit pengurang<br>
						     <strong><?php echo number_format($getTotalJamKerja) .' - '.number_format($totalJamPengurang).' = '.number_format($getTotalJamKerja-$totalJamPengurang);?></strong>
                          </p>
                          
                          <p>
                            Nilai Aktifitas =
                          	<strong>  min[capaian, batas max] / Waktu Efektif</strong><br>
                           min [ <strong><?php echo number_format($totalPenambah);?></strong>, 
                                  <strong><?php echo number_format($getTotalJamKerja-$totalJamPengurang);?></strong>] /<strong><?php echo number_format($getTotalJamKerja);?> </strong>
                                   <br>
                                       
                                   <?php
                                   
                                    
                                     $batasMax  = $getTotalJamKerja-$totalJamPengurang;//batas maksimum penginputan kinerja
                                     $min 		= $totalPenambah;//
                                    
                                     if($totalPenambah > $batasMax)
                                     {
                                         $min =$batasMax;
                                     }
                                     
                                     $capaian = round(($min/$getTotalJamKerja)*100,2); 
                                     
                                    echo '<br><br><strong>Nilai Aktifitas  = <span style="font-size:20px"> '.$capaian.' %</span></strong>' ;
                                    
                                   ?>
                                  
                                  <br> 
                                  <p>
                                      <strong>Aktifitas (bobot 70%)</strong> <br>
                                     ( <?php echo $capaian;?> % x 70%)
                                  </p> 
                                   <?php
										$AktifitasBobot  = round(($capaian*70)/100,2);                         
										$totalPersen = $AktifitasBobot +$perilaku+20;
										$serapan = 20;
										
										
										echo '<h2>'.$AktifitasBobot.'%</h2>';
										
									?>
                          
                          </p>

                        
                        
                    </div>
            </div><!--card-view x25 green-->
            <div class="card-view x25 red">
            		<div class="top-div">
                    	 <div class="icon"><i class="fa fa-thumbs-up"></i></div>
                         <div class="right-div">
                         	<?php echo $perilaku;?><br>
                            <span style="font-size:14px; color:#FFF"> Perilaku </span> 
                         </div>
                     </div>
                    <div class="bottom-div">
                    	 
                    </div>
            </div>
            <div class="card-view x25 end yellow">
            		<div class="top-div">
                    	 <div class="icon"><i class="fa fa-percent"></i></div>
                         <div class="right-div">
                         	<?php echo $totalPersen;?>%
                            <span style="font-size:14px; color:#FFF"> Total Capaian Kinerja </span> 
                         </div>
                     </div>
                    <div class="bottom-div">
                    	<div class="button-detail btn-total">Lihat Detail &nbsp; <i class="fa fa-arrow-circle-down"></i></div> 
                    </div>
                    
                    
                     <div class="infocapaian" style="background:#FFF; text-align:left;">
                     	  <h4>Capaian Kinerja :</h4>
                          
                          Bobot Aktifitas + Perilaku + Serapan
                          <h3><?php echo $AktifitasBobot;?> + <?php echo $perilaku;?> +<?php echo $serapan;?> </h3>
                          <h1>= <?php echo $totalPersen;?>%</h1>
                          
                          <br>
                     </div>
                    
            </div>
    </div>
    
    
    
    
    
            <div class="cleaner"></div>
     <br><br> 
    
    
    
    
    
    
    
    
                <div id="result_ajax">
                         <table class="aktivitas">
                               <thead>
                                    <tr>
                                        
                                        <th style="text-align:center; width:50px;">No.</th>
                                        <th style="text-align:center; width:100px;">Tanggal</th>           
                                        <th>Nama Kegiatan </th>
                                        <th>Laporan</th>                                     
                                        <th style="text-align:center; width:80px;">Status</th>
                                        <th>Waktu</th>
                                        <th>Volume</th>
                                        <th>Capaian</th>
                                        
                                    </tr>
                                </thead>
                                    <tbody>
                
                                        <?php
       
                                          $total_capaian = 0;
                                          for ($a=0; $a < count($datalist) ; $a++) {
                                              # code...
                                                
                                                $id             = $datalist[$a]->id;
                                              
                                                $tgl    = $datalist[$a]->tgl;
                                                $jns_kegiatan      = $datalist[$a]->jns_kegiatan;
                                                $id_kegiatan    = $datalist[$a]->id_kegiatan;
                                                $jam_mulai     = $datalist[$a]->jam_mulai;
                                                $jam_selesai    = $datalist[$a]->jam_selesai;
                                                $volume    = $datalist[$a]->volume;
                                                $ket    = $datalist[$a]->ket;
                                                $status    = $datalist[$a]->status;
                                                $date_in    = $datalist[$a]->date_in;
                
                                               
                                                $namaKegiatan = $datalist[$a]->nama_kegiatan;
                                                $waktuKegiatan = $datalist[$a]->waktu;
                
                                                if($jns_kegiatan==1)
                                                {
                                                  $jns = "Utama";
                                                }else{
                                                  $jns = "Tambahan";
                                                }
                
                                                if($status==0)
                                                {
                                                  $flag = '<div class="label label-warning" style="text-align:center">Belum</div>';
                                                }elseif($status==1){
                                                  $flag = '<div class="label label-success" style="text-align:center">Disetujui</div>';
                                                }else{
                                                  $flag = '<div class="label label-danger" style="text-align:center">Ditolak</div>';
                                                }
                                                
                                                $jam = '<strong>'. date('H:i', strtotime($jam_mulai)).'</strong> 
                                                     - <strong>'.date('H:i', strtotime($jam_selesai)).'</strong>';
                                                     
                                                 if($status==1)
                                                 {
                                                     $capaian = $volume*$waktuKegiatan;
                                                 }else{
                                                     $capaian = 0;
                                                 }
                                                 
                                                 $total_capaian = $total_capaian +$capaian;
                                        ?>
                
                                        <tr>
                                         
                                           
                                            <td  style="text-align:center; width:58px;"><?php echo ($a+1);?></td>
                                            <td  style="text-align:center; width:100px"><?php echo format_semi($tgl);?>
                                                <br> <?php echo $jam;?>
                                            </td>
                                             <td><strong>Kegiatan <?php echo $jns;?></strong> 
                                              <br> <?php echo $namaKegiatan.' ('.$waktuKegiatan.')';?>
                                             </td>
                                             <td><?php echo $ket;?></td>
                                              <td><?php echo $flag;?></td>
                                            <td style="text-align:center; width:50px;"><?php echo $waktuKegiatan;?></td>
                                            <td style="text-align:center; width:50px;"><?php echo $volume ;?></td>
                                           
                                             <td style="text-align:center; width:50px;">
                                                 <?php echo $capaian;?>
                                            </td>
                                            
                                        </tr>
                
                                       <?php } ?>
                                       
                                      
                
                                    </tbody>
                              </table>
                            
                        </div><!--ibox-content-->
                                        
                                        <table width="100%">
                                         			<tr>
                                                        
                                                         <td colspan="8" style="text-align:center"><strong>TOTAL CAPAIAN WAKTU EFEKTIF</strong></td>
                                                         <td style="text-align:right"><strong><?php echo $total_capaian;?></strong></td>
                                                       </tr>
                                                       <tr>
                                                        
                                                         <td colspan="8"  style="background:#FFF; text-align:center">
                                                         <strong>TOTAL INPUT WAKTU EFEKTIF</strong></td>
                                                         <td style="text-align:right; background:#FFF"><strong>0</strong></td>
                                                       </tr>
                                        </table>
                                        
                                         <h3>Penambahan Capaian Waktu Efektif</h3> <br>
                                        	<div class="col-lg-4 col-md-4 col-sm-4">                
                                                <div class="alert alert-success">
                                                       <strong>TOTAL CAPAIAN WAKTU EFEKTIF :
                                                       <br><br>
                                                         <h4><strong><?php echo $total_capaian;?> +0 = <?php echo $total_capaian;?></strong>  </h4>
                                                        </strong>
                                                     </div>
                                                </div>
                                                     
                                                     
                                               <div class="col-lg-12 col-md-12 col-sm-12">                
                                                <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                            
                                                                <th style="text-align:center">No.</th>
                                                                <th>Jenis Absensi</th>           
                                                                <th>Jumlah Hari</th>
                                                                <th>Menit Penambah</th>
                                                                <th>Total Waktu Efektif</th>
                                                                <th>Input Aktifitas</th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
														  for($c=0; $c < count($data_penambahan); $c++)
														  {
															  $menit = $data_penambahan[$c]->menit_penambahan;
															  echo '<tr>
																	<td>'.($c+1).'. </td>
																	<td>'.$data_penambahan[$c]->jenis_absensi.'</td>
																	<td> <a> 0 hari</a> </td>
																	<td>'.$menit.' menit</td>
																	<td>0 menit</td><td><span class="text-danger">Dilarang input</span></td>
																</tr>';
															  }
														?>
                                                        	
                                                          
                                                         </tbody>
                                                      </table>
                                            </div>
                                            
                                            
                                            <hr>
                                             <h3>Pengurangan Capaian Waktu Efektif</h3>
                                           	
                                            <?php
												$waktuEfektif = 0;
												$jumlah_hari  = 0;
												$jam_kerja_perhari = 0;
												
												
												
												$getDataHariKerja = $this->Ekin_model->select_in("mst_hari_kerja", "*", "WHERE bulan = $bulan AND tahun  = $tahun");
												
												if(!empty($getDataHariKerja))
												{
													$jumlah_hari = $getDataHariKerja[0]->jumlah_hari;
													$jam_kerja_perhari = $getDataHariKerja[0]->jam_kerja_perhari;
													$waktuEfektif = $jumlah_hari*$jam_kerja_perhari;
												}
											?>
                                               <br>
                                               
                                               <div class="col-xs-3" style="margin-left:20px;">
                                               	  <div class="row">
                                                    <div class="alert alert-danger"  role="alert">
                                                       <strong>TOTAL BATAS MAKSIMAL WAKTU EFEKTIF :  </strong>
                                                       <br>
                                                       <h4>
                                                         <strong> = <?php echo $waktuEfektif;?> - 0 = 6.300</strong>
                                                       </h4>
                                                     </div>
                                                  </div>
                                                </div>
                                                     
                                               <div class="col-lg-12 col-md-12 col-sm-12">                
                                              		 <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                            
                                                                <th style="text-align:center">No.</th>
                                                                <th>Jenis Absensi</th>           
                                                                <th>Jumlah Hari</th>
                                                                <th>Menit Penambah</th>
                                                                <th>Total Waktu Efektif</th>
                                                                <th>Input Aktifitas</th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody>
															<?php
                                                              for($c=0; $c < count($data_pengurangan); $c++)
                                                              {
                                                                  $menit = $data_pengurangan[$c]->menit_penambahan;
                                                                  echo '<tr>
                                                                        <td>'.($c+1).'. </td>
                                                                        <td>'.$data_pengurangan[$c]->jenis_absensi.'</td>
                                                                        <td> <a> 0 hari</a> </td>
                                                                        <td>'.$menit.' menit</td>
                                                                        <td>0 menit</td><td><span class="text-danger">Dilarang input</span></td>
                                                                    </tr>';
                                                                  }
                                                            ?>
                                                                
                                                           
                                                           <tr>
                                                            	<td colspan="4"><strong>Total </strong></td>
                                                             
                                                                <td><strong>60 menit</strong></td>
                                                                <td></td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                  
                                               </div>
                                            
                                            
                      
                </div>  <!--ajax result-->
 	</div>
 
 	<p>&nbsp;</p>
  
 
</div>



</body>
</html>
