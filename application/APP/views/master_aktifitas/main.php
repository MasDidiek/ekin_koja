<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<style>
 .bg-modal
 {
	 background:rgba(0,0,0,0.5);
	 left:0;
	 top:0;
	 position:fixed;
	 height:100%;
	 width:100%;
	 display:none;
 }
 .loader
 {
	 background:#FFFFFF;
	 width:300px;
	 height:150px;
	 margin:20% auto;
	 border-radius:5px;
	 text-align:center;
	 font-size:18px;
 }
 .btn-nilai
 {
	 /* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#93cede+0,75bdd1+41,49a5bf+100;Blue+3D+%235 */
	background: #93cede; /* Old browsers */
	background: -moz-linear-gradient(top, #93cede 0%, #75bdd1 41%, #49a5bf 100%); /* FF3.6-15 */
	background: -webkit-linear-gradient(top, #93cede 0%,#75bdd1 41%,#49a5bf 100%); /* Chrome10-25,Safari5.1-6 */
	background: linear-gradient(to bottom, #93cede 0%,#75bdd1 41%,#49a5bf 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#93cede', endColorstr='#49a5bf',GradientType=0 ); /* IE6-9 */
	 color:#FFFFFF;
	 padding:5px 8px;
	 font-size:12px;
	 border-radius:3px;
 }
 .btn-nilai:hover, .btn-capaian:hover, .btn-absensi:hover
 {
	 background:#1E1E1E;
 }
 
 .btn-capaian
 {
	/* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#a9db80+0,96c56f+100;Green+3D+%232 */
		background: #a9db80; /* Old browsers */
		background: -moz-linear-gradient(top, #a9db80 0%, #96c56f 100%); /* FF3.6-15 */
		background: -webkit-linear-gradient(top, #a9db80 0%,#96c56f 100%); /* Chrome10-25,Safari5.1-6 */
		background: linear-gradient(to bottom, #a9db80 0%,#96c56f 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
		filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#a9db80', endColorstr='#96c56f',GradientType=0 ); /* IE6-9 */
	 color:#FFFFFF;
	 padding:5px 8px;
	 font-size:12px;
	 border-radius:3px;
	 margin-left:5px;
 }
 .btn-absensi
 {
	 background:#444;
	 color:#FFFFFF;
	 padding:3px 5px;
	 font-size:12px;
 }
 .pagination
 {
	 margin:20px 0;
	 text-align:right;
 }
 .pagination a
 {
	
	 border:1px solid #999; 
	 margin:0 1px;
	 padding:8px 12px;
	 display:inline-block;
	 text-decoration:none;
	 color:#666;
	 font-size:12px;
	 border-radius:3px;
	 /* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#ffffff+0,f6f6f6+95 */
background: #ffffff; /* Old browsers */
background: -moz-linear-gradient(top, #ffffff 0%, #f6f6f6 95%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, #ffffff 0%,#f6f6f6 95%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, #ffffff 0%,#f6f6f6 95%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#f6f6f6',GradientType=0 ); /* IE6-9 */
 }
 
  .current
 {
	 /* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#93cede+0,75bdd1+41,49a5bf+100;Blue+3D+%235 */
	background: #1C81A0 !important; /* Old browsers */
	color:#FFF !important; 

 }
 
 .pagination a:hover
 {
	 /* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#93cede+0,75bdd1+41,49a5bf+100;Blue+3D+%235 */
background: #93cede; /* Old browsers */
background: -moz-linear-gradient(top, #93cede 0%, #75bdd1 41%, #49a5bf 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, #93cede 0%,#75bdd1 41%,#49a5bf 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, #93cede 0%,#75bdd1 41%,#49a5bf 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#93cede', endColorstr='#49a5bf',GradientType=0 ); /* IE6-9 */
 }
 
 
 .form-content
 {
	 width:500px;
	 height:300px;
	 margin:10% auto;
	 background:#FFF;
	 border:1px solid #CCC;
	 border-radius:3px;
 }
 .header-modal
 {
	 font-size:18px;
	 padding:15px 20px;
	 border-bottom:1px solid #CCC;
	 font-weight:bold;
	 background:#F8F8F8;
 }
 
 .form-action
 {
	 padding:25px;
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

        <div class="bg-modal">
          		<div class="form-content">
                	<div class="header-modal">Input Aktifitas Baru </div>
                	<form method="post" action="<?php echo  base_url();?>master_aktifitas/insert_new_aktifitas" class="form-action">
                        Nama Aktifitas :<br>
                       <input type="text" name="nama_aktifitas" class="form-control" style="width:95%" required>
                       <br>
                       
                        Waktu Efektif :<br>
                       <input type="text" name="waktu_efektif" class="form-control" value="30"  style="width:20%">
                       <br><br>
                       <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                       <button type="button" name="close" class="btn btn-danger">Tutup</button>
                     
                    </form>
                </div>
        
        </div><!--modal-->

    <div class="header-content">
  		Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
 
  <h3>Penilaian Kinerja </h3>
  <hr style="background:#DDD; border:none; height:1px">
 <?php
 
 $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');
		  $id_validator_session	= $this->session->userdata('id_validator_session');
		  $usergroup = $this->session->userdata('usergroup');
		  
		  
		  if($bulan=='')
		  {
		
			  $tahun = date('Y');
			  $bulan = date('m');
		  }
		  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
	

 ?>
  		
       <p>&nbsp;</p>
       
       
        
        
        <strong style="font-size:12px"> Filter : </strong>
           <input type="text" id="search_aktifitas" name="keyword" class="form-control" style="width:200px" placeholder="search aktifitas...">
           
           <button type="button" class="btn btn-info" style="float:right"><i class="fa fa-plus"></i> &nbsp;  Add New</button>
           
  						<div id="result_ajax">
                                        
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                           <tr>
                                                <th style="text-align:center">#</th>
                                                <th>Nama Aktivitas</th>
                                                <th style="text-align:center">Waktu Efektif</th>
                                               
                                                <th style="text-align:center">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            	 <?php
												   $offset = $this->uri->segment(3);
												   if($offset=='')
												   {
													   $offset = 0;
												   }
												   
												   for ($i=0; $i < count($ListAktifitas); $i++) {
													 # code...
														$id =	$ListAktifitas[$i]->id;
														$nama_kegiatan =	$ListAktifitas[$i]->nama_kegiatan;
														$waktu =	$ListAktifitas[$i]->waktu;
																
																 
													  ?>
													<tr>
                                                          <td style="text-align:center"><?php echo ($i+1+$offset );?></td>
                                                          <td style="text-align:left"><?php echo $nama_kegiatan;?></td>
                                                          <td style="text-align:center"><?php echo $waktu;?></td>
                                                           <td style="text-align:center">
                                                         	   <a href="<?php echo EKIN;?>penilaian/aktivitas/<?php echo $id;?>/<?=$bulan;?>/<?=$tahun;?>" class="btn-nilai">Edit </a> 
                                                               
                                                           </td>
													</tr>
											 <?php } ?>
                                            </tbody>
                                        </table>
                                        
                                    
                                    
                                          <div class="pagination">
                                             <?php  echo $this->pagination->create_links(); ?>
                                          </div>
                          		     </div>  <!--ajax result-->
 			 </div>
             
             <p>&nbsp;</p>
  
 
</div>


<script>

   $(document).ready(function(e) {

		$(".btn-info").click(function(){
			$(".bg-modal").show();
		});
		
		
		$(".btn-danger").click(function(){
			$(".bg-modal").fadeOut();
		});
		
		
		
	   $("#search_aktifitas").keydown(function(){
			
			var keyword = $(this).val();
			
			$.ajax({
				
				type:"POST",
				dataType:"html",
				url:"<?php echo base_url();?>master_aktifitas/ajaxSearchAktiftias",
				data:"keyword="+keyword,
				success:function(msg){
				   $("#result_ajax").html(msg);
				}
				
			});
			
		});
		
		
		
		
		
    
	});

</script>

</body>
</html>
