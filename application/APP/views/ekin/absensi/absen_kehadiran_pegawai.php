<html xmlns="https://www.w3.org/1999/xhtml">
<head>
   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Laporan Kehadiran</title>
</head>


<style>

body
{
	font-family:Arial, Helvetica, sans-serif;
	font-size:12px;
}
table
{
	border-collapse:collapse;
}
  table tr td
  {
	  padding:7px;
	  border:1px solid #e1edff;
	  font-size:13px;
	  text-align:center;
	  font-family: Segoe, "Segoe UI", "DejaVu Sans", "Trebuchet MS", Verdana, sans-serif;
	  
  }
  .containt
  {
	  width:1200px;
	  margin:0 auto;
	  padding:10px;
  }
  .freeday
  {
	  background:#FCC3C4;
	  color:#D71417;
	  font-weight:bold;
  }
  .workday
  {
	  background:#f4fbff;
  }
  
  table tr th
  {
	  background:#508abb;
	  color:#FFF;
	  padding:10px;
	  border:1px solid #6898D1;
  }
</style>
<body>


 <?php
          
           $today = date('Y-m-d');
           $year = date('Y');
		   
		   
		   
           $bulan = $this->session->userdata('periode_bulan');
		   $tahun = $this->session->userdata('periode_tahun');
		 
		   
		   if($bulan=='')
		   {
			    $month = date('m');
		   }else{
			    $month = $bulan;
		   }
		   
		   
		   if($tahun=='')
		   {
			   $tahun=$year;
		   }
		   
		   $bulanAbsen = getBulan($month);
           
		   $date = $tahun.'-'.$month;
			
           $jmlh_hari = date('t', strtotime($date)); 
          // echo $jmlh_hari;
		  
		 // print_array($detail_pegawai);
          
		  $nip = $detail_pegawai[0]->nip;
		  $nama = $detail_pegawai[0]->nama;
		  $rumpun = $detail_pegawai[0]->rumpun;
		  $tgl_masuk = $detail_pegawai[0]->tgl_masuk;
		  $jabatan = $detail_pegawai[0]->jabatan;
		  $nama_jabatan = $detail_pegawai[0]->nama_jabatan;
		  $puskesmas = $detail_pegawai[0]->puskesmas;
		  
	      $kd_pegawai = substr($nip, -4);
          
          $id_pegawai = $this->uri->segment(3);
           
		   $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
				  
				
		?>
          


<hr/>

<div class="containt">
<center>
        <h1>
            LAPORAN KEHADIRAN</h1><br>
           
            
            </center>
        <table class="head">
            <tr>
                <td width="120" style="border:0px; text-align:left">Nama</td>
                <td style="border:0px; text-align:left">:  <?php echo $nama;?> </td>
                <td width="120" style="border:0px; text-align:left">Jabatan</td>
                <td style="border:0px; text-align:left">: <?php echo $nama_jabatan;?></td>
                <td style="border:0px; text-align:left">&nbsp;</td>
            </tr>
            <tr>
                <td width="120" style="border:0px; text-align:left">NIP</td>
                <td style="border:0px; text-align:left">: <?php echo  $nip;?></td>
                <td width="120" style="border:0px; text-align:left">Tanggal Masuk</td>
                <td style="border:0px; text-align:left">: <?php echo $tgl_masuk;?> </td>
                <td style="border:0px; text-align:left">&nbsp;</td>
            </tr>
           <form method="post" name="search" action="<?php echo EKIN;?>data_absensi/create_session_absen"> 
           
           
            <tr>
                <td width="120" style="border:0px; text-align:left"> Lokasi Kerja</td>
                <td style="border:0px; text-align:left">: <?php echo $puskesmas;?>       </td>
                <td width="120" style="border:0px; text-align:left">Periode</td>
                <td style="border:0px; text-align:left">:  
                <select name="periode_bulan" class="form-control">
                      <?php
					    for($b=0; $b < 13; $b++)
						{
							if($month==$b)
							{
								$slc = 'selected="selected"';
							}else{
								$slc = '';
							}
							echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';	
						}
					  ?>
                     
                    </select>
                    
                    
                     &nbsp;
					 
					   <select name="periode_tahun" class="form-control">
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
					<button type="submit" name="cari_absen">Submit</button>
                 </td>
                <td style="border:0px; text-align:left">&nbsp;</td>
            </tr>
            
            
            </form>
        </table><br>
        
        
        <a href="<?php echo base_url();?>data_absensi/print_kehadiran" target="_blank" style="float:right">
          <img src="<?php echo base_url();?>assets/images/Print-Button.png" width="100">
        </a>
        <div style="clear:both"></div>
        <br>
        
        <table width="100%">
          <thead>
          <tr>
            <th>Tanggal</th>
            <th>Hari</th>
            
            <th>Jam Kerja</th>
            <th>Tanggal Masuk</th>    <th>Jam Masuk</th>
            <th>Tanggal Keluar</th>    <th>Jam Keluar</th>
            <th>Terlambat</th>
            <th>Pulang Awal</th>
            <th>Total Jam</th>
            <th>Catatan</th>
          </tr>
          </thead>
          <tbody>
          
         
          
          <?php
          
            for($a=0; $a < $jmlh_hari; $a++)
            {
                $h = $a+1;
                
                $tgl_kerja = $year.'-'.$month.'-'.$h;
                
                $absenMasuk  =  $this->Ekin_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 0);
                $absenPulang =  $this->Ekin_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 1);
                
                if($absenMasuk <> 0)
                {
                    $masuk  = date('H:i:s', strtotime($absenMasuk));
					$dateIn = format_view($absenMasuk);
                }else{
                    $masuk  = '-';
					$dateIn = '-';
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
			   $telat_menit = '';
                
               echo '
			   <tr '.$classTD.'>
                <td>'.($a+1).'</td>
                <td>'.$hari.'</td>
                
                <td>07:30 - 16:00</td>
                <td>'.$dateIn.'</td>   
                <td>'.$masuk.'</td>
                <td>'.$dateOut.'</td>    
                <td>'.$keluar.'</td>
                <td>'.$telat_menit.'</td>
                <td></td>
                <td>-</td>
                <td></td>
              </tr>
              ';
            }
            
              
              ?>
           
            <tr>
            <td colspan="6" align="right">Total :</td>
            <td>11:59</td>
            <td>03:45</td>
            <td>16:36</td>
            <td>145:42</td>
            <td>&nbsp;</td>
          </tr>
        </table>
        <br>
        <br><br>
        
   </div>
<div style="page-break-after:always"></div>