<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
	
    <?php 
	 $asset_css = base_url().'assets2/css/';
	 $asset_js = base_url().'assets2/js/';
	 $asset_img = base_url().'assets2/img/';
	?>
    <link href="<?php echo $asset_css;?>bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url();?>assets2/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo $asset_css;?>plugins/iCheck/custom.css" rel="stylesheet">
    <link href="<?php echo $asset_css;?>animate.css" rel="stylesheet">
    <link href="<?php echo $asset_css;?>style.css" rel="stylesheet">
    
    

</head>

<body>




    <div id="wrapper">

   

		<?php 
 			$this->load->view('master/sidemenu');
		 
			$tahun 			= $this->session->userdata('periode_tahun');
			$bulan 			= $this->session->userdata('periode_bulan');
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
			   $image = '<img src="'.base_url().'uploads/photo/'.$photo.'" alt="image" class="img-fluid" >';
		   }else{
			   $image = '<img src="'.base_url().'uploads/photo/dummy.jpg" alt="image" class="img-fluid" >';
		   }
		   

			if($bulan=='')

			{

				$tahun = date('Y');

				$bulan = date('m')-1;

			}

		    $date = $bulan.'-'.$tahun;

			$bln = str_replace("0", "", $bulan);

			
			 $arrayBulan =array_bulan();

		 ?>
        
         
        <div id="page-wrapper" class="gray-bg">
        <div class="row border-bottom">
        <nav class="navbar navbar-static-top" role="navigation" style="margin-bottom: 0">
        <div class="navbar-header">
            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
            <form role="search" class="navbar-form-custom" action="search_results.html">
                <div class="form-group">
                    <input type="text" placeholder="Search for something..." class="form-control" name="top-search" id="top-search">
                </div>
            </form>
        </div>
          
        </nav>
        </div>
        
        <p>
         <a href="<?php echo EKIN;?>pegawai/index" class="btn btn-danger"> Kembali</a>
        </p>
         <div class="wrapper wrapper-content">
          <div class="wrapper wrapper-content">
            <div class="row animated fadeInRight">
                <div class="col-md-4">
                    <div class="ibox ">
                        <div class="ibox-title">
                            <h5>Profile Detail</h5>
                        </div>
                        <div>
                            <div class="ibox-content no-padding border-left-right">
                              
                                <?php echo $image;?>
                            </div>
                            <div class="ibox-content profile-content">
                                <h4><strong><?php echo $nama;?></strong></h4>
                                <p> <?php echo $NIP;?></p>
                                 <h3>
                                   <?php echo $nama_jabatan;?>
                                </h3>
                                <h5>
                                   <?php echo $puskesmas;?><br>
                                 
                                </h5>
                                  <i>Join at : <?php echo format_semi($tgl_masuk);?></i> - as  pegawai <?php if($status_pegawai==1){echo 'PNS';}else{echo 'Kontrak';};?>
                                
                                 <p>&nbsp;</p>
                                <div style="font-size:12px;">
                                 TTL  &nbsp; &nbsp; : <span style="float:right"><?php echo $kota_lahir;?>, <?php echo  format_view($tgl_lahir);?></span><br>
                                 Jenis Kelamin &nbsp; &nbsp; : <span style="float:right"><?php if($jns_kel==1){echo 'Laki-laki';}else{echo 'Perempuan';};?></span><br>
                                 Alamat &nbsp; &nbsp; : <span style="float:right"><?php echo $alamat;?></span><br>
                                 Status&nbsp; &nbsp;  :  <span style="float:right"><?php 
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
										 ?></span><br>
                                 No telepon &nbsp; &nbsp; : <span style="float:right"><?php echo $no_hp;?></span><br>
                                 Pendidikan &nbsp; &nbsp; : <span style="float:right"><?php echo $pendidikan;?></span><br>
                                 No KTP / No NPWP&nbsp; &nbsp;  : <span style="float:right"><?php echo $no_ktp;?> /   <?php echo $npwp;?></span><br>
                                
                                  
                                
                                </div>
                              
                                
                                <p>&nbsp;</p>
                                <div class="user-button">
                                    <div class="row">
                                      
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-default btn-sm btn-block" onClick="change_image()"><i class="fa fa-image"></i> Ganti Photo</button>
                                        </div>
                                          <div class="col-md-6">
                                            <button type="button" class="btn btn-primary btn-sm btn-block" onClick="edit_profile(<?php echo $id_pegawai;?>)"><i class="fa fa-pencil"></i> Edit Profile</button>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                  
                                 <div class="upload-photo" style="display:none">
                                    <div class="alert alert-danger">
                                      Ukuran photo maksimum. <br><strong>Width : 700px, height : 1000px, Ukuran File : 1 MB</strong>
                                      
                                    </div>
                                
                                    <form method="post" name="uploadphoto" action="<?php echo EKIN;?>Master/change_photo/<?php echo $id_pegawai.'/'.$urlNama;?>" enctype="multipart/form-data">
                                      <input type="file" name="imageupload"> <br>  <p>&nbsp;</p>
                                      <button type="submit" name="save_image" class="btn btn-success btn-sm">Simpan</button>
                                       <a href="#" class="btn btn-danger btn-sm" onClick="change_image()">Batal</a>
                                    </form>
                                </div>
                                
                                
                            </div>
                            
                            
                    </div>
                </div>
                    </div>
                <div class="col-md-8">
                    <div class="ibox profile_edit">
                        <div class="ibox-title">
                            <h5>Last Activites</h5>
                           
                        </div>
                        <div class="ibox-content">

                            <div>
                                <div class="feed-activity-list">
									<?php
									 for($a=0; $a <  count($datalist); $a++){
										 
										$tgl2 = $datalist[$a]->tgl;
										$id = $datalist[$a]->id;
										$jam_mulai = $datalist[$a]->jam_mulai;
										$jam_selesai = $datalist[$a]->jam_selesai;
										$volume = $datalist[$a]->volume;
										$ket = $datalist[$a]->ket;
										$status = $datalist[$a]->status;
										$nama_kegiatan = $datalist[$a]->nama_kegiatan;
										$waktu = $datalist[$a]->waktu;
										
										$jns_kegiatan = $datalist[$a]->jns_kegiatan;
										
										
										
										$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');
										
										if($status==0)
										{
											$flag = '<div class="label label-warning" style="width:100px;" id="status_valid_'.$id.'">Belum Divalidasi</div>';
										}elseif($status==1){
											$flag = '<div class="label label-primary"  style="width:100px;" id="status_valid_'.$id.'">Disetujui</div>';
										}else{
											$flag = '<div class="label label-danger"  style="width:100px;" id="status_valid_'.$id.'">Ditolak</div>';
										}
										
										
									?>
                                        <div class="feed-element">
                                           
                                            <div class="media-body ">
                                                <small class="float-right"><?php echo $waktu;?> menit <br> x <?php echo $volume ;?></small>
                                                <strong><?php echo $jns;?></strong> &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;  <?php echo $nama_kegiatan;?> <strong> <br>
                                                <small><?php echo $ket;?></small> <br>
                                                <small class="text-muted"><?php echo format_semi($tgl2);?>,  <?php echo date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai));?></small><br>
                                                
                                                <?php echo $flag;?>
                                            </div>
                                        </div>
                                        
                                        <?php } ?>
                                    </div>

									
                                <button class="btn btn-primary btn-block m"><i class="fa fa-arrow-down"></i> Show More</button>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        
        

    <!-- Mainly scripts -->
    <script src="<?php echo $asset_js;?>jquery-3.1.1.min.js"></script>
    <script src="<?php echo $asset_js;?>popper.min.js"></script>
    <script src="<?php echo $asset_js;?>bootstrap.js"></script>
    <script src="<?php echo $asset_js;?>plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="<?php echo $asset_js;?>plugins/slimscroll/jquery.slimscroll.min.js"></script>

	  <script src="<?php echo $asset_js;?>plugins/iCheck/icheck.min.js"></script>
      
        <script src="<?php echo $asset_js;?>plugins/jquery-ui/jquery-ui.min.js"></script>
     <!-- Custom and plugin javascript -->
    <script src="<?php echo $asset_js;?>inspinia.js"></script>
    <script src="<?php echo $asset_js;?>plugins/pace/pace.min.js"></script>
  
  
    
 <script>
   function change_image()
   {
	 	 $(".header-name").toggle(); 
         $(".upload-photo").toggle(); 
		 
		 $(".btn-default").toggle(); 
             	
   }
   
    function edit_profile(id_pegawai)
   {
  
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/edit_pegawai',
                     data: "id_pegawai="+id_pegawai,
                     success: function(msg) {
						  $(".profile_edit").html(msg);
                  
                     }
                 })
                 return false;
   }
           
 
 </script>

</body>

</html>
