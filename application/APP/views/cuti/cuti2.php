<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('master/meta'); ?>
  <style>

	.page-active
	{
		background:#25A0D4;
		color:#EFEFEF;
	}
 	
	tr td
	{
		padding:10px 8px !important;
		font-size:12px !important;
	}
	
	tr th
	{
		padding:10px 8px !important;
		font-size:12px !important;
		text-align:center;
	}
	.btn-edit
	{
		font-size:12px !important;
		padding:5px 15px;
		border-radius:2px;
		background:#FFAA30;
		color:#FFFFFF;
		border:1px solid #E7AB48;
	}
	
	.btn-edit:hover
	{
		background:#D98235;
	}
	
	
	
	.text-blue
	{
		color:#248FD3 !important;
		cursor:pointer;
	}
	
	.text-blue:hover
	{
		color:#F99617 !important;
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
					$day = date('d');
					$month =$bulan;
					$year = $tahun;
					
					$bulanNow = date('m');
					$now = date('Y-m-d');
					
					
					$tgl_dari = $year.'-'.$month.'-01';
					
					
					if($month < $bulanNow)
					{
					$day = date('t', strtotime($tgl_dari));
					// $tgl_sampai = $year.'-'.$month.'-'.$day;
					}
					
					$tgl_sampai = $year.'-'.$month.'-'.$day;
			
					$arrayBulan = array_bulan();
					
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
		  
        
      
          <!-- Modal -->
          <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">
            
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title">Edit Data Cuti</h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                
                </div>
                <div class="modal-body">
                 	<div id="data_cuti_pegawai">Disini datanya</div>
                 
                 
                 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
              </div>
              
            </div>
          </div>
          
          
           <div class="modal fade" id="myModal2" role="dialog">
            <div class="modal-dialog">
            
              <!-- Modal content-->
              <div class="modal-content" style="width:1000px; margin:0 auto">
                <div class="modal-header">
                  <h4 class="modal-title">History Cuti Pegawai</h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                
                </div>
                <div class="modal-body">
                 	<div id="history_cuti_pegawai">Disini datanya</div>
                
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
              </div>
              
            </div>
          </div>
           <!------------------------------------------------------ close Modal -------------------------->
          
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title">Cuti Pegawai</p>
				   
                    <br>        
					<table class="table table-bordered table-striped">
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
                           		<th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                       		 <?php
								$offset = $this->uri->segment(3);
								if($offset==''){$offset = 0;}
								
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
										  <input type="hidden" name="id_pegawai[]" value="'.$id_pegawai.'">
												<td  align="center">'.($i+1).'</td>
												<td style="text-align:left"><a class="text-blue" id="'.$id_pegawai.'" data-target="#myModal2" data-toggle="modal">'.$newName.'</a></td>
												<td style="text-align:left">'.$jabatan.'</td>
												<td align="center">'.$sisa_cuti.'</td>
												<td align="center">'.$cuti_tah.'</td>
												<td align="center">'.$cap.'</td>
												<td align="center">'.$cuti_bersama.'</td>
												<td align="center">'.$total.'</td>
												<td align="center">
												<button type="button" data-toggle="modal" value="'.$id_pegawai.'" data-target="#myModal" class="btn-edit"> <i class="mdi mdi-pencil"></i> Edit </button></td>
										</tr> ';
									 
								 }
							   
							   
							   ?>
					
					   </tbody>
					</table>
               
                  <br>
                    <div class="pagination">
                    <?php  echo $this->pagination->create_links(); ?>
                    </div>
                    <div class="cleaner"></div>
                    <p>&nbsp;</p>
                    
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
  <!-- endinject -->
  <!-- Plugin js for this page-->
 
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

  <!-- Custom js for this page-->
  <script src="<?php echo base_url();?>assets/js/custom/dashboard.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/data-table.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/dataTables.bootstrap4.js"></script>





<script>

$(document).ready(function(e) {
 
	$(".btn-edit").click(function(){
			
			var id_pegawai = $(this).val();
			 
			 $.ajax({
                    type: 'POST',
                    url: '<?php echo EKIN;?>cuti/getDetCutiPegawai',
                    data: "id_pegawai="+id_pegawai,
                    success: function(msg) {
						$("#data_cuti_pegawai").html(msg);
		
                    }
                })
              
			
		});
		
		$(".text-blue").click(function(){
			
			var id_pegawai = $(this).attr("id");
			 
			 $.ajax({
                    type: 'POST',
                    url: '<?php echo EKIN;?>cuti/ajaxHistoryCuti',
                    data: "id_pegawai="+id_pegawai,
                    success: function(msg) {
						$("#history_cuti_pegawai").html(msg);
		
                    }
                })
              
			
		});
		
		
		
		
		 // Refresh or reload page.
    
		
});

</script>



</body>
</html>
