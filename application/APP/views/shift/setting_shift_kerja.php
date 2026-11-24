<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/master.css">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
</head>
<body>


<style>
   .freeday
 {
	 background:#FFF4F4;
	 color:#BB191B;
	 text-align:center;
 }
 
 .workday
 {
	 background:#FFF;
	 text-align:center;
 }
</style>
<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php

					$nip 			= $this->session->userdata('nip');
					$nama 			= $this->session->userdata('nama');
					$usergroup 		= $this->session->userdata('usergroup');
					$id_user 		= $this->session->userdata('id_user');
					$link 			= $this->uri->segment(1);
					$funct 			= $this->uri->segment(2);
					$id_pegawai 	= $this->uri->segment(3);
					$arrayBulan     = array_bulan2();
					
					$tahun 			= $this->session->userdata('shift_tahun');
					$bulan 			= $this->session->userdata('shift_bulan');
					$id_validator_session	= $this->session->userdata('id_validator_session');
					
					if($bulan=='')
					{
						// print_array($data_pegawai);
						$tahun = date('Y');
						$bulan = date('m');
					}
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			   = $profilePegawai[0]->photo;
					$nama_jabatan 	   = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				
						$nama_bulan = getBulan($bulan);
					
				?>
                
      

		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>


<div class="content">
  <div class="header-content">
  	Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  <div class="maincontent">
 
  <h3>Tambah Pengaturan Shift </h3>
  
  <?php
   //$id_pegawai = 
  ?>
    
  	<div class="cleaner"></div><br>
           
           
                                          <form method="post" name="search" action="<?php echo EKIN;?>shift/create_session_date/<?php echo $id_pegawai;?>">
                                        <select name="shift_bulan" class="form-control" style="width:150px; float:left; ">
                                          <?php
                                            for($b=1; $b < 13; $b++)
                                            {
                                                if($bulan==$b)
                                                {
                                                    $slc = 'selected="selected"';
                                                }else{
                                                    $slc = '';
                                                }
												
												if($b < 10)
												{
													$bl = '0'.$b;
												}else{
													$bl = $b;
												}
												
                                                echo ' <option value="'.$bl.'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                                            }
                                          ?>
                                        </select>
                                        <select name="shift_tahun" class="form-control" style="width:120px; float:left;  margin:0 5px">
                                          <?php
                                            for($c=2018; $c < 2025; $c++)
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
                                     <button type="submit"  class="btn  btn-info">
                                         Submit
                                      </button>
                                    </form>
                                    
                                    
                                    
                     <p>&nbsp;</p>               
                                    
                                
                   <?php
		
						$date = $tahun.'-'.$bulan.'-01';
						$jmlh_hari = date('t', strtotime($date)); 
						
			   
						$nip = $detail_pegawai[0]->nip;
						$nama = $detail_pegawai[0]->nama;
						$rumpun = $detail_pegawai[0]->rumpun;
						$tgl_masuk = $detail_pegawai[0]->tgl_masuk;
						$jabatan = $detail_pegawai[0]->jabatan;
						$nama_jabatan = $detail_pegawai[0]->nama_jabatan;
						$puskesmas = $detail_pegawai[0]->puskesmas;
						$kd_pegawai = substr($nip, -4);
						
						
						echo '<h4>'.$nama.'</h4><h5>'.$nip.'<br>'.$nama_jabatan.'</h5>';
						
					/*	
						echo '<h5>';
						for($s=0; $s < count($shift_kerja); $s++)
						{
							$shiftName = $shift_kerja[$s]->shift;
							$jam_masuk = $shift_kerja[$s]->jam_masuk;
							$jam_pulang = $shift_kerja[$s]->jam_pulang;
							
							echo 'Shift '.$shiftName .' : '.$jam_masuk.' s/d '.$jam_pulang.'<br>';
						}
						echo '</h5>';*/
				  ?>
						
				  
                 <h4>
                   Periode : 
                 
                 </h4>  	
             <table>
                    <thead>
                          
                         
                          <tr>
                            <?php
							   
							
                                for($c=0; $c < 30; $c++)
                                 {
                                      $days = $c+1;
                                      $tgl_kerja    = $tahun.'-'.$bulan.'-'.$days;
                                      
                                      $hari = format_hari($tgl_kerja);
									  $firstCharacter = substr($hari, 0, 1);
                                        
                                        
                                      if($hari=='Sabtu' || $hari=='Minggu' )	
                                      {
                                          $classTD = ' class="freeday"';
										  $pulangAkhir = 0;
										  $hitung_telat         = 0;
                                          
                                      }else{
                                           $classTD = ' class="workday"';
                                      }
									  
									  
									  
                                		 echo '
										  		<th style="text-align:center;" width="200" '.$classTD.'>
												 	<span style="font-weight:100">'.date('d', strtotime($tgl_kerja)) .'</span>
											    <br>'.$firstCharacter.'</th>
												
											';
                                 }
                                ?>
                             </tr>
                          
                  			<tr>
                            <?php
							 for($c=0; $c < 30; $c++)
                             {
									 $h = $c+1;
									 
									 $getDataShift = $this->master_model->getShiftKerjaPegawai($id_pegawai, $h, $bulan, $tahun);
									 if($getDataShift=='OFF')
									 {
										 $classBD = ' style=" background:#C34244; font-weight:bold; color:#FFF; text-align:center"';
									 }else{
										 $classBD = ' ';
									 }
									 
							?>
                              <td <?php echo $classBD;?> align="center">
                              	<span class="shifter" id="shifter<?php echo $h;?>" alt="<?php echo $h;?>" style="cursor:pointer"><?php echo $getDataShift;?></span>
                                 <select name="jadwal_shift"  class="jadwal_shift" id="pilih<?php echo $h;?>" style="display:none">
                              	     <option value="-">Pilih</option>
                                	 <option value="0">Off</option>
                                  <?php
									  for($a=0; $a < count($shift_kerja); $a++)
									  {
										  $jam_masuk  = format_jam($shift_kerja[$a]->jam_masuk);
										  $jam_pulang  = format_jam($shift_kerja[$a]->jam_pulang);
										  $shift  = $shift_kerja[$a]->shift;
										  $name  = $shift_kerja[$a]->name;
										  $keterangan  = $shift_kerja[$a]->keterangan;
										  
											echo '<option value="'.$shift.'">Shift '.$shift.' - '.$name.'</option>';
									  }
									?>
                                
                                         
                                     
								</select>
                                
                                <span id="loader<?php echo $h;?>" style="display:none"><i class="fa fa-spinner fa-spin" style="font-size:14px"></i>saving..</span>
                                
                              </td>
                              
                              <?php } ?>
                            </tr>
                         
                         </thead>
                       </table>
                           <div class="cleaner"></div>
                          <p>&nbsp;</p>
                               
                                           
                                   
                                    
                                    
   	  </div>                               
                                    
   </div>
  
 
 <p>&nbsp;</p>
 <script type="text/javascript">
   id = 0;
   id_pegawai = '<?php echo $id_pegawai;?>';
   bulan = '<?php echo $bulan;?>';
   tahun = '<?php echo $tahun;?>';
   
   
    $(document).ready(function(e) {
       
	    $(".shifter").dblclick(function() {
           id = $(this).attr("alt");
		    $("#shifter"+id).hide();
		    $("#pilih"+id).show();
    	});
		
		
		$(".jadwal_shift").change(function() {
            var jadwal = $(this).val();
			$("#loader"+id).show();
			
				 $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>shift/insert_jadwal_shit",
					 data:"id_pegawai="+id_pegawai+"&jadwal="+jadwal+"&tgl="+id+"&bulan="+bulan+"&tahun="+tahun,
					 success: function(msg){
						 location.reload();
					 }
				  });
		
			
        });
		
    });
 </script>
</body>
</html>
