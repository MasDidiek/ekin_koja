<!doctype html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Ekinerja - Puskesmas Kecamatan Cilincing</title>
    <

</head>
<body>


<form action="<?php echo EKIN;?>pegawai/insert_process" method="post" enctype="multipart/form-data" class="form-horizontal">


<?php
  for($a=0; $a < 7; $a++){
	  
	  echo '<input type="text" id="text-input" name="nama_pegawai'.$a.'"  autocomplete="off" placeholder="Nama lengkap" class="form-control">';
  }

?>

		


									
							<button type="submit">Kirim</button>
							</form>
</body>

</html>