<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>List Data</title>

 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  
  <style>
  
  body
  {
	  background:#EEE;
  }
  	.container
	{
		width:1000px;
		background:#FFF;
		margin:10px auto;
		padding:20px;
		font-family:Arial;
	}
  </style>
</head>

<body>

<div class="container">
        <button class="start">Start</button>
        
        
        <div class="info">info</div>
        
</div>
<?php
//print_array($data_pegawai);
	for($i=0; $i < count($data_pegawai); $i++) {
		
			$nama = $data_pegawai[$i]->nama;
			$id_pegawai = $data_pegawai[$i]->id_pegawai2;
			$pendidikan = $data_pegawai[$i]->pendidikan;
			$tgl_masuk = $data_pegawai[$i]->tgl_masuk;
			$pengkalian = $data_pegawai[$i]->pengkalian;

			$newArray[] = array(
					'nama' => $nama,
					'id_pegawai' => $id_pegawai,
					'pendidikan' => $pendidikan,
					'pengkalian' => $pengkalian,
					'tgl_masuk' =>$tgl_masuk
				
				);									
	}

?>
</body>
</html>
<script>

$(document).ready(function(e) {
         $(".start").click(function(e) {
			   
			   var data = <?php echo json_encode($newArray)?>;

			   for (var x in data) {

						var nama = data[x].nama;
						var id_pegawai = data[x].id_pegawai;
						var pendidikan = data[x].pendidikan;
						var tgl_masuk = data[x].tgl_masuk;
						var pengkalian = data[x].pengkalian;

						 $.ajax({
							 
								type: 'POST',
								url: '<?php echo base_url();?>perhitungan_gaji/ajax_update_data',
								data: "nama="+nama+"&id_pegawai="+id_pegawai+"&pendidikan="+pendidikan+"&tgl_masuk="+tgl_masuk+"&pengkalian="+pengkalian,
								success: function(msg) {
								
										$(".info").append(msg);

								}
							  });
							  
							 

							
	  
 				  }//looping
				  

				   // $(".loader").hide();
				  
	          //alert(dataID);
        });
	});
</script>