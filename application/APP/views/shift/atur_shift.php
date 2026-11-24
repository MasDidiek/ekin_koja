<!DOCTYPE html>
<html>

 <?php 
 
 		$this->load->view('master/meta');


		//print_array($this->session->userdata);
		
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
				 <strong>Pengaturan Shift Kerja</strong>
				 <hr class="hr">
				
				<div class="cleaner"></div>
                
                  <form method="post" name="search" action="<?php echo EKIN;?>absensi/change_date_absensi">
    
                            <select name="periode_bulan" class="form-control w3-input w3-border" style="width:120px; float:left; margin:0 10px 0 0">
                              <?php
                                for($b=0; $b < 13; $b++)
                                {
                                    if($bulan==$b)
                                    {
                                        $slc = 'selected="selected"';
                                    }else{
                                        $slc = '';
                                    }
                                    echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                                }
                              ?>
                            </select>
                            <select name="periode_tahun" class="form-control w3-input w3-border" style="width:90px; float:left;  margin-right:5px">
                              <?php
                                for($c=2019; $c < 2025; $c++)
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
                         <button type="submit"  class="w3-btn w3-cyan w3-text-white">
                             Submit
                          </button>
                          
                          <div class="loader" style="display:none"><img src="<?php echo  base_url();?>assets/images/loading_blue.gif">  Updating data absensi...</div>
                        </form>
							
                            <p>&nbsp;</p>
					  <div class="w3-row">
							<div class="w3-container" style="padding:0"> 
                            
                            		<form method="post" name="edit_shift" action="<?php echo base_url();?>absensi/save_data_shift">
                                      <p>
                                        
                                         <a href="<?php echo base_url();?>absensi/my_absensi"  class="w3-btn w3-red w3-text-white">Batal</a>  
                                          <button type="submit" class="w3-btn w3-green w3-text-white">Simpan</button>  
                                       </p>
                                       
                                      <table class="w3-table w3-border w3-small" style="width:500px">
                                           <thead>
                                             <tr>
                                                    <th width="50">Tgl</th>
                                                    <th>Hari</th>
                                                    <th width="150">Shift</th>
                                                    <th>Jam Masuk</th>
                                                    <th>Jam Keluar</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                                <?php
                                                for($a=0; $a < $day; $a++)
                                                {
                                                      $tgl = $a+1;
                                                      $fulldate = $tahun.'-'.$bulan.'-'.$tgl;
                                                      
                                                      $hari = format_hari($fulldate);
                                                      if($hari=='Sabtu' || $hari=='Minggu')
                                                      {
                                                          $classHari = 'w3-text-red';
                                                      }else{
                                                          $classHari = 'w3-text-black';
                                                      }
                                                      
                                                    
                                                       echo '
                                                           <tr>
                                                                <input type="hidden" name="tgl[]" value="'.$tgl.'">
                                                                <td> '.$tgl.'</td>
                                                                <td  class="'.$classHari.'">'.$hari.'</td>
                                                                <td>
                                                                    <select name="jadwal_shift[]"  class="form-control" style="width:100px;"> ';
                                                                  
                                                                      for($n=0; $n < count($shift_kerja); $n++)
                                                                      {
                                                                          $jam_masuk    = format_jam($shift_kerja[$n]->jam_masuk);
                                                                          $jam_pulang   = format_jam($shift_kerja[$n]->jam_pulang);
                                                                          $shift        = $shift_kerja[$n]->shift;
                                                                          $name  		= $shift_kerja[$n]->name;
                                                                          $keterangan   = $shift_kerja[$n]->keterangan;
                                                                          
                                                                          $jamKerja = $jam_masuk.' - '.$jam_pulang;
                                                                        
                                                                           echo '<option value="'.$shift.'_'.$name.'">'.$name.'</option>';
                                                                      }
                                                                    
                                                             
                                                         
                                                            echo '</select>
                                                                
                                                                
                                                                </td>
                                                                <td></td>
                                                                <td></td>
                                                        </tr>';
                                                }
                                                
                                                
                                                ?>
                                              </tbody>
                                           
                                            </table>
                                            
                                                <p>
                                         
                                                     <a href="<?php echo base_url();?>absensi/my_absensi"  class="w3-btn w3-red w3-text-white">Batal</a>  
                                                     <button type="submit" class="w3-btn w3-green w3-text-white save-absensi">Simpan</button>  
                                                </p>
                                           </form>     
                                           
                            </div>
		  
					  </div>  
			</div>
		</div>

<?php $this->load->view('master/footer');?>
  <!-- End page content -->
</div>

<?php $this->load->view('master/js_footer');?>

  

</body>
</html>
