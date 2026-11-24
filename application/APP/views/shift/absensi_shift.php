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

<script>
  $(document).ready(function(e) {
	  
	 $(".menu-mobile").click(function() {
          $(".sidebar").toggle();
    });
	
});
</script>
<style>
tr:nth-child(even) {
  background-color: #FFF;
}
 .freeday
 {
	 background:#F8F8F8;
	 color:#979797;
	 text-align:center;
	 font-weight:bold;
	 border:1px solid #999;
 }
 
 .workday
 {
	 background:#FFF;
	 text-align:center;
	 color:#464646;
	 border:1px solid #999;
 }
 .offday
 {
	  background:#FFE4E4;
	  color:#900;
	 text-align:center;
	 font-weight:bold;
	 border:1px solid #999;
 }
 .btn-grey
 {
	 color:#FFF;
	background:#20AD88;
	border:1px solid #169C6C;
 }
 .btn-grey:hover
 {
	background:#0F7E56;
	border:1px solid #096A3B;
 }
 
 .btn-print
 {
	color:#FFF;
	background:#8616B7;
	border:1px solid #5B0D9E;
 }
 
 .btn-print:hover
 {
	color:#FFF;
	background:#5B0D9E;
	border:1px solid #5B0D9E;
 }
 
</style>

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
  	 <span>Ekinerja Puskesmas Kecamatan Cilincing</span>
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
  
      <h3>Lihat Absensi</h3>
      <hr style="background:#DDD; border:none; height:1px">
        <?php
     
     
			$id_validator_session	= $this->session->userdata('id_validator_session');
			
			$id_pegawai   = $this->uri->segment(3);
			$tahun = $this->session->userdata('periode_tahun');
			$bulan = $this->session->userdata('periode_bulan');
			if($bulan=='')
			{
				// print_array($data_pegawai);
				$tahun = date('Y');
				$bulan = date('m');
			}
			$arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
            
			$date = $tahun.'-'.$bulan.'-01';
			 
			$jmlh_hari = date('t', strtotime($date)); 
			
			$nip = $detail_pegawai[0]->nip;
			$nama = $detail_pegawai[0]->nama;
			$rumpun = $detail_pegawai[0]->rumpun;
			$tgl_masuk = $detail_pegawai[0]->tgl_masuk;
			$jabatan = $detail_pegawai[0]->jabatan;
			$nama_jabatan = $detail_pegawai[0]->nama_jabatan;
			$puskesmas = $detail_pegawai[0]->puskesmas;
			$kd_pegawai = substr($nip, -4);
            
         ?>
 				
                <div id="result_ajax">
                 
                <?php
					echo '
					 
							<h3>'.$nama .'<br>
								<small>'.$nip.'</small>
							</h3>
						
							<strong>
								<small>'.$nama_jabatan.'</small><br>
								<small>'.$puskesmas.'</small>
							</strong><br>

							
							<p>Periode : '.getBulan($bulan).' '.$tahun.'</p>
							
						
					';
					
				
				?>
                  <br>
                     
                      
                      <a href="<?php echo EKIN;?>absensi/index" class="btn btn-danger"><i class="fa fa-reply"></i> &nbsp; Kembali</a>
                      <a href="<?php echo EKIN;?>absensi/print_absen/<?php echo $id_pegawai.'/'.url_title($nama);?>" target="_blank"  class="btn btn-info"><i class="fa fa-print"></i> &nbsp;  Print</a>
                    <br> <br>   
                    
                    
                        <table width="100%">
                           <thead>
                               <tr>
                                    <th width="50">Tgl</th>
                                    <th>Hari</th>
                                    <th>Shift</th>
                                    <th>Jam Kerja</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Terlambat</th>
                                    <th>Pulang Awal</th>
                                    <th>Keterangan</th>
                                   
                               </tr>
                          </thead>
                          <tbody>
                                                      
                                                     
                                                      
								  <?php
                                  $today = date('Y-m-d');
                                  $totalTelat = 0;
                                  $btn_delete_dl = '';
								  $btn_add_ket='';
								  
                                    for($a=0; $a < $jmlh_hari; $a++)
                                    {
                                        $h = $a+1;
                                        
                                        $tgl_kerja = $tahun.'-'.$bulan.'-'.$h;
										
										$bln_thn = $bulan.'-'.$tahun;
                                        
                                        $absenMasuk  =  $this->Absensi_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 0);
                                        $absenPulang =  $this->Absensi_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 1);
										
										$getShift    = $this->Absensi_model->getDataShift($id_pegawai, $h, $bln_thn);
										if(!empty($getShift))
										{
											 $inTime = $getShift[0]->jam_masuk;
											 $outTime = $getShift[0]->jam_pulang;
											 $shiftName = $getShift[0]->name;
											 $shift = $getShift[0]->shift;
											 //$outTime = $getShift[0]->jam_pulang;
											 
											 
											 $jamMasuk   	= date('H:i', strtotime($inTime));
									  	     $jamPulang 	= date('H:i', strtotime($outTime));
										}else{
											 $jamMasuk   	= '-';
									  	     $jamPulang 	= '-';
											  $shift = '1';
											  $shiftName = '-';
										}
										
										
                                        
										$getHariAbsenDLMasuk  = array();
										
										$telat_menit  = 0;
										$pulangAkhir  = 0;
										
										
                                        if($absenMasuk <> 0)
                                        {
                                            $masuk  = date('H:i:s', strtotime($absenMasuk));
                                            $dateIn = format_view($absenMasuk);
                                            $hitung_telat = $this->master_model->hitung_telat($masuk,  $shift);
											
                                        }else{
                                            $masuk                = '-';
                                            $dateIn               = '-';
                                            $hitung_telat         = 300;
										    $btn_add_ket= '<button type="button" class="btn btn-grey btn-mini" value="'.date('d-m-Y', strtotime($tgl_kerja)).'"> <i class="fa fa-plus"></i> &nbsp;  Keterangan </button>';
											$getHariAbsenDLMasuk  = $this->master_model->getHariAbsenDL($tgl_kerja, $id_pegawai, 1);
                                        }
										
										
                                        //echo $absenPulang.'<br>';
                                        if($absenPulang <> 0)
                                        {
                                            $keluar  = date('H:i:s', strtotime($absenPulang));
                                            $dateOut = format_view($absenPulang);
											$pulangAwal = 0;
											$btn_add_ket= '<button type="button" class="btn btn-grey btn-mini" value="'.date('d-m-Y', strtotime($tgl_kerja)).'"> <i class="fa fa-plus"></i> &nbsp;  Keterangan </button>';
                                        }else{
                                            $keluar  ='-';
                                            $dateOut  ='-';
											$pulangAkhir = 300;
											$getHariAbsenDLMasuk  = $this->master_model->getHariAbsenDL($tgl_kerja, $id_pegawai, 1);
											$btn_add_ket= '<button type="button" class="btn btn-grey btn-mini" value="'.date('d-m-Y', strtotime($tgl_kerja)).'"> <i class="fa fa-plus"></i> &nbsp;  Keterangan </button>';
                                        }
                                        
										
										if(!empty($getHariAbsenDLMasuk))
										{
											
										//print_array($getHariAbsenDLMasuk);
											$id  = $getHariAbsenDLMasuk[0]->id;
											$keteranganMasuk = $getHariAbsenDLMasuk[0]->keterangan;
											$jns_absenMasuk  = $getHariAbsenDLMasuk[0]->jns_absensi;
											
											$NamaAbsen = getJnsAbsensi($jns_absenMasuk);
											
											if($masuk == '-')
											{
												$masuk   = '<span style="color:#23AA26; font-size:12px;">'.$NamaAbsen.'</span>' ;
											}
											
											if($keluar == '-')
											{
												$keluar   = '<span style="color:#23AA26; font-size:12px;">'.$NamaAbsen.'</span>' ;
											}
											
											if($jns_absenMasuk > 4)
											{
													$pulangAkhir = 300;
													$hitung_telat   = 300;
											}else{
													$pulangAkhir = 0;
													$hitung_telat   = 0;
											}
											
											
										
											$btn_delete_dl = '<a href="'.base_url().'absensi/hapus_keterangan_absen/'.$id.'" class="btn btn-danger btn-mini pull-right" title="hapus keterangan ">
											<i class="fa fa-trash"></i></a>';
											//echo  $tgl_kerja.'-'.$dlMasuk.'<br>';
											
										}else{
							
											$jns_absenMasuk  = '';
											$keteranganMasuk = '';
											$btn_delete_dl = '';
											
											//echo  $tgl_kerja.'-'.$dlMasuk.'<br>';
										}
                    
                                       $hari = format_hari($tgl_kerja);
                                        
                                        
                                      if($hari=='Sabtu' || $hari=='Minggu' )	
                                      {
                                          $classTD = ' class="freeday"';
										  $pulangAkhir = 0;
										  
                                          
                                      }else{
                                           $classTD = ' class="workday"';
                                      }
									  
									  if($shiftName=='OFF')
									  {
										   $classTD = ' class="offday"';
										   $hitung_telat = 0;
										   $pulangAkhir = 0;
										   $jamMasuk = 'OFF';
										   $jamPulang = 'OFF';
									  }
									  
									  $tgl_format_db = format_db($tgl_kerja);
									  
									  $date1 = strtotime($tgl_format_db);
									  $date2 = strtotime($today);
									  
									
									  if($date1  > $date2)
									  {
										  $pulangAkhir = 0;
										  $hitung_telat = 0;
										 // $btn_add_ket='';
										   $btn_add_ket= '<button type="button" class="btn btn-grey btn-mini" value="'.date('d-m-Y', strtotime($tgl_kerja)).'"> <i class="fa fa-plus"></i> &nbsp;  Keterangan </button>';
									  }
									  
									  
									               
                                       $telat_menit = $hitung_telat;
                                       $totalTelat  = $totalTelat+$telat_menit;
                                       
                                       echo '
                                       <tr>
                                        <td style="text-align:center" '.$classTD.'>'.($a+1).'</td>
                                        <td style="text-align:center" '.$classTD.'>'.$hari.'</td>
										<td style="text-align:center" '.$classTD.'>'.$shiftName.'</td>
                                        
                                        <td style="text-align:center" '.$classTD.'>'.$jamMasuk .' - '.$jamPulang.'</td>
                                     
                                        <td style="text-align:center" '.$classTD.'>'.$masuk.'</td>
                                         
                                        <td style="text-align:center" '.$classTD.'>'.$keluar.'</td>
                                        <td style="text-align:center" '.$classTD.'>'.$telat_menit.'</td>
                                  
                                        <td '.$classTD.'>'.$pulangAkhir.'</td>
                                        <td '.$classTD.' style="text-align:left">'.$keteranganMasuk.' '.$btn_delete_dl.'</td>
										
                                         
                                      </tr>
                                      ';
                                    }
                                    
                                      
                                      ?>
                                   
                                    <tr>
                                    <td colspan="5" align="right"><strong>Total :</strong></td>
                                    <td></td>
                                    <td style="text-align:center"><strong><?php echo $totalTelat ;?></strong></td>
                                    <td></td>
                                    <td></td>
                                    <td>&nbsp;</td>
                           
                                   
                                  </tr>
                                </table>
                                          
               			
                     
                </div>  <!--ajax result-->
 	</div>
 
 	<p>&nbsp;</p>
  
 
</div>



</body>
</html>
