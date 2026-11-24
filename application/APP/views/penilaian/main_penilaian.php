<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('master/meta'); ?>
 <style>
 	  table tr td, th
	{
	  padding:10px !important;
	  font-size:13px !important;
	}
	
	.mybtn
	{
		padding:5px 10px;
		text-decoration:none;
		font-size:12px;
	}
	
	.pagination a
	{
		background:#E9F4F9;
		border:1px solid #9FC8DC;
		padding:10px 13px;
		margin:0 3px;
		border-radius:3px;
	}
	
	.current
	{
		background:#4097CF !important;
		color:#FFF !important;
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
			$id_validator_session = $this->session->userdata('id_validator_session');
			
			
			echo $usergroup;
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
                    <h2>Penilaian Kinerja</h2>
                    <p class="mb-md-0">Penilaian Kinerja Pegawai</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Penilaian Kinerja</p>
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
                  <p class="card-title">Penilaian Kinerja</p>
				  
				  
				 	 <p>
						<form method="post" name="search" action="<?php echo EKIN;?>penilaian/change_date">
					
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
                            
                            <select name="id_validator_session" class="form-control" style="width:200px; float:left;  margin-right:5px">
                             <option value="0">Semua</option>
                              <?php
                                for($i=0; $i < count($validator); $i++)
                                {
                                    
                                    $id_validator = $validator[$i]->id_pegawai;
                                    $nama_validator = $validator[$i]->nama;
                                    if($id_validator==$id_validator_session)
                                    {
                                        $sl_val = 'selected="selected"';
                                    }else{
                                        $sl_val = '';
                                    }
                                    echo ' <option value="'.$id_validator .'" '.$sl_val.'>'.$nama_validator .'</option>';
                                }
                              ?>
                            </select>
                            
                            
						<button type="submit"  class="btn btn-primary">
							Submit
						</button>
					
						</form>
					</p>
					 
                          <br>
                          
                                                      
					<table class="table table-bordered table-striped">
                      <thead class="w3-light-grey">
                        <tr>
                            <th style="text-align:center">#</th>
                            <th style="text-align:center">NIP</th>
                            <th>Nama</th>
                            <th style="text-align:center">Kinerja <br>
                            <small> Disetujui | Ditolak | Total inputan </small>
                            </th>
                          
                            <th style="text-align:center">Perilaku</th>
                            <th style="text-align:center">Action</th>
                        </tr>

                    	</thead>
                       
                     <tbody>
                     <?php
					   $offset = $this->uri->segment(3);
					   if($offset=='')
					   {
						   $offset = 0;
					   }
					   
					   $no = 0;
					   for ($i=0; $i < count($data_pegawai); $i++) {
						 # code...
							$id_pegawai =	$data_pegawai[$i]->id_pegawai;
							$nama =	$data_pegawai[$i]->nama;
							$nip =	$data_pegawai[$i]->nip;
							$newName = upperCase($nama);
							
							$no = $i+1+$offset;
							$hasil = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);
							
													
							if($hasil==0)
							{
								$perilaku = '<span style="color:#FCB10F">Belum dinilai</span>';
								$class_bg = 'w3-amber w3-hover-deep-orange';
							}else{
								$perilaku = '<strong> '.$hasil.'</strong>';
								$class_bg = 'w3-green w3-hover-teal';
							}
							
						
						
							$newArray[] = array(
									'id_pegawai'=>$id_pegawai,
									'no'=>$no,
						
								);
							
									 
						  ?>
						<tr>
							  <td style="text-align:center"><?php echo ($no);?></td>
                              <td  style="text-align:center"><?php echo  $nip;?></td>
								<td>
                                	<a href="<?php echo EKIN;?>penilaian/capaian_kinerja_pegawai/<?php echo $id_pegawai.'/'.url_title($nama);?>"> <?php echo $newName ;?></a>								
								</td>
								  <td style="text-align:center">
									  <span id="jmlh_aktivitas_<?php echo $no?>"></span>
									  
								  </td>
                              
								<td style="text-align:center ">
                                 	<?php echo $perilaku;?>
								  
							   </td>
							   <td style="text-align:center">
								   <a href="<?php echo EKIN;?>penilaian/aktivitas/<?php echo $id_pegawai;?>/<?=$bulan;?>/<?=$tahun;?>" class="mybtn btn-primary ">Validasi </a> 
								   <a  href="<?php echo EKIN;?>penilaian/perilaku/<?php echo $id_pegawai;?>" class="mybtn btn-warning"  style="width:160px; margin-left:5px">
									 Perilaku
								   </a>							 
							   </td>
						</tr>
				 <?php } ?>
                    
             		 </tbody>
					</table>
                  <div id="cash-deposits-chart-legend" class="d-flex justify-content-center pt-3">
                  	<div class="pagination">
						<?php echo $this->pagination->create_links();?>
                  	</div>
                  </div>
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

  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>
 
  <!-- endinject -->
<script>

$(document).ready(function(e) {
	  

				<?php
				  for($n=0; $n < count($newArray); $n++)
				  {
					  $id_pegawai = $newArray[$n]['id_pegawai'];
					  $no      = $newArray[$n]['no'];
					  ?>
					  
						  var id_pegawai = '<?php echo $id_pegawai;?>';
						
						  
						 $.ajax({
							 
								type: 'POST',
								url: '<?php echo base_url();?>penilaian/ajax_load_totalkinerja',
								data: "id_pegawai="+id_pegawai,
								success: function(msg) {
									//$("#jmlh_aktivitas"+id_pegawai).html(msg);
								 $("#jmlh_aktivitas_"+<?php echo $no;?>).html(msg);
								}	
								
						});
					  
					  
			<?php }	?>	
	
	});
</script>




</body>
</html>
