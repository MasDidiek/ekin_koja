<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
</head>
<?php  $err= $this->uri->segment(3);?>
 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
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
  
    <?php 
	$this->load->view('ekin/master/navbar');
	$this->load->view('ekin/master/left_sidebar');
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
                            <h2>CHANGE PASSWORD</h2>
								
                        </div>
                        <div class="body">
                         
                         <div style="width:300px;">
                         
                           <form method="post" name="add_validator" action="<?php echo EKIN;?>Master/save_new_password">
                              <?php
								  $error = $this->uri->segment(3);
								  if($error=='error1')
								  {
									  echo '<div class="alert alert-danger"><strong>Error !!</strong> Password lama salah</div>';
								  }elseif($error=='error2'){
									  echo '<div class="alert alert-danger"><strong>Error !!</strong> Password tidak cocok</div>';
								  }elseif($error=='success'){
									  echo ' <div class="alert alert-success"><strong>Sukses !!</strong> Password berhasil dirubah</div>';
								  }
								 ?>
									
                                                   
                            <label>Password lama</label>
                              <div class="form-group">
                             	 <div class="form-line">
                                 <input type="password" name="password"  class="form-control" required>
                            	 </div>
                             </div>
                         <div class="form-group">
                            <label>Password Baru</label>
                            <div class="form-group">
                             	 <div class="form-line">
                           		<input type="password" name="new_password"  class="form-control" required>
                         		</div>
                         </div>
                         <div class="form-group">
                            <label>Ulangi Password Baru</label>
                            <div class="form-group">
                             	 <div class="form-line">
                            	<input type="password" name="re_password"  class="form-control" required>
                         		</div>
                         </div>
                       
        
                 		   <p>&nbsp;</p>
                      	   <a class="btn btn-danger pull-left">Batal</a> 
                     		<input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">
                           </form>
                          </div> 
                         </div> 	
                           
               
                        
                        <div class="cleaner"></div> 
                    </div>
                </div>
                <!-- #END# Task Info -->
             
            </div>
        </div>
    </section>
<?php $this->load->view('ekin/master/footer');?>
  
</body>
</html>
