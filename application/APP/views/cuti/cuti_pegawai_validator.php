<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('master/meta'); ?>
<style>
#example tr td, th
{
	padding:10px 14px !important;
	font-size:14px;
	background:#FFF !important;
}

.cleaner{
	clear:both;
}

#example tr td a
{
	color:#1581B5;
}

.badge
{
	border-radius:5px;
	padding:3px 5px;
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
 
      <?php  $this->load->view('master/new_menu');?>
      
      <?php
					$id_validator_session = $this->session->userdata('id_user');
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
                        <h2>Cuti Pegawai</h2>
                        <p class="mb-md-0">Your analytics dashboard template.</p>
                    </div>
                    <div class="d-flex">
                        <i class="mdi mdi-home text-muted hover-cursor"></i>
                        <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                        <p class="text-primary mb-0 hover-cursor">Cuti Pegawai</p>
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
                  				   
                           
                    <br>  
                    <table id="example" class="display nowrap table-hover" style="width:100%">
                      <thead>
                            <tr>
                                  <th>No</th>
                                  <th>Nama</th>    
                                  <th>Jabatan</th>    
                                  <th>Sisa Cuti</th>
                                  <th>Cuti Tahunan</th>
                                  <th>Cuti Alasan Penting</th>
                                  <th>Cuti Bersama</th>
                                  <th>Total</th>
                                
                            </tr>
                          </thead>
                          <tbody>
                       		 <?php
							
                      
                              for ($i=0; $i < count($data_pegawai); $i++) {
                            
                                $id_pegawai = $data_pegawai[$i]->id_pegawai;
                                $nama 		= $data_pegawai[$i]->nama;
                                $nip 		= $data_pegawai[$i]->nip;	
                                $jabatan 		= $data_pegawai[$i]->jabatan;
                                
                                $newName 	= upperCase($nama);
                                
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
                                  <form method="post" name="edit_cuti" action="'.base_url().'cuti/edit_proses_data_cuti/'.$id_pegawai.'">
                                      <input type="hidden" name="id_pegawai[]" value="'.$id_pegawai.'">
                                      <td  align="center">'.($i+1).'</td>
                                      <td style="text-align:left"><a href="'.base_url().'cuti/detail_cuti_pegawai/'.$id_pegawai.'" class="text-blue" id="'.$id_pegawai.'">'.$newName.'</a></td>
                                      <td style="text-align:left">'.$jabatan.'</td>
                                      <td align="center">'.$sisa_cuti.'</td>
                                      <td align="center">'.$cuti_tah.'</td>
                                      <td align="center">'.$cap.'</td>
                                      <td align="center">'.$cuti_bersama.'</td>
                                      <td align="center">'.$total.'</td>
                                     
                                      </form>
                                  </tr> ';
                                
                              }
                              
                              
                          ?>
                    
                      </tbody>
                    </table>


                 
               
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
 
  <!-- plugins:js -->
  <script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
 
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  
 
 <script>
 $(document).ready(function() {
    $('#example').DataTable( {
        "scrollX": true,
		 "pageLength": 25
    } );
} );
 </script>

</body>
</html>
