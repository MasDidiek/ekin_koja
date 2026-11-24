<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<style type="text/css">

table
{
	border-collapse:collapse;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
	width:800px;
}

table tr td
{
	padding:5px;
	font-size:12px;
}
.button_upload {
	-moz-box-shadow:inset 0px 1px 0px 0px #bee2f9;
	-webkit-box-shadow:inset 0px 1px 0px 0px #bee2f9;
	box-shadow:inset 0px 1px 0px 0px #bee2f9;
	background:-webkit-gradient( linear, left top, left bottom, color-stop(0.05, #63b8ee), color-stop(1, #468ccf) );
	background:-moz-linear-gradient( center top, #63b8ee 5%, #468ccf 100% );
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#63b8ee', endColorstr='#468ccf');
	background-color:#63b8ee;
	-webkit-border-top-left-radius:8px;
	-moz-border-radius-topleft:8px;
	border-top-left-radius:8px;
	-webkit-border-top-right-radius:8px;
	-moz-border-radius-topright:8px;
	border-top-right-radius:8px;
	-webkit-border-bottom-right-radius:8px;
	-moz-border-radius-bottomright:8px;
	border-bottom-right-radius:8px;
	-webkit-border-bottom-left-radius:8px;
	-moz-border-radius-bottomleft:8px;
	border-bottom-left-radius:8px;
	text-indent:0;
	border:1px solid #3866a3;
	display:inline-block;
	color:#FFF;
	font-family:Arial;
	font-size:15px;
	font-weight:bold;
	font-style:normal;
	cursor:pointer;
	padding:15px 20px;
	text-decoration:none;
	text-align:center;
	text-shadow:1px 1px 0px #7cacde;
}
.button_upload:hover {
	background:-webkit-gradient( linear, left top, left bottom, color-stop(0.05, #468ccf), color-stop(1, #63b8ee) );
	background:-moz-linear-gradient( center top, #468ccf 5%, #63b8ee 100% );
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#468ccf', endColorstr='#63b8ee');
	background-color:#468ccf;
}
.error-upload
{
	width:500px;
	padding:10px;
	background:#FFE4E4;
	margin:0 auto;
	color:#D71F22;
	border:1px solid #E98284;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
	margin-top:50px;
}

.success-upload
{
	width:500px;
	padding:10px;
	background:#CFFFDB;
	margin:0 auto;
	color:#38A037;
	border:1px solid #71D154;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}
.masuk
{
	background:#CFFFDB;
}

.keluar
{
	background:#FFE4E4;
}

</style>

<body>

        <center>
        
            <h1>Sistem Absensi Puskesmas Cilincing </h1>
            
            <br />
       
              <a href="input_user.php">Input User</a>
           <form method="post" action="">
            <br /> <br />
    
    
           <button type="submit" name="simpan"  class="button_upload">Upload Data Absen</button>
           
        </center>
        
        
 <?php

	
	$IP="192.168.1.201";
	$Key="0";
	$buffer = '';

	echo ' <br /> <br />';
	$Connect = fsockopen($IP, "80", $errno, $errstr, 1);
	
	 if ($_SERVER["REQUEST_METHOD"] == "POST" && $Connect) 
	 { 
		 $insert_data = $this->Ekin_model->insertDataAbsen(); 
		 
			echo '<div class="success-upload">
				<strong> Sukses Upload Data  !!! </strong>
				
			</div>';
	 }
	 
	 echo ' <br /> <br />';
	
	if($IP!=""){?>
	<table cellspacing="2" cellpadding="2" border="1" style="margin:0 auto">
		<tr align="center">
            <td><B>NO</B></td>
			<td><B>UserID</B></td>
            <td><B>Nama</B></td>
			<td width="100"><B>Tanggal</B></td>
            <td width="100"><B>Jam</B></td>
			<td><B>Verifikasi</B></td>
			<td><B>Status</B></td>
		</tr>
		<?php
		
		if($Connect){
			$soap_request="<GetAttLog><ArgComKey xsi:type=\"xsd:integer\">".$Key."</ArgComKey><Arg><PIN xsi:type=\"xsd:integer\">All</PIN></Arg></GetAttLog>";
			$newLine="\r\n";
			fputs($Connect, "POST /iWsService HTTP/1.0".$newLine);
			fputs($Connect, "Content-Type: text/xml".$newLine);
			fputs($Connect, "Content-Length: ".strlen($soap_request).$newLine.$newLine);
			fputs($Connect, $soap_request.$newLine);
			$buffer="";
			while($Response=fgets($Connect, 1024)){
				$buffer=$buffer.$Response;
			}
		}else{
			
			
			echo '<div class="error-upload">
				<strong>Gagal Upload Data Absensi!!! </strong>Koneksi Gagal
				<a href="http://localhost/absensi/">Coba lagi</a
			</div>';
		
			
		}
		

		$buffer=  $this->Ekin_model->Parse_Data($buffer,"<GetAttLogResponse>","</GetAttLogResponse>");
		$buffer=explode("\r\n",$buffer);
				for($a=0;$a<count($buffer);$a++){
					$data		= $this->Ekin_model->Parse_Data($buffer[$a],"<Row>","</Row>");
					$PIN		= $this->Ekin_model->Parse_Data($data,"<PIN>","</PIN>");
					$DateTime	= $this->Ekin_model->Parse_Data($data,"<DateTime>","</DateTime>");
					$Verified	= $this->Ekin_model->Parse_Data($data,"<Verified>","</Verified>");
					$Status		= $this->Ekin_model->Parse_Data($data,"<Status>","</Status>");
					
					$jam  = date('H:i:s', strtotime($DateTime));
					$tgl  = date('d-m-Y', strtotime($DateTime));
					
					
					
					if($Status==0 )	
					  {
						  $ket = 'masuk';
						  $classTD = 'class="masuk"';
						  
					  }else{
						   $ket = 'keluar';
						   $classTD = 'class="keluar"';
					  }
					  
					  
					  
					  //$namaPeg= $this->Ekin_model->getNamaPegawai($PIN)
				?>
			<tr align="center" <?php echo $classTD ;?>>
                		<td><?= ($a+1)?></td>
						<td><?= $PIN?></td>
                        <td style="text-align:left"><?= $namaPeg?></td>
						<td><?=$tgl?></td>
                        <td><?=$jam?></td>
						<td><?=$Verified?></td>
						<td><?=$ket?></td>
					</tr>
               
                    <input type="hidden" name="userId[]" value="<?= $PIN?>" />
                    <input type="hidden" name="DateTime[]" value="<?= $DateTime?>" />
                    <input type="hidden" name="Status[]" value="<?= $Status?>" />
                  
                    
				<?php }?>
		</table>
	<?php } ?>

 </form>
</body>
</html>