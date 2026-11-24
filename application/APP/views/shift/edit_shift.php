<!DOCTYPE html>
<html>
 <?php 
 		$this->load->view('master/meta');
 ?>
 
 <style>
	.cleaner
	{
	  	 clear:both;
	}
	
 </style>
	
<body class="w3-light-grey">

        <!-- Sidenav/menu -->   
    <?php $this->load->view('master/sidemenu');?>
         
     <!-- Overlay effect when opening sidenav on small screens -->
     <div class="w3-overlay w3-hide-large w3-animate-opacity" onclick="w3_close()" style="cursor:pointer" title="close side menu"></div>

	<!-- !PAGE CONTENT! -->
<div class="w3-main" style="margin-left:230px;">
     <?php $this->load->view('master/top_menu');?>
	
  	 <div class="w3-container" style=" margin-top:30px;"> 
            <div class="w3-container w3-white">
        	 <?php
			 		
					$id_pegawai = $this->session->userdata('id_user');
					$usergroup = $this->session->userdata('usergroup');
					$tahun 		= $this->session->userdata('periode_tahun');
					$bulan 		= $this->session->userdata('periode_bulan');
					$arrayBulan = array_bulan();
	
					$tanggalInput = $this->uri->segment(3);
					$newDate = format_view($tanggalInput);
					$nip = $detail_pegawai[0]->nip;
					$shift = $detail_pegawai[0]->shift;
					$nama = $detail_pegawai[0]->nama;
					$rumpun = $detail_pegawai[0]->rumpun;
					$tgl_masuk = $detail_pegawai[0]->tgl_masuk;
					$jabatan = $detail_pegawai[0]->jabatan;
					$nama_jabatan = $detail_pegawai[0]->nama_jabatan;
					$puskesmas = $detail_pegawai[0]->puskesmas;
					$kd_pegawai = substr($nip, -4);
					
					if($bulan=='')
					{
						$bulan= date('m');
						$tahun = date('Y');
					}
					
					if(strlen($bulan)==1 &&  $bulan < 10)
					{
						$bulan = '0'.$bulan;
					}
					
					 $fullMonth = $tahun.'-'.$bulan.'-01';
					 $day = date('t', strtotime($fullMonth));
							
				?>
			
						
		        <div class="cleaner"></div>  
							  
				 <h2>Shift Kerja</h2>
				 <strong>Edit Shift Kerja</strong>
				 <hr class="hr">
				
				<div class="cleaner"></div>
                	
                    <h3>
                       Periode : <?php echo getBulan($bulan).' - '.$tahun;?>
                    </h3>
                    
             
					  <div class="w3-row">
							<div class="w3-container w3-half"> 
                         
                                      <p>
                                        
                                         <a href="<?php echo base_url();?>absensi/my_absensi"  class="w3-btn w3-red w3-text-white">Batal</a>  
                                        <a href="<?php echo base_url();?>absensi/my_absensi"class="w3-btn w3-green w3-text-white">Simpan</a>  
                                       </p>
                                       
                                      <table class="w3-table w3-border w3-small" style="width:90%">
                                           <thead>
                                             <tr>
                                                    <th style="text-align:center" width="50">Tgl</th>
                                                    <th style="text-align:center">Hari</th>
                                                    <th style="text-align:center" width="150">Shift</th>
                                                    <th style="text-align:center">Jam Masuk</th>
                                                    <th style="text-align:center">Jam Keluar</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                                <?php
                                               			for($a=0; $a < count($absensi_harian); $a++)
														{
															  $id_absen_dl  = $absensi_harian[$a]->id_absen_dl;
															  $tgl  		= $absensi_harian[$a]->tgl;
															  $id   		= $absensi_harian[$a]->id;
															  $hari 		= $absensi_harian[$a]->hari;
															  $nama_shift 	= $absensi_harian[$a]->shift;
															  $bulan 		= $absensi_harian[$a]->bulan;
															  $tahun 		= $absensi_harian[$a]->tahun;
															  $absenMasuk   = $absensi_harian[$a]->absen_masuk;
															  $absenPulang  = $absensi_harian[$a]->absen_keluar;
															  
															  
															  if($hari=='Sabtu' || $hari=='Minggu')
															  {
																  $classHari = 'w3-text-red';
															  }else{
																  $classHari = 'w3-text-black';
															  }
															  
															  //print_array($shift_kerja);
															 
															   echo '
															   <tr>
																	
																	<td style="text-align:center"> '.$tgl.'</td>
																	<td  class="'.$classHari.'"  style="text-align:center">'.$hari.'</td>
																	<td style="text-align:center">
																		<select name="jadwal_shift" class="jadwal_shift"  class="form-control" style="width:100px;"> ';
																	  
																		  for($n=0; $n < count($shift_kerja); $n++)
																		  {
																			  $jam_masuk    = format_jam($shift_kerja[$n]->jam_masuk);
																			  $jam_pulang   = format_jam($shift_kerja[$n]->jam_pulang);
																			  $shift        = $shift_kerja[$n]->shift;
																			  
																			  $name  		= $shift_kerja[$n]->name;
																			  $keterangan   = $shift_kerja[$n]->keterangan;
																			  
																			  $jamKerja 	= $jam_masuk.' - '.$jam_pulang;
																			  
																			  if($nama_shift==$name)
																			  {
																				  $sel = 'selected="selected"';
																			  }else{
																				  $sel = '';
																			  }
																			  
																			   echo '<option value="'.$shift.'_'.$name.'_'.$tgl.'_'.$id.'_'.$jamKerja.'" '.$sel.'>'.$name.'</option>';
																		  }
																		
																 
															 
																echo '</select>
																	
																	
																	</td>
																	<td style="text-align:center">'.$absenMasuk.'</td>
																	<td style="text-align:center">'.$absenPulang.'</td>
															</tr>';
																	
																
															  
														}
                                                ?>
                                              </tbody>
                                           
                                            </table>
                                            
                                                <p>
                                         
                                                     <a href="<?php echo base_url();?>absensi/my_absensi"  class="w3-btn w3-red w3-text-white">Batal</a>  
                                                      <a href="<?php echo base_url();?>absensi/my_absensi"class="w3-btn w3-green w3-text-white">Simpan</a>  
                                                </p>
                                        
                                           
                            </div>
                            
                            <div class="w3-container w3-half"> 
                              <h2>Data Master Shift</h2>
                               
                                      <table class="w3-table w3-border w3-small" style="width:90%">
                                           <thead>
                                             <tr>
                                                    
                                                    <th>Nama Shift</th>
                                                    <th>Jam Masuk</th>
                                                    <th>Jam Keluar</th>
                                                     <th>Keterangan</th>
                                             </tr>
                                          </thead>
                                          <tbody>         
                                               <?php
											   
											  		// print_array($shift_kerja);
                                                  for($a=0; $a < count($shift_kerja); $a++)
                                                  {
                                                      
													  
													  $id_shift = $shift_kerja[$a]->id;			
													  $name = $shift_kerja[$a]->name;
													  $jam_masuk = $shift_kerja[$a]->jam_masuk;
													  $jam_pulang = $shift_kerja[$a]->jam_pulang;
													  $keterangan = $shift_kerja[$a]->keterangan;
													  
													  
		
                                                      echo '	
														  <tr>
															  <td style="text-align:center">'.$name.'</td>
															  <td style="text-align:center">'.$jam_masuk.'</td>
															  <td style="text-align:center">'.$jam_pulang.'</td>
															  <td style="text-align:center">'.$keterangan.'</td>
														   </tr>';
                                                  }
                                                
                                               ?>
                                            </tbody>
                                            
                                       </table>
                            
                            
                           
                            </div>
		  
					  </div>  
			</div>
		</div>

<?php $this->load->view('master/footer');?>
  <!-- End page content -->
</div>

<?php $this->load->view('master/js_footer');?>

  
  
 <script>
   $(document).ready(function(e) {
     $(".jadwal_shift").change(function(e) {
        var data_get = $(this).val();
		
					
				 $.ajax({
                    type: 'POST',
                    url: '<?php echo EKIN;?>absensi/update_shift_perhari',
                    data: "data_post="+data_get,
                    success: function(msg) {
						//window.location.reload();
						//$(".loading-process").html(msg);
						//window.setInterval('refresh()', 5000); 
						
						$(".query").html(msg);
						
                    }
                })
                return false;
			
		alert(data_get);
    });
});
 
 </script>

</body>
</html>
