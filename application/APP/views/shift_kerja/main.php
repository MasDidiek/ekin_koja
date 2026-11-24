<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('master/meta'); ?>

<style>

  .tab-content {
    border: 1px solid #f3f3f3;
    border-top: 0;
    padding: 2rem 1.5rem;
    text-align: justify;
	max-width:1300px; 
}

.atur_shift{
	cursor:pointer;
}
#example tr td, th
{
	padding:10px 14px !important;
	font-size:14px;
}

#example tr td a
{
	color:#1581B5;
}
#example2 tr td, th
{
	padding:10px 14px !important;
	font-size:14px;
}

#example2 tr td a
{
	color:#1581B5;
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
			$id_pegawai = $this->session->userdata('id_user');
			$usergroup = $this->session->userdata('usergroup');
			$tahun 		= $this->session->userdata('periode_tahun');
			$bulan 		= $this->session->userdata('periode_bulan');
			$id_puskesmas_search = $this->session->userdata('id_puskesmas_search');
			$id_bagian = $this->session->userdata('id_bagian');
			
			
			//print_array($this->session->userdata);
			$arrayBulan = array_bulan();	
			
			$dataPegawai = $this->master_model->getPegawaiPerBagian($id_puskesmas_search, $id_bagian);
			
			
			$arrayBagian = array('-','RB','UGD','DRIVER');
			$arrayIDBagian = array('0','2','5','15');
						
	  ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Shift Kerja Petugas 24 Jam</h2>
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
                  <p class="card-title">Shift Petugas 24 Jam</p>
                  <form method="post" name="search" action="<?php echo EKIN;?>shift_kerja/filter_data">
            
                    <select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
                      <?php
                        for($b=0; $b < 13; $b++)
                        {
                            if($bulan==$b)
                            {
                                $slc = 'selected="selected"';
                            }else{
                                $slc = '';
                            }
                            echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                        }
                      ?>
                    </select>
                    <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
                      <?php
                        for($c=2019; $c < 2025; $c++)
                        {
                            if($tahun==$c)
                            {
                                $sl = 'selected="selected"';
                            }else{
                                $sl = '';
                            }
                            echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';
                        }
                      ?>
                    </select>
                    
                   <select name="id_puskesmas_search" class="form-control"  style="width:300px; float:left;  margin-right:5px">
                   <?php
				     for($a=0; $a < count($data_puskesmasRB); $a++)
					 {
						 $id_puskes = $data_puskesmasRB[$a]->id_puskesmas;
						 $nama_puskes = $data_puskesmasRB[$a]->nama;
						 
						   if($id_puskes== $id_puskesmas_search)
                            {
                                $sle = 'selected="selected"';
                            }else{
                                $sle = '';
                            }
						 
						 echo '<option value="'. $id_puskes.'" '.$sle.'>'.$nama_puskes .'</option>';
					 }
				   ?>
                     
                     
                   </select>
                     <select name="id_bagian" class="form-control"  style="width:100px; float:left;  margin-right:5px">
                   <?php
				     for($b=1; $b < count($arrayBagian); $b++)
					 {
							 $id_bagian_b = $arrayIDBagian[$b];
							 $nama_bagian = $arrayBagian[$b];
						 
							if($id_bagian_b== $id_bagian)
							{
								$sleb = 'selected="selected"';
							}else{
								$sleb = '';
							}
							
							
						 echo '<option value="'. $id_bagian_b.'" '.$sleb.'>'.$nama_bagian .'</option>';
					 }
				   ?>
                     
                     
                   </select>
                   
                     <button type="submit"  class="btn btn-info">
                     Submit
                  </button>
              
                </form>   
                
                   <br><br>
         
                              <div class="col-md-12"> 
                             
                      		      <h4 class="mt-0">Ruang Bersalin (RB)</h4>
                                    <br><br>
                             	    <table id="example" class="display nowrap table-hover" style="width:100%">
                                          <thead>
                                           <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <?php
												  for($a=0; $a < 30; $a++){
													  echo ' <th>'.($a+1).'</th>';
												  }
												?>
                                               
                                              
                                           </tr>
                                          </thead>
                                          <tbody>
                                               
											<?php
											       if(strlen($bulan) < 2)
												   {
													   $bulan = '0'.$bulan;
												   }
                                            	    $bulan_tahun = $bulan.'-'.$tahun;
                                                   for ($i=0; $i < count($dataPegawai); $i++) {
                                                     # code...
                                                        $id_pegawai 	= $dataPegawai[$i]->id_pegawai;
                                                        $nama 		    = $dataPegawai[$i]->nama;
                                                        $nip 			= $dataPegawai[$i]->nip;
                                     
                                                      
                                                        echo '
                                                            <tr>
                                                                <td style="text-align:center">'.($i+1).'</td>
                                                                <td>
																	<a class="atur_shift" id="'.$id_pegawai.'/'.$bulan_tahun.'" data-toggle="modal" data-target="#exampleModal">'.$nama.'</a>
																</td>';
																	
																	 for($a=0; $a < 30; $a++){
																						  
																		 $tgl = $a+1;
																	   
																	   
																		  $shift = $this->Shift_model->getShiftPerhari($id_pegawai, $tgl, $bulan_tahun);
																		  if($shift=='OFF'){
																			  $class_color = ' background:#FFD2D3; color:#900';
																		  }else{
																			   $class_color = '';
																		  }
																	   
																		  echo '<td style="text-align:center; '.$class_color.'">'.$shift.'</td>';
																	  }
																  
                                                           echo '</tr> ';
                                                        
                                                        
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
            </div>
        
          </div>
        
        
            
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Pengaturan Shift Pegawai</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <p id="dataviewcuti"></p>
                </div>
                <div class="modal-footer">
                 
                  <button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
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
    
   
 <script>
 $(document).ready(function() {
	 
	 $(".atur_shift").click(function(e) {
        
		 var id = $(this).attr("id");
		 $("#dataviewcuti").html('<img src="<?php echo base_url();?>assets/images/new_loading.gif">');
		 
		$.ajax({
			type: "POST",
			dataType:"html",
			data: "id="+id,
			url:"<?php echo base_url();?>shift_kerja/atur_shift_kerja",
			success: function(msg){
				  $("#dataviewcuti").html(msg);
					
				}
			
			
		});
	
    });



   $('#example').DataTable( {
        "scrollX": true,
		 "pageLength": 25
    } );
	
	 $('#example2').DataTable( {
       "scrollX": true,
		"pageLength": 50,
		"dom": 'Bfrtip'
    } );
	
	 $('#example3').DataTable( {
       "scrollX": true,
		"pageLength": 50,
		"dom": 'Bfrtip'
    } );
} );
 </script>


 
</body>
</html>
