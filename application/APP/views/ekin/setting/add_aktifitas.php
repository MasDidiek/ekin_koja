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
                            <h2>ADD AKTIFITAS</h2>
								
                        </div>
                        <div class="body">
                         
                         <div style="width:500px;">
                                <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>setting_aktifitas/insert_kegiatan">
                                <p>
                                        <div class="form-group">
                                             <label>Nama Aktifitas</label>
                                             <div class="form-line">
                                                     <input type="text" name="nama"  class="form-control" required id="nama_kegiatan">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                             <label>Satuan</label>
                                             <div class="form-line">
                                                     <input type="text" name="satuan"  class="form-control" required id="satuan">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                             <label>Waktu (<small>menit</small>)</label>
                                                <div class="form-line">
                                             <input type="text" name="waktu" class="form-control" style="width:80px" value="0" id="waktu">
                                             </div>
                                        </div>
                                                 <button type="submit" class="btn btn-success waves-effect" id="simpan" style="margin-right:10px">SIMPAN</button>
                                       <a href="<?php echo EKIN;?>setting_aktifitas/index"  class="btn btn-danger">Batal</a>
                                </p>
                                </div>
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
