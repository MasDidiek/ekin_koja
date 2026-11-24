<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
<script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/monthly.css">
<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/monthly.js"></script>
 
 
<script>
    $(document).ready(function(e) {
      
	   		 $("#jabatan").change(function() {
			
				var id_jabatan = $(this).val();
						$.ajax({
						
						type:"POST",
						dataType:"html",
						url:"<?php echo base_url();?>cuti/ajax_cuti_pegawai",
						data:"id_jabatan="+id_jabatan,
						success:function(msg){
						   $("#result_ajax").html(msg);
						}
						
					});
						 
			 });	
				
	 });		
  </script>      
        
 <style>
   input[type="text"]
   {
	   padding:2px; 
   }
  
   .btn-tab
   {
	   background:#EEE;
	   padding:15px 50px 15px 10px;
	   margin-right:-4px;
	   color:#333;
	   text-decoration:none;
	   font-size:14px;
	   text-align:center;
   }
   
   .tab-bar
   {
	   background:#EEE;
	   padding:15px 0;
   }
   
    .btn-tab:hover
   {
		background:#FFF;
		border-top:2px solid #22AEBF;
	
   }
   
   .active
   {
	   background:#FFF;
	  border-top:2px solid #22AEBF;
		
   }
   
</style>

</head>
<body>


<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				  //print_array($this->session->userdata);
					$nip = $this->session->userdata('nip');
					$nama = $this->session->userdata('nama');
					$usergroup = $this->session->userdata('usergroup');
					$id_user = $this->session->userdata('id_user');
					$id_jabatan   = $this->session->userdata('id_jabatan');
					
					if($id_jabatan==''){$id_jabatan=1;}
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
					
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
                
       
		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">


   	 <div class="header-content">
            Ekinerja Puskesmas Kecamatan Cilincing
        
         <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |
            &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
      </div><!--header-content-->
      
  
  <div class="maincontent">
 
  <h3>Cuti Pegawai </h3>
  <hr style="background:#DDD; border:none; height:1px">
			 <?php
             
            		 $tahun = $this->session->userdata('periode_tahun');
                      $bulan = $this->session->userdata('periode_bulan');
                      $id_validator_session	= $this->session->userdata('id_validator_session');
                      $usergroup = $this->session->userdata('usergroup');
                      
                      
                      if($bulan=='')
                      {
                          // print_array($data_pegawai);
                          $tahun = date('Y');
                          $bulan = date('m');
                      }
                      $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                      $from = $this->uri->segment(3);
                      if($from=='')
                      {
                          $offset = 0;
                      }else{
                          $offset = $from;
                      }
                      //print_array($ListJabatan);
                    
             ?>
  	
                <div class="tab-bar">
                  <a href="<?php echo  base_url();?>cuti/index" class="btn-tab"><i class="fa fa-suitcase"></i> Pengajuan Cuti</a>
                  <a href="<?php echo  base_url();?>cuti/cuti_pegawai" class="btn-tab active"><i class="fa fa-tags"></i> Data Cuti Pegawai</a>
                  <a href="<?php echo  base_url();?>cuti/calendar_cuti" class="btn-tab"><i class="fa fa-calendar"></i> Kalender Cuti</a>
                </div>
                
                <p>&nbsp;</p>
        			
                         <div id="result_ajax"> 
                          <form method="post" name="update" action="<?php echo base_url();?>cuti/update_data_cuti_process">
                            <p>
                              <a href="<?php echo  base_url();?>cuti/update_data_cuti" class="btn btn-danger"> &nbsp; kembali</a>
                              <button type="submit" name="update" class="btn btn-success">Simpan</button>
                            </p>
                           	    <table>
                                       <tr>
                                            <th>No</th>
                                            <th>NIP</th>
                                            <th>Nama</th>    
                                            <th>Sisa Cuti</th>
                                            <th>Cuti Tahunan</th>
                                            <th>Cuti Alasan Penting</th>
                                            <th>Cuti Bersama</th>
                                            <th>Total</th>
                                       
                                       </tr>
                                       
                                       <?php
                                      // print_array($data_pegawai);
                                         for($a=0; $a < count($list_pegawai); $a++)
                                         {
                                       
												 $nama = $list_pegawai[$a]->nama;
												 $nip = $list_pegawai[$a]->nip;
												 $id_pegawai = $list_pegawai[$a]->id_pegawai;
													
													
												 $cuti = $this->master_model->getMasterCutiPegawai($id_pegawai);
												 if(!empty($cuti))
												 {
													 $sisa_cuti = $cuti[0]->sisa_cuti;
													 $cuti_tah = $cuti[0]->cuti_tahunan;
													 $cuti_bersama = $cuti[0]->cuti_bersama;
													 $cap = $cuti[0]->cap;
													 $total = $cuti[0]->total;							 
												 }else{
													 
													  $sisa_cuti = '-';
													  $cuti_tah = '-';
													  $cuti_bersama = '-';
													  $cap = '-';
													  $total = '-';
												 }
												 
													
												 echo '<tr>
														  <input type="hidden" name="id_pegawai[]" value="'.$id_pegawai.'">
																
																<td  align="center">'.($a+1).'</td>
																<td  align="center">'.$nip.'</td>
																<td style="text-align:left">'.$nama.'</td>
																<td align="center"><input type="text" style="width:50px; text-align:center;" name="sisa_cuti[]" value="'.$sisa_cuti.'"></td>
																<td align="center"><input type="text" style="width:50px; text-align:center;" name="cuti_tah[]" value="'.$cuti_tah.'"></td>
																<td align="center"><input type="text" style="width:50px; text-align:center;" name="cap[]" value="'.$cap.'"></td>
																<td align="center"><input type="text" style="width:50px; text-align:center;" name="cuti_bersama[]" value="'.$cuti_bersama.'"></td>
																<td align="center">'.$total.'</td>
				
														</tr> ';
											 
										 }
									   
									   
									   ?>
                                             
                                 
                                 	</table>
                                 </form>
           				</div>
 			 </div><!--maincontent-->
             
  <p>&nbsp;</p>
  
 
</div>

</body>
</html>
