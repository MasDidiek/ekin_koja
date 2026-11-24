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

<div class="menu-mobile">
  	   <i class="fa fa-bars"  style="color:#FFF; "></i> &nbsp; <small>Menu</small>
</div>


<style>
.input
{
	padding:7px;
	width:250px;
	border:1px solid #AAA;
}
.upload-photo
{
	border:1px solid #CCC;
	width:500px;
	float:left;
	margin-right:10px;
	padding:20px;
	font-size:14px;
}
.info-upload
{
	margin-bottom:10px;
	background:#E4F2FF;
	color:#175084;
	padding:10px;
	font-size:14px;
	border-radius:2px;
	border:1px solid #8FCCE9;
}

.alert-success
{
	font-size:12px;
	background:#E4FFDF;
}
.photo-exist
{
	border:1px solid #CCC;
	width:200px;
	height:250px;
	padding:5px;
	float:left;
}
</style>
<script>

   $(document).ready(function(e) {

		$(".btn-info").click(function(){
			$(this).hide();
			$(".loader").show();
			
			
		});
		
		
	});

</script>

<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				//print_array($this->session->userdata);
				$nip = $this->session->userdata('nip');
				$nama = $this->session->userdata('nama');
				$usergroup = $this->session->userdata('usergroup');
				$id_pegawai = $this->session->userdata('id_user');
				$link = $this->uri->segment(1);
				$funct = $this->uri->segment(2);
				$info = $this->uri->segment(3);
				
				
				$profilePegawai     = $this->Ekin_model->getEditPegawai($id_pegawai);
				$photo 			    = $profilePegawai[0]->photo;
				
				if ($photo <> '')
				{
					$image = $photo;
				}else{
					$image = 'dummy.jpg';
				}
				
			?>
                
                
                
       

<?php $this->load->view('master/sidemenu');?>
 
</div> <!--sidebar-->


<div class="content">

  <div class="header-content">
  	 <span>Ekinerja Puskesmas Kecamatan Cilincing</span>
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong> &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
    
     
  </div><!--header-content-->
  
  
  <div class="maincontent">
   <h2>Update Photo Profile</h2>
   <hr style="border:1px solid #DDD;">

   <br> 
   			 <div class="info-upload">
               <span style="font-size:14px; font-weight:bold"> <i class="fa fa-info-circle fa-3x" aria-hidden="true"></i> Informasi untuk upload photo profile.</span><br><br> 
               
                  Ukuran photo maksimum. <br><strong>Width : 1000px, height : 1000px, Ukuran File : 1 MB</strong>
                  
                </div>
   
             <div class="upload-photo">
               
              <h4> Klik tombol browse untuk mencari photo dari komputer atau dari smartphone anda.</h4>
              
                <form method="post" name="uploadphoto" action="<?php echo EKIN;?>profile/update_photo/<?php echo $id_pegawai;?>" class="form-upload" enctype="multipart/form-data">
                  <input type="file" name="imageupload"> <br>  
                  
                  <p>
                   
					  <?php
					  
					
                       if($info=='success')
                       {
                           echo '<div class="alert alert-success">
                            <strong><i class="fa fa-check"></i> Success</strong>!!<br> Photo profile berhasil diubah.  Jika photo tidak terupdate tekan <strong>f5</strong> untuk merefresh halaman.
                           </div>';
                       }
                      ?>
                  </p>
                 
                  
                  <button type="submit" name="save_image" class="btn btn-success btn-sm">Simpan</button>
                   <a href="#" class="btn btn-danger btn-sm" onClick="change_image()">Batal</a>
                </form>
                
                
                   
            </div>
            <div class="photo-exist">
          	  <img src="<?php echo base_url();?>uploads/photo/<?php echo $image;?>">
            </div>
            
                    
                    
                    
        
  
  		</div>
        
        <div class="cleaner"></div>

     </div>
 
</div>
  
 
</div>



<script>
  $(document).ready(function(e) {
    $(".menu-mobile").click(function() {
          $(".sidebar").toggle();
    });
});
</script>
</body>
</html>
