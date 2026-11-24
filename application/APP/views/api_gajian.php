<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Api Data Penggajian</title>

<style>
   body{
	   font-size:12px;
	   font-family:Arial;
	   background:#DCDCDC;
   }
   
   .container{
	   width:1000px;
	   margin:0 auto;
	   padding:20px;
	   background:#FFF;
   }
   
   table{
	   border-collapse:collapse;
	   width:100%;
	   
   }
  
	th, td {
	  text-align: left;
	  padding: 8px;
	  border:1px solid #DDD;
	
	}

	.btn-update
	{
		background:#3490E5;
		color:#FFF;
		padding:10px 15px;
		display:inline-block;
		text-decoration:none;
		border-radius:3px;
	}
	
	.btn-update:hover
	{
		background:#2459A0;
	}

</style>

</head>

<body>


<div class="container">

<a href="<?php echo base_url();?>api_gajian/update_data" class="btn-update">Update Data</a>
<br><br>
<?php

		//print_array($data);
		echo '<table>
		           <tr>
						<th>No</th>
						<th>NIP</th>
						<th>Nama</th>
						<th>Gaji Pokok Terakhir</th>
						<th>Gaji Pokok baru</th>
						<th>Pengali</th>
						<th>TKD Pokok</th>
				  </tr>';
		
		
		
				for($a=0; $a < count($datalist); $a++){
					$NIP = $datalist[$a]->NIP;
					$nama = $datalist[$a]->nama;
					$gaji_pokok = $datalist[$a]->gaji_pokok;
					$pengkalian = $datalist[$a]->pengkalian;
						
					$dataPegawai =  $this->model_api_gajian->getDataGajiPokok($NIP)	;
					$gp          = $dataPegawai[0]->gaji_pokok;
					//$this->updateDataGajiPokok($NIP, $gaji_pokok);
					$tkd_pokok = $gaji_pokok*$pengkalian;
					echo '
					  <tr>	
					  		<td>'.($a+1).'</td>
					  		<td>'.$NIP.'</td>
							<td>'.$nama.'</td>
							<td style="text-align:right">'.number_format($gp).'</td>
							<td style="text-align:right"><strong>'.number_format($gaji_pokok).'</strong></td>
							<td style="text-align:center">'.$pengkalian.'</td>
							<td style="text-align:right"><strong>'.number_format($tkd_pokok).'</strong></td>
					  
					  <tr>
					';
					
				}
				
		echo '</table>';
		
?>

</div>

</body>
</html>
