<?php
		
	$id_user 		   = $this->session->userdata('id_user');
	//$aktifitas_pegawai = $this->Ekin_model->getAktifitasPegawai($id_user);
	
	$aktifitas_pegawai = $this->Ekin_model->getDataKegiatanharian($id_user, $newdate);
	
	//print_array($aktifitas_pegawai);
?>
<style>
.detail-aktifitas
{
	background:#F4F4F4;
	padding:10px;
	font-size:12px;
	margin-bottom:10px;
}
.myButton {
	-moz-box-shadow:inset 0px 1px 0px 0px #bbdaf7;
	-webkit-box-shadow:inset 0px 1px 0px 0px #bbdaf7;
	box-shadow:inset 0px 1px 0px 0px #bbdaf7;
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #79bbff), color-stop(1, #378de5));
	background:-moz-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:-webkit-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:-o-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:-ms-linear-gradient(top, #79bbff 5%, #378de5 100%);
	background:linear-gradient(to bottom, #79bbff 5%, #378de5 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#79bbff', endColorstr='#378de5',GradientType=0);
	background-color:#79bbff;
	-moz-border-radius:6px;
	-webkit-border-radius:6px;
	border-radius:6px;
	border:1px solid #84bbf3;
	display:inline-block;
	cursor:pointer;
	color:#ffffff;
	font-family:Arial;
	font-size:15px;
	font-weight:bold;
	padding:6px 24px;
	text-decoration:none;
	text-shadow:0px 1px 0px #528ecc;
	margin-bottom:5px;
		width:300px;
	text-align:center;
}
.myButton:hover {
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #378de5), color-stop(1, #79bbff));
	background:-moz-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:-webkit-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:-o-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:-ms-linear-gradient(top, #378de5 5%, #79bbff 100%);
	background:linear-gradient(to bottom, #378de5 5%, #79bbff 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#378de5', endColorstr='#79bbff',GradientType=0);
	background-color:#378de5;
	text-decoration:none;
}

  
	  @media only screen and (max-width: 600px) {
			body {
				background-color: lightblue;
			}
			
			.myButton {
					-moz-box-shadow:inset 0px 1px 0px 0px #bbdaf7;
					-webkit-box-shadow:inset 0px 1px 0px 0px #bbdaf7;
					box-shadow:inset 0px 1px 0px 0px #bbdaf7;
					background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #79bbff), color-stop(1, #378de5));
					background:-moz-linear-gradient(top, #79bbff 5%, #378de5 100%);
					background:-webkit-linear-gradient(top, #79bbff 5%, #378de5 100%);
					background:-o-linear-gradient(top, #79bbff 5%, #378de5 100%);
					background:-ms-linear-gradient(top, #79bbff 5%, #378de5 100%);
					background:linear-gradient(to bottom, #79bbff 5%, #378de5 100%);
					filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#79bbff', endColorstr='#378de5',GradientType=0);
					background-color:#79bbff;
					-moz-border-radius:6px;
					-webkit-border-radius:6px;
					border-radius:6px;
					border:1px solid #84bbf3;
					display:inline-block;
					cursor:pointer;
					color:#ffffff;
					font-family:Arial;
					font-size:15px;
					font-weight:bold;
					padding:6px 24px;
					text-decoration:none;
					text-shadow:0px 1px 0px #528ecc;
					margin-bottom:5px;
						width:100%;
					text-align:center;
					
				}
			
			}
</style>
          <script>
			  	 $(document).ready(function(){
				  $(".lihat_aktifitas").click(function(){
						var id_aktifitas = $(this).attr("alt");
						//$(".detail-aktifitas").toggle();
						
						$("#"+id_aktifitas).toggle();
					 
				  }); 
				   			  
				});
		 
			</script>
           
          <?php
		  
		   if(count($aktifitas_pegawai)==0)
		   {
			   echo '<div class="alert alert-danger">belum ada aktifitas apapun yang diinput !</div>
			   
			      <a href="'.base_url().'Kinerja/input_kinerja_utama" class="btn btn-info"> Input Aktifitas Utama</a>
                   <a href="'.base_url().'Kinerja/input_kinerja_tambahan" class="btn btn-info"> Input Aktifitas Tambahan</a>';
		   }else{
			   
			   echo '    <a href="'.base_url().'Kinerja/input_kinerja_utama" class="btn btn-info"> Input Aktifitas Utama</a>
                   <a href="'.base_url().'Kinerja/input_kinerja_tambahan" class="btn btn-info">  Input Aktifitas Tambahan</a>';
		  
			    for($a=0; $a < count($aktifitas_pegawai); $a++)
				{
					
					$id_aktifitas   = $aktifitas_pegawai[$a]->id;
					$jns_kegiatan   = $aktifitas_pegawai[$a]->jns_kegiatan;
					$jam_mulai 	    = $aktifitas_pegawai[$a]->jam_mulai;
					$jam_selesai    = $aktifitas_pegawai[$a]->jam_selesai;
					$volume 		= $aktifitas_pegawai[$a]->volume;
					$nama_kegiatan  = $aktifitas_pegawai[$a]->nama_kegiatan;
					$ket 		    = $aktifitas_pegawai[$a]->ket;
					$waktu 	        = $aktifitas_pegawai[$a]->waktu;
					$status 	    = $aktifitas_pegawai[$a]->status;
					
					
					
					if($status==0)
					{
						$flag = '<div class="label label-warning pull-right">Belum Divalidasi</div>';
					}elseif($status==1){
						$flag = '<div class="label label-success  pull-right">Disetujui</div>';
					}else{
						$flag = '<div class="label label-danger  pull-right">Ditolak</div>';
					}
					
					
					if($jns_kegiatan==1)
					{
						$jns = 'Kegiatan Utama';
					}else{
						$jns = 'Kegiatan Tambahan';
					}
					
					echo '
					<div class="list_kegiatan">
						  <h4> <strong style="color:#ff8c1a">'.$jns.'</strong></h4>
						 <hr>
						 <h3>'.$jam_mulai.' - '.$jam_selesai.'</h3>
						   <strong>Nama Kegiatan :  </strong><br>
						   '.$nama_kegiatan.'
						 
						 <br>
							 <div style="font-size:13px; color:#666; margin-top:10px; line-height:20px; font-weight:bold">
							  Waktu efektif : '.$waktu.' Menit <br>
							  Volume : '.$volume.'
							  </div>
						 
						  
						  <br>
						  <strong>Deskripsi Pekerjaan :  </strong><br>
						   '.$ket.'
						  
						  <hr>
						  
						   <a href="'.base_url().'Kinerja/edit_aktifitas/'.$id_aktifitas.'" class="btn btn-sm btn-success">Ubah</a>
						   <a href="'.base_url().'Kinerja/delete_aktifitas/'.$id_aktifitas.'/index" onClick="return confirm(\'Apakah anda ingin menghapus kegiatan ini?\');" class="btn btn-sm btn-danger">Hapus</a>
						  
						  
						 '.$flag.'
						  
					   </div> 
					   
					';
					
				}
		   }
		  
		  
		  ?>  
            
           
         
            
            
           
       <?php
	  /* 
	   [0] => stdClass Object
        (
            [id] => 140
            [id_pegawai] => 3
            [tgl] => 2018-11-13
            [jns_kegiatan] => 1
            [id_kegiatan] => 14
            [jam_mulai] => 09:00:00
            [jam_selesai] => 11:00:00
            [volume] => 1
            [ket] => Tentang anggaran keuangan
            [status] => 0
            [date_in] => 2018-11-15 04:10:03
            [tgl_validasi] => 0000-00-00 00:00:00
            [id_validator] => 0
            [note_validasi] => 
            [nama_kegiatan] => Mengikuti RAPIM Gubernur
            [waktu] => 120
        )*/
		
		
		
		/*
		
		
		for($a=0; $a < count($aktifitas_pegawai); $a++)
			{
				
				$id_aktifitas = $aktifitas_pegawai[$a]->id_aktifitas;
				$waktu = $aktifitas_pegawai[$a]->waktu;
				$nama_kegiatan = $aktifitas_pegawai[$a]->nama_kegiatan;
				
				
				$getKinerja = $this->Ekin_model->getKinerja($id_aktifitas, $id_user, $newdate);
				$jumlh = count($getKinerja);
				if(!empty($getKinerja))
				{
					$volume = $getKinerja[0]->volume;
					$id = $getKinerja[0]->id;
				}else{
					$volume = 0;
					$id = 0;
				}
				
		 
				
				
			echo '
			
			   <div class="list_kegiatan">
				
				 Nama Aktifitas : <br><strong> '. $nama_kegiatan.'</strong><br>
				 Waktu  : <strong>'.$waktu.' Menit</strong><br>
				
				<p> <a href="'.EKIN.'Kinerja/laporkan_aktifitas/'.$id_user.'/'.$id_aktifitas.'/'.$newdate.'" class="btn btn-sm btn-warning" style="float:right">Laporkan</a></p>
			  <div style="clear:both"></div>
			    <div class="footer-list">
				 <a class="btn btn-info btn-sm lihat_aktifitas" alt="'.$id_aktifitas.'">Lihat Aktifitas</a>
				 <div class="jmlh">Jumlah Inputan : <strong>'.$jumlh.'</strong> Aktifitas </div>
				</div>
			  
		              
		     <div class="detail-aktifitas" id="'.$id_aktifitas.'">';
			
			 if(count($getKinerja)==0)
			 {
				 echo '<div class="alert alert-danger"><strong>Tidak ada inputan aktifitas !</strong></div>';
			 }
	  
			   for($i=0; $i < count($getKinerja); $i++)
			   {
				    $volume  = $getKinerja[$i]->volume;
					$id  = $getKinerja[$i]->id;
				    $status  = $getKinerja[$i]->status;
					
				   if($status==0)
					{
					  $flag = '<div class="label label-warning">Belum Divalidasi</div>';
					}elseif($status==1){
					  $flag = '<div class="label label-success">Disetujui</div>';
					}else{
					  $flag = '<div class="label label-danger">Ditolak</div>';
					}
				
				
			     echo'<br><div><strong>
				  [ '.$getKinerja[$i]->jam_mulai.'   &nbsp; - &nbsp; '.$getKinerja[$i]->jam_selesai.'. ] </strong>
				 '.$getKinerja[$i]->ket.' <br>
				   valume :  <strong>'.$volume.'</strong>
				 <br> '.$flag.' ';
				
				 if($status==0){
				echo ' <a href="'.EKIN.'kinerja/hapus_kegiatan/'.$id.'" class="btn btn-danger btn-xs pull-right" onClick="return confirm(\'Apakah anda ingin menghapus aktifitas/kegiatan ini?\');"> 
				 <i class="glyphicon glyphicon-trash"></i> Hapus</a>';
				 }
				
				
				echo '</div>';
			  
			  
			   }
			   echo '</div>
			  </div> <!--list_kegiatan-->';
			}
			*/
	?>