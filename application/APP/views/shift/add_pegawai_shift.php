<!DOCTYPE html>
<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- Remember to include jQuery :) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>

<!-- jQuery Modal -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/jquery.modal.min.css" />
 

<style>
 table tr td
 {
	 text-align:center !important;
 }
 .update-data
 {
	 width:500px;
	 height:30px;
	 padding:10px;
	 text-align:center;
	 background:#FDFAE6;
	 color:#6C4C23;
	 position:absolute;
	 left:30%;
	 border:1px solid #D0A362;
	 display:none;
 }
  .success-update-data
 {
		background:#EEFDF0;
		color:#25631D;
		border:1px solid #5EAF6A;
		height:60px;
		padding:10px;
 }
 
 .btn-default
{
	padding:8px 10px;
	font-size:12px;
	background:#388C71;
	color:#FFF;
	cursor:pointer;
}

.list_pegawai
 {
	 width: 400px;
	 height:auto;
	 background:#FCFBE5;
	 position:absolute;
	 margin-top:-10px;
	 border-left:1px solid #EFDECB;
	 border-bottom:1px solid #EFDECB;
	 border-right:1px solid #EFDECB;
	 padding:8px;
	 display:none;
	 text-align:left;
 }
 
 .pilih
 {
	 display:block;
	 cursor:pointer;
	 font-size:14px;
	 color:#8F5E0F;
	 padding-bottom:5px;
 }
.btn-default:hover
{
	background:#0B5538;
}
 
</style>

<script>
    $(document).ready(function(e) {
      
	    $(".btn-warning").click(function() {
             $(this).html('<i class="fa fa-spinner fa-spin"></i> loading');
        });	
		
		
		
		 <?php
		     $update_absen       = $this->session->userdata('update_absen');
			if($update_absen==true){?>
			  
			//  alert("test");
				$(".update-data").show();
				$.ajax({
					
					type:"POST",
					dataType:"html",
					url:"<?php echo base_url();?>absensi/update_data_my_absensi",
					data:"",
					success:function(msg){
					  //$("#ajaxdetail").html(msg);
					  $(".update-data").addClass("success-update-data");
					  $(".update-data").html(msg);
					}
					
				});
			
			<?php } ?>
		
	});
</script>
</head>
<body>

<div class="menu-mobile">
  	   <i class="fa fa-bars"  style="color:#FFF; "></i> &nbsp; <small>Menu</small>
</div>
  
  
 
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
				  $id_pegawai = $this->uri->segment(3);
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			 = $profilePegawai[0]->photo;
					$nama_jabatan 	  = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>


              
<div class="sidebar">
	
    <div class="logo">eKinerja</div>
          
     
		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">


  <div class="header-content">
  	 <span>Ekinerja Puskesmas Kecamatan Cilincing</span>
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
  
      <h4>Lihat Absensi</h4>
      <hr style="background:#DDD; border:none; height:1px">
        <?php
     
     
			$id_validator_session	= $this->session->userdata('id_validator_session');
			
			
			$tahun = $this->session->userdata('periode_tahun');
			$bulan = $this->session->userdata('periode_bulan');
			if($bulan=='')
			{
				// print_array($data_pegawai);
				$tahun = date('Y');
				$bulan = date('m');
			}
			$arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
			
			$date = $tahun.'-'.$bulan.'-01';
			 
			$jmlh_hari = date('t', strtotime($date)); 

			$jns_pelayanan   =  $this->uri->segment(3);
			$id_puskesmas   =  $this->uri->segment(4);
            
         ?>
 				
                <div 
                            
                      <div class="cleaner"></div>
                                <br>  
                   
                 <form method="post" name="edit_shift" action="<?php echo base_url();?>shift/save_process_shift/<?php echo $jns_pelayanan.'/'.$id_puskesmas;?>">
               		  <p>
                        
                         <a href="<?php echo base_url();?>absensi/shift_kerja"  class="btn btn-danger">Batal</a>  
                          <button type="submit" class="btn btn-success">Simpan</button>  
                       </p>
                       
                  
                  <div style="width:500px">
                  
                      <label>Nama</label>
                    
                      	<input type="text" name="nama_pegawai" id="nama_pegawai" autocomplete="off"  class="form-control" placeholder="cari nama" required>
                        <div class="list_pegawai"></div>
                     <input type="hidden" name="id_pegawai" id="id_pegawai" value="">
                  </div>
                 
                 
                       
                  <table style="width:400px">
                       <thead>
                         <tr>
                                <th width="50">Tgl</th>
                                <th>Hari</th>
                                <th width="150">Shift</th>
                               
                         </tr>
                      </thead>
                      <tbody>
                            <?php
								 for($a=0; $a < $jmlh_hari; $a++)
								 {
									 $h = $a+1;
									
									 $tgl_kerja = $tahun.'-'.$bulan.'-'.$h;
									 $hari      = format_hari($tgl_kerja);
									  
									  
									  if($hari=='Sabtu' || $hari=='Minggu')
									  {
										  $classHari = 'w3-text-red';
									  }else{
										  $classHari = 'w3-text-black';
									  }
									  
									 
									   echo '
									   <tr>
									   		<input type="hidden" name="tgl[]" value="'.$h.'">
											<td> '.$h.'</td>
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
													  
													  echo '<option value="'.$shift.'_'.$name.'" '.$sel.'>'.$name.'</option>';
												  }
												
                                         
                                     
										echo '</select>
											
											
											</td>
											
									</tr>';
											
										
									  
								}
							
							?>
                          </tbody>
                       
                        </table>
                        
                          	<p>
                     
                                 <a href="<?php echo base_url();?>absensi/shift_kerja"  class="btn btn-danger">Batal</a>  
                                 <button type="submit" class="btn btn-success">Simpan</button>  
                            </p>
                       </form>                  
               		<!--'.$keteranganMasuk.' '.$btn_delete_dl.'	-->
                     
                </div>  <!--ajax result-->
 	</div>
 
 	<p>&nbsp;</p>
  
 
</div>
<script>

 $(document).ready(function(e) {
		
	   $("#nama_pegawai").keydown(function(){
			$(".list_pegawai").show();
			var keyword = $(this).val();
			
			$.ajax({
				
				type:"POST",
				dataType:"html",
				url:"<?php echo base_url();?>shift/ajaxSearchPegawai",
				data:"keyword="+keyword,
				success:function(msg){
				   $(".list_pegawai").html(msg);
				}
				
			});
			
		});
		
		
		
		$(".pilih").change(function(){
			
			var id_pegawai = $(this).val();
			$(".list_pegawai").hide();
			
		});
	});
</script>

</body>
</html>



