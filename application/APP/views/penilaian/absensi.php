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


  <div class="header-content">
  	 <span>Ekinerja Puskesmas Kecamatan Cilincing</span>
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
  
      <h3>Lihat Absensi</h3>
      <hr style="background:#DDD; border:none; height:1px">
        <?php
     
     
			$id_validator_session	= $this->session->userdata('id_validator_session');
			$usergroup = $this->session->userdata('usergroup');
			$id_pegawai   = $this->session->userdata('id_user');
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
 				<p>List Absensi Harian Saya</p>
                <div id="result_ajax">
                 
                 <form method="post" name="search" action="<?php echo EKIN;?>kinerja/change_date">
    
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
                  <br>
                     
                      
                      
                       <table width="100%">
                           <thead>
                               <tr>
                                    <th width="50">Tgl</th>
                                    <th>Hari</th>
                                    
                                    <th>Jam Kerja</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Terlambat</th>
                                    <th>Pulang Awal</th>
                                    <th>Total Jam</th>
                                    <th>Catatan</th>
                                   
                               </tr>
                          </thead>
                          <tbody>
                                                      
                                                     
                                                      
								  <?php
                                  
                                  $totalTelat = 0;
                                  
                                    for($a=0; $a < $jmlh_hari; $a++)
                                    {
                                        $h = $a+1;
                                        
                                        $tgl_kerja = $tahun.'-'.$bulan.'-'.$h;
                                        
                                        $absenMasuk  =  $this->Ekin_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 0);
                                        $absenPulang =  $this->Ekin_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 1);
                                        
                                        if($absenMasuk <> 0)
                                        {
                                            $masuk  = date('H:i:s', strtotime($absenMasuk));
                                            $dateIn = format_view($absenMasuk);
                                            $hitung_telat = $this->master_model->hitung_telat($masuk, 1);
                                        }else{
                                            $masuk  = '-';
                                            $dateIn = '-';
                                            $hitung_telat = 0;
                                        }
                                        
                                        
                                        //echo $absenPulang.'<br>';
                                        if($absenPulang <> 0)
                                        {
                                            $keluar  = date('H:i:s', strtotime($absenPulang));
                                            $dateOut = format_view($absenPulang);
                                        }else{
                                            $keluar  ='-';
                                            $dateOut  ='-';
                                        }
                                        
                    
                                       $hari = format_hari($tgl_kerja);
                                        
                                        
                                      if($hari=='Sabtu' || $hari=='Minggu' )	
                                      {
                                          $classTD = ' class="freeday"';
                                          
                                      }else{
                                           $classTD = ' class="workday"';
                                      }
                                      
                                      $jamMasuk = '07:30:00';
                                      
                                      
                                       //$telat = strtotime($jamMasuk) - strtotime($masuk);
                                       
                                       //$telat_menit =  date('H:i:s', $telat);
                                       $telat_menit = $hitung_telat;
                                       
                                       $totalTelat = $totalTelat+$telat_menit;
                                        
                                       echo '
                                       <tr '.$classTD.'>
                                        <td style="text-align:center">'.($a+1).'</td>
                                        <td style="text-align:center">'.$hari.'</td>
                                        
                                        <td style="text-align:center">07:30 - 16:00</td>
                                     
                                        <td style="text-align:center">'.$masuk.'</td>
                                         
                                        <td style="text-align:center">'.$keluar.'</td>
                                        <td style="text-align:center">'.$telat_menit.'</td>
                                        <td></td>
                                        <td>-</td>
                                        <td></td>
                                         
                                      </tr>
                                      ';
                                    }
                                    
                                      
                                      ?>
                                   
                                    <tr>
                                    <td colspan="4" align="right"><strong>Total :</strong></td>
                                    <td></td>
                                    <td><strong><?php echo $totalTelat ;?></strong></td>
                                    <td></td>
                                    <td></td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                   
                                  </tr>
                                </table>
                                          
               			
                     
                </div>  <!--ajax result-->
 	</div>
 
 	<p>&nbsp;</p>
  
 
</div>



</body>
</html>
