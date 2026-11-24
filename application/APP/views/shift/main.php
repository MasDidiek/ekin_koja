<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Ekinerja Cilincing</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>materialdesignicons.min.css">
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>dataTables.bootstrap4.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <style>
	table tr td, th
	{
		font-family:'Source Sans Pro', sans-serif;
		font-size:13px;
		border:1px solid #DDD !important;
		text-align:center !important;
		padding:8px 5px !important;
	}
	
	.table thead th {
		border-top: 0;
		border-bottom-width: 1px;
		font-weight: bold;
		font-size: 1rem;
	}
   
</style>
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
			$id_pegawai = $this->session->userdata('id_user');
			$usergroup = $this->session->userdata('usergroup');
			$tahun 		= $this->session->userdata('periode_tahun');
			$bulan 		= $this->session->userdata('periode_bulan');
			
					
			?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Petugas 24 Jam</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Petugas 24 Jam</p>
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
                  <p class="card-title">Petugas 24 Jam</p>
                       <a href="<?php echo base_url();?>shift/add_petugas" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Tambah Petugas 24 Jam</a>
                    <a  class="btn btn-warning pull-right btn modal-trigger" href="#modal1"  style="margin-right:5px"><i class="fa fa-clock-o"></i> Shift kerja</a>
                    
				  <table class="table table-bordered">
                       
					   <thead>
						   <tr>
                                <th>No</th>
                                
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Puskesmas</th>
                                <th>Validator</th>
                                <th>Action</th>
                           </tr>
                        
					  </thead>
					  <tbody>
								  
							<?php
                            
                            
                                   for ($i=0; $i < count($data_pegawai); $i++) {
                                     # code...
                                        $id_pegawai 	= $data_pegawai[$i]->id_pegawai;
                                        $nama 		    = $data_pegawai[$i]->nama;
                                        $nip 			= $data_pegawai[$i]->nip;
                                        $jabatan 		= $data_pegawai[$i]->jabatan;
                                        $puskesmas 		= $data_pegawai[$i]->puskesmas;
                                        $tgl_masuk	    = $data_pegawai[$i]->tgl_masuk;	
                                        $id_validator 			= $data_pegawai[$i]->id_validator;		
                                        
                                        $validator = $this->Ekin_model->getNameValidator($id_validator);
                                        
                                        echo '
                                            <tr>
                                                <td style="text-align:center">'.($i+1).'</td>
                                                <td style="text-align:left !important"><a href="'.base_url().'shift/setting_shift_kerja/'.$id_pegawai.'">'.$nama.'</a> </td>
                                                <td>'.$jabatan.'</td>
                                                <td>'.$puskesmas.'</td>
                                                <td>'.$validator.'</td>
                                                
                                                <td align="center">
                                                    <a href="'.base_url().'shift/remove/'.$id_pegawai.'" class="text-danger">Keluarkan</a>
                                                </td>
                                           </tr>
                                        
                                        ';
                                        
                                        
                                        
                                   }
                            ?>					  
						
					   </tbody>
					</table>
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
