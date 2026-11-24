<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body onLoad="print();">

<style>
body
{
	font-size:12px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}
table
{
	border-collapse:collapse;
	width:10%;
	display:inline;
}
  table tr th, td
  {
	  border:1px solid #666;
	  padding:5px 10px;
  }
</style>

<center>
	<h3>ABSENSI TENAGA KERJA NON PNS</h3>
    <h2>PUSKESMAS KECAMATAN CILINCING</h2>
</center>


<br><br>


	<?php
    
        $bulan = $this->session->userdata('periode_bulan');
        $tahun = $this->session->userdata('periode_tahun');
		 $year = date('Y');
        
        
        if($bulan=='')
        {
            $month = date('m');
        }else{
            $month = $bulan;
        }
        
        
        if($tahun=='')
        {
           $tahun = $year;
        }
        
        $bulanAbsen = getBulan($month);
        
        $date = $tahun.'-'.$month;
        
        $jmlh_hari = date('t', strtotime($date)); 
       
        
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
<center>
		 <table width="120%">
          <thead>
          <tr>
            <th>Tanggal</th>
            <th>Hari</th>
            
            <th>Jam Kerja</th>
            <th>Tanggal Masuk</th>    <th>Jam Masuk</th>
            <th>Tanggal Keluar</th>    <th>Jam Keluar</th>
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
			   <tr>
                <td style="text-align:center">'.($a+1).'</td>
                <td style="text-align:center">'.$hari.'</td>
                
                <td style="text-align:center">07:30 - 16:00</td>
                <td style="text-align:center">'.$dateIn.'</td>   
                <td style="text-align:center">'.$masuk.'</td>
                <td style="text-align:center">'.$dateOut.'</td>    
                <td style="text-align:center">'.$keluar.'</td>
                <td></td>
       
              </tr>
              ';
            }
            
              
              ?>
      </tbody>
  
  </table>

</center>


</body>
</html>
