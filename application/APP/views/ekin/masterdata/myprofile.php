<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<?php  $err= $this->uri->segment(3);?>
<style>
 @font-face {
				 font-family: 'Opensans';
				 src: url(<?php echo base_url();?>assets/fonts/OpenSans-Regular.ttf);
				 font-weight: normal;
				 font-style: normal;
		}
       .error
	   {
		   background:#E71212;
		   color:#FFF;
		   padding:5px 10px;
	   }
	   .data
	   {
		   margin-bottom:15px;
		   border-bottom:1px solid #DDD;
		   padding-bottom:5px;
	   }
	   
	   .image-photo
	   {
		   width:95%;
		   height:230px;
		   background:#FFF;
		   padding:20px;
		   border:2px solid #CCC;
	   }
	   .photo
	   {
		   width:140px;
		   height:140px;
		   background:#FFF;
		   padding:5px;
		   float:left;
	   }
	   .photo img
	   {
		   width:120px;
		   height:140px;
	   }
	   .nama
	   {
		   font-size:24px;
		   padding:5px 0;
		   color:#333;
	   }
	   .header-name, .upload-photo
	   {
		   background:#FFF;
		   width:60%;
		   float:left;
		   margin-left:20px
	   }
	   .nip
	   {
		   font-size:14px;
		   color:#2EBFC1;
		   font-weight:bold;
	   }
</style>
<body class="theme-red">
    <!-- Page Loader -->
 <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
  <!--  <div class="overlay"></div>-->
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">E-KINERJA CILINCING</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    <li><a href="javascript:void(0);" class="js-search" data-close="true"><i class="material-icons">search</i></a></li>
                    <!-- #END# Call Search -->
                
                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <?php $this->load->view('ekin/master/left_sidebar');
	
		  
		  $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');
		  //print_array($data_pegawai);
		   $id_pegawai = $data_pegawai[0]->id_pegawai;
		   $nama = $data_pegawai[0]->nama;
		   $id_jabatan = $data_pegawai[0]->jabatan;
		   $nama_jabatan = $data_pegawai[0]->nama_jabatan;
		   $tgl_masuk = $data_pegawai[0]->tgl_masuk;
		   $status_pegawai = $data_pegawai[0]->status_pegawai;
		   $pendidikan = $data_pegawai[0]->pendidikan;
		   $status_pernikahan = $data_pegawai[0]->status_pernikahan;
		
		   $NIP = $data_pegawai[0]->nip;
		   $no_ktp = $data_pegawai[0]->no_ktp;
		   $jns_kel = $data_pegawai[0]->jns_kel;
		   $npwp = $data_pegawai[0]->npwp;
		   $no_hp = $data_pegawai[0]->no_hp;
		   $alamat = $data_pegawai[0]->alamat;
		   $photo = $data_pegawai[0]->photo;
		   
		   
		   $kota_lahir = $data_pegawai[0]->kota_lahir;
		   $tgl_lahir = $data_pegawai[0]->tgl_lahir;
		  
		   $ttl = $kota_lahir.', '.$tgl_lahir;
		   $puskesmas = $data_pegawai[0]->puskesmas;
		   
		   $urlNama = strtolower($nama);
		   $urlNama = url_title($urlNama);
		   
		   
		  // $fileImageName 	= './uploads/photo/'.$photo;
		   if ($photo <> '')
		   {
			   $image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="130">';
		   }else{
			   $image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="130">';
		   }
		 ?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
     
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>My Profile</h2>
                       </div>
                       
                       <br>
                       
                        <div class="cleaner"></div>
                        <br><br>
                        
                        	<div class="body">
                            
                            
                            
                            
                            
                            
                            
                            
                                <div class="image-photo">
                                <div class="photo">
                                  <?php echo $image;?>
                                   <br> <br>
                                   <a href="#" class="btn btn-primary btn-sm" onClick="change_image()">Ganti photo</a>
                                </div>
                                
                                <div class="upload-photo" style="display:none">
                                    <div class="alert alert-danger">
                                      Ukuran photo maksimum. <br><strong>Width : 700px, height : 1000px, Ukuran File : 1 MB</strong>
                                      
                                    </div>
                                
                                    <form method="post" name="uploadphoto" action="<?php echo EKIN;?>Master/change_photo/<?php echo $id_pegawai.'/'.$urlNama;?>" enctype="multipart/form-data">
                                      <input type="file" name="imageupload"> <br> 
                                      <button type="submit" name="save_image" class="btn btn-success btn-sm">Simpan</button>
                                       <a href="#" class="btn btn-danger btn-sm" onClick="change_image()">Batal</a>
                                    </form>
                                </div>
                               
                                <div class="header-name">
                                    
                                          <div class="nama"><?php echo $nama;?></div>
                                     
                                          <div class="nip"><?php echo $NIP;?></div>
                                          
                                           <div style="font-size:14px; margin-top:5px;">
                                              <div style="font-family:Opensans">
                                                <?php echo date('d F Y', strtotime($tgl_masuk));?><br>
                                               
                                                <em><?php echo $nama_jabatan;?></em> - <strong><?php echo $puskesmas;?></strong>
                                               </div>
                                           </div>
                                          <br>  
                                         <a href="<?php echo EKIN;?>master/edit_myprofile" class="btn btn-success btn-sm">Ubah Profile</a>
                                         <a href="<?php echo EKIN;?>master/edit_password" class="btn btn-warning btn-sm">Ubah Password</a>
                                </div>
                                
                                
                              </div>
                              
                              
                              
                            <div style="line-height:13px; width:45%;  float:left; font-size:14px; color:#666; height:auto;"> 
                             
                              <br>
                                 <label>Status Kepegawaian</label>
                                <div class="data">  <?php if($status_pegawai==1){echo 'PNS';}else{echo 'Kontrak';};?></div>
                              
                                 <label>Rumpun Kerja</label>
                                <div class="data"> 
                                 <?php 
                                   if($data_pegawai[0]->rumpun==1)
                                   {
                                       echo 'Admen';
                                   }elseif($data_pegawai[0]->rumpun==2){
                                       echo 'UKP';
                                   }else{
                                       echo 'UKM';
                                   }
                                 ?>
                                </div>
                                 <label>Jenis Kelamin</label> 
                                <div class="data"> <?php if($jns_kel==1){echo 'Laki-laki';}else{echo 'Perempuan';};?></div>
                                 <label>Tempat Tanggal Lahir</label>
                                 <div class="data"> <?php echo $ttl;?></div>
                                 <label>Status</label>
                                <div class="data">  
                                 <?php 
                                   if($status_pernikahan==1)
                                   {
                                       echo 'Lajang';
                                   }elseif($status_pernikahan==2){
                                       echo 'Menikah';
                                   }elseif($status_pernikahan==3){
                                       echo 'Duda';
                                   }else{
                                       echo 'Janda';
                                   }
                                 ?>
                                </div>
                            </div>
                             <div style="line-height:13px; width:45%; padding-top:45px; margin-left:20px; float:left; font-size:14px; color:#666; height:auto;"> 
                                
                                <br><br>
                                
                                
                                
                                 <label>Alamat</label>
                                <div class="data">  <?php echo $alamat;?></div>
                                 <label>No telepon</label>
                                <div class="data">  <?php echo $no_hp;?></div>
                                 <label>Pendidikan</label>
                                <div class="data">  <?php echo $pendidikan;?></div>
                                 <label>No KTP / No NPWP</label>
                                <div class="data">  <?php echo $no_ktp;?> /   <?php echo $npwp;?></div>
                            </div>
                            
                            <div style="clear:both"></div>
                            
                             
                            </div>
                        
                        
                     </div>
                                        
                        
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
             
                </div>
            </div>
                
            </div>
        </div>
    </section>
    
<?php $this->load->view('ekin/master/footer');?>
   
 <script>
   function change_image()
   {
	 	 $(".header-name").toggle(); 
         $(".upload-photo").toggle(); 
		 
		 $(".btn-primary").toggle(); 
             	
   }
 
 </script>
 		
</body>
</html>
