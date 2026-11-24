<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('master/meta'); ?>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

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
 
      <?php  $this->load->view('master/new_menu');?>
      
      <?php
				$id_validator_session = $this->session->userdata('id_validator_session');
				$id_validator = $this->session->userdata('id_user');
				$usergroup = $this->session->userdata('usergroup');

				
		?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Hari Kerja</h2>
                    <p class="mb-md-0">Hari Kerja.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Hari Kerja</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap"> </div>
               </div>
            </div>
          </div>



        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md" role="document">
              <div class="modal-content" id="contentdata">
         
              </div>
            </div>
        </div>

	<div class="row">
            <div class="col-lg-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Hari Kerja</h4>
                  <p class="card-description">
                    Jumlah hari kerja  <code>.perbulan</code>
                  </p>
                  
                  <button type="button" class="btn btn-primary float-right" id="add_new" data-toggle="modal" data-target="#exampleModal">
                   <i class="mdi mdi-plus"></i> Add New
                  </button>
                  <div style="clear:both"></div>
                  <br>
                  
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                                <th>No</th>
                                <th>Bulan.</th>
                                <th>Tahun</th>
                                <th>Jumlah Hari</th>
                                <th>Jam Kerja Perhari</th>
                                <th>Total Waktu</th>
                                <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                      <?php
					  
					    //print_array($data_hari_kerja);
						
						for($a=0; $a < count($data_hari_kerja); $a++){
							$id = $data_hari_kerja[$a]->id;
							$bulan = $data_hari_kerja[$a]->bulan;
							$tahun = $data_hari_kerja[$a]->tahun;
							$jumlah_hari = $data_hari_kerja[$a]->jumlah_hari;
							$jam_kerja_perhari = $data_hari_kerja[$a]->jam_kerja_perhari;
							
							$namaBulan = getBulan($bulan);
							
							$totalWaktu = $jumlah_hari*$jam_kerja_perhari;
							
							
							echo '
								<tr>
									  <td>'.($a+1).'</td>
									  <td>'.$namaBulan.'</td>
									  <td style="text-align:center">'.$tahun.'</td>
									  <td style="text-align:center">'.$jumlah_hari.'</td>
									  <td style="text-align:center">'.$jam_kerja_perhari.'</td>
									  <td style="text-align:center">'.$totalWaktu.'</td>
									  <td style="text-align:center">
									  	<button type="button" class="btn btn-success btn-sm edit" value="'.$id.'" data-toggle="modal" data-target="#exampleModal"> edit</button>
									  </td>
									</tr>
								';
						}
						
					  ?>
                        
                        
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Hari Libur</h4>
                  <p class="card-description">
                    Hari libur
                  </p>
                  
                   
                  <button type="button" class="btn btn-primary float-right" id="add_new_hari_libur" data-toggle="modal" data-target="#exampleModal">
                   <i class="mdi mdi-plus"></i> Add New
                  </button>
                  <div style="clear:both"></div>
                  <br>
                  
                  
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                           <th>No</th>
                            <th>Tgl.</th>
                            <th>Keterangan</th>
                            <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                       <?php
					  
					    //print_array($data_hari_kerja);
						
						for($c=0; $c < count($data_hari_libur); $c++){
							$id = $data_hari_libur[$c]->id;
							$tgl = $data_hari_libur[$c]->tgl;
							$keterangan = $data_hari_libur[$c]->keterangan;
				
							
							echo '
								<tr>
									  <td>'.($c+1).'</td>
									  <td>'.format_slash($tgl).'</td>
									  <td style="text-align:left">'.$keterangan.'</td>
									  <td style="text-align:center">
									  	<button type="button" class="btn btn-success btn-sm edit_hari_libur" value="'.$id.'" data-toggle="modal" data-target="#exampleModal"> edit</button>
										<a href="'.base_url().'hari_kerja/hapus_data_hari_libur/'.$id.'" class="btn btn-danger btn-sm">Hapus</a>
									  </td>
									</tr>
								';
						}
						
					  ?>
                        
                      
                      </tbody>
                    </table>
                  </div>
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

<script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
 
 $(document).ready(function() {
 
 		$("#add_new").click(function() {
			 $.ajax({
						type: "POST",
						dataType: "html",
						url: "<?php echo EKIN;?>hari_kerja/add_new_hari_kerja",
						data:"",
						success: function(msg){
							 $("#contentdata").html(msg);
						}
					});
		 });
		 
		 $("#add_new_hari_libur").click(function() {
			 $.ajax({
						type: "POST",
						dataType: "html",
						url: "<?php echo EKIN;?>hari_kerja/add_new_hari_libur",
						data:"",
						success: function(msg){
							 $("#contentdata").html(msg);
						}
					});
		 });
		 
		 
		 
		 
		 $(".edit").click(function() {
			var id = $(this).val();
			 $.ajax({
						type: "POST",
						dataType: "html",
						url: "<?php echo EKIN;?>hari_kerja/edit_hari_kerja",
						data:"id="+id,
						success: function(msg){
							 $("#contentdata").html(msg);
						}
					});
			 });
		 
		 
		 	 
		 
		 $(".edit_hari_libur").click(function() {
			var id = $(this).val();
			 $.ajax({
						type: "POST",
						dataType: "html",
						url: "<?php echo EKIN;?>hari_kerja/edit_hari_libur",
						data:"id="+id,
						success: function(msg){
							 $("#contentdata").html(msg);
						}
					});
			 });
		 
		 
		 
		 
		 
		 
		 
	 
 	
 
} );
 </script>
</body>
</html>
