<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('master/meta'); ?>
  
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
          <a class="navbar-brand brand-logo" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/new_logo.PNG" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-sort-variant"></span>
          </button>
        </div>  
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-4 w-100">
          <li class="nav-item nav-search d-none d-lg-block w-100">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="search">
                  <i class="mdi mdi-magnify"></i>
                </span>
              </div>
              <input type="text" class="form-control" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <?php
            $this->load->view('master/top_profile');
        ?>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
 
      <?php  
	  		$this->load->view('master/new_menu');
       
			
			$url_nama   = $this->uri->segment(4);
         $usergroup = $this->session->userdata('usergroup');
         $id_validator = $this->uri->segment(3);
			
	?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Validator</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Capaian Kinerja Pegawai</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                </div>
              </div>
            </div>
          </div>
		  

          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title">Validator</p>
				        <div class="col-md-12">  
                                                
                    <form method="post" name="hapus" action="<?php echo base_url();?>validator/simpan_bawahan/<?php echo $id_validator;?>">
                     
                        <a href="<?php echo base_url();?>validator/list_bawahan/<?php echo $id_validator;?>" class="btn btn-danger btn-sm "> Kembali</a>
                        
                        <button type="submit" name="hapus" class="btn btn-success btn-sm" style="margin-left:5px;">Simpan</button>
                       
 
                        <br><br>
                           <table class="table table-bordered table-striped">
                              <thead>
                                 <tr>
                                    <th>No</th>
                                    <th>NIP</th>
                                    <th style="text-align:left">Nama</th>
                                   
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    for ($i=0; $i < count($data_pegawai); $i++) {
                                       # code...
                                          $id_pegawai 	= $data_pegawai[$i]->id_pegawai;
                                          $nama 		    = $data_pegawai[$i]->nama;
                                          $nip 			= $data_pegawai[$i]->nip;
                                         
                                    
                                    echo '
                                       <tr>
                                          <td style="text-align:center">'.($i+1).'</td>
                                       
                                          <td style="text-align:center">'.$nip.'</td>
                                          <td><a href="'.base_url().'pegawai/detail/'.$id_pegawai.'">'.$nama.'</a> <input type="checkbox" name="check[]" value="'.$id_pegawai.'" style="float:right"> </td>
                          
                                          
                                       </tr>	';
                                    
                                 }
                                 ?>                    
                           
                              </tbody>
                            </table>

                         </form>
                     </div>

                  <div id="cash-deposits-chart-legend" class="d-flex justify-content-center pt-3"></div>
                  <canvas id="cash-deposits-chart"></canvas>
                </div>
              </div>
            </div>
        
          </div>
        
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2018 <a href="https://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

</body>
</html>
