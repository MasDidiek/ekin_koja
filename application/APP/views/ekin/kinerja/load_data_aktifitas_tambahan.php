<?php
		
	$id_user 		   = $this->session->userdata('id_user');
	$aktifitas_pegawai = $this->Ekin_model->getAktifitasPegawai($id_user);
	
	//print_array($data_kegiatan);
	
?>
             
       <?php
		 
		for($a=0; $a < count($data_kegiatan); $a++)
		{
				
				$id_aktifitas = $data_kegiatan[$a]->id;
				$waktu = $data_kegiatan[$a]->waktu;
				$nama_kegiatan = $data_kegiatan[$a]->nama_kegiatan;
				$tgl = $data_kegiatan[$a]->tgl;
				$ket = $data_kegiatan[$a]->ket;
				$jam_mulai = $data_kegiatan[$a]->jam_mulai;
				$jam_selesai = $data_kegiatan[$a]->jam_selesai;
				$volume = $data_kegiatan[$a]->volume;
				
				$status = $data_kegiatan[$a]->status;
				
				
				if($status==0)
					{
					  $flag = '<div class="label label-warning">Belum Divalidasi</div>';
					}elseif($status==1){
					  $flag = '<div class="label label-success">Disetujui</div>';
					}else{
					  $flag = '<div class="label label-danger">Ditolak</div>';
					}
				
			echo '
			
			   <div class="list_kegiatan" style="height:auto">
				
				 Nama Aktifitas : <strong> '. $nama_kegiatan.'</strong><br>
				 Waktu Efektif  : <strong>'.$waktu.' Menit</strong><br>
				
					  <div style="clear:both"></div>
						
					     Keterangan Laporan :   <strong>'.$ket.'</strong><br>
						 Waktu : <strong>'.$jam_mulai.' &nbsp; - &nbsp; '.$jam_selesai.'</strong><br>
						 Volume : <strong>'.$volume.'</strong><br>
						Status :  '.$flag.'';
						
					 if($status==0){
				echo ' <a href="'.EKIN.'kinerja/hapus_kegiatan/'.$id_aktifitas.'" class="btn btn-danger btn-xs pull-right" onClick="return confirm(\'Apakah anda ingin menghapus aktifitas/kegiatan ini?\');">  
				 <i class="glyphicon glyphicon-trash"></i> Hapus</a>';
				 }
					 
					 
			 echo ' </div> <!--list_kegiatan-->';
			}
			
			
	?>