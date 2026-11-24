
    <a href="<?php echo  base_url().'cuti/input_cuti_admin/'.$id_pegawai;?>" class="btn btn-info">Input Pengajuan Cuti</a>
		 <br><br>
         
 
       
       <div class="data_cuti"> 
		<table class="table table-bordered table-striped">
                       
			   <thead>
				   <tr>
					   <th style="text-align:center">No</th>
					   <th style="text-align:center">Tanggal Pengajuan</th>
					   <th style="text-align:center">Tanggal Cuti</th>
					   <th>Alasan Cuti</th>
					   <th>Pengganti Saat Cuti</th>
					   <th style="text-align:center">Status</th>
					 
					</tr>
				 
			  </thead>
			  <tbody>
              
              <?php 
					for($a=0; $a < count($listCuti); $a++)
					{
						
		
						$id = $listCuti[$a]->id;
						$tgl = $listCuti[$a]->tgl;
						$id_pegawai = $listCuti[$a]->id_pegawai;
						$jns_cuti = $listCuti[$a]->jns_cuti;
						$alasan_cuti = $listCuti[$a]->alasan_cuti;
						$tgl_dari = $listCuti[$a]->tgl_dari;
						$tgl_sampai = $listCuti[$a]->tgl_sampai;
						$alamat_cuti = $listCuti[$a]->alamat_cuti;
						$no_tlp = $listCuti[$a]->no_tlp;
						$jmlh_hari = $listCuti[$a]->hari_cuti;
						$catatan = $listCuti[$a]->catatan; 
						$status = $listCuti[$a]->status;
						$id_pengganti = $listCuti[$a]->id_pengganti;
						$check_ktu = $listCuti[$a]->check_ktu;
						$check_kapus = $listCuti[$a]->check_kapus;
						
						$jenis_cuti 		= $this->master_model->getNamaCuti($jns_cuti);
						$nama_pengganti     = $this->master_model->getNamaPegawai($id_pengganti);
			
		
						$tanggal_cuti = '<strong>'.format_view($tgl_dari).'</strong>&nbsp;  s/d &nbsp;  <strong>'.format_view($tgl_sampai).'</strong>';
						
						if($status==0)
						{
							$new_status = '<span class="badge badge-warning">Pending</span>';
		
						}else if($status==1){
							$new_status = '<span class="badge badge-success">disetujui</span>';
		
						}else if($status==2){
							$new_status = '<span class="badge badge-dark">batal</span>';
		
						}else{
							$new_status = '<span class="badge badge-dark">batal</span>';
						}
						
						echo '
						 <tr>
							 <td style="text-align:center">'.($a+1).'</td>
							 <td style="text-align:center">'.format_view($tgl).'</td>
							 <td style="text-align:center">
								<a class="w3-blue" id="'.$id.'" onclick="document.getElementById(\'id01\').style.display=\'block\'">
								'.$tanggal_cuti.'  &nbsp; ('.$jmlh_hari.' hari)
								</a>
							  </td>
							 <td>'.$alasan_cuti.'</td>
							 <td>'.$nama_pengganti.'</td>
							 <td style="text-align:center">'.$new_status.'</td>
						</tr>';
				}
			?>
			
		</table>
        
      </div>