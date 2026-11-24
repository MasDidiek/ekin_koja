<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('master/meta'); ?>
<link href="<?php echo base_url();?>assets/jquery-calendar-event/monthly.css" rel='stylesheet' />


<style>
#mycalendar {
	width: 100%;
	max-width: 80em;
	border: 1px solid #666;
}
 
 td, th
 {
	 font-size:14px !important;
 }
 .badge
	{
		border-radius:10px;
		padding:3px 5px;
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
	
 .mybtn
	{
		padding:5px 10px;
		text-decoration:none;
		font-size:12px;
		border-radius:3px;
	}
	
	.btn-batal
	{
		background:#D13B3E;
		color:#FFF;
		text-decoration:none;
	}
	.text-info
	{
		color:#1862A6 !important;
	}
	.btn-batal:hover
	{
		background:#6E1E20;
		color:#FFF;
		text-decoration:none;
	}
	.btn-dis
	{
		background:#DDD;
		color:#777777 !important;
		border:1px solid #CCC;
	}
  
  .tab-content {
    border: 1px solid #f3f3f3;
    border-top: 0;
    padding: 2rem 1.5rem;
    text-align: justify;
}

.mytable{
	width:100%;
}
.mytable tr td
{
	padding:5px;
	font-size:14px;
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
                    <h2>Dashbord</h2>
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
                  <p class="card-title">Dashbord</p>
                 
                 
                  <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home-1" role="tab" aria-controls="home-1" aria-selected="true">List Cuti Pegawai</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile-1" role="tab" aria-controls="profile-1" aria-selected="false">Pengajuan Cuti</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link " id="contact-tab" data-toggle="tab" href="#contact-1" role="tab" aria-controls="contact-1" aria-selected="false">Kelender Cuti</a>
                    </li>
                  </ul>
                  <div class="tab-content">
                  
                    <div class="tab-pane fade active show" id="home-1" role="tabpanel" aria-labelledby="home-tab">
                      <div class="media">
                      	 <div class="media-body">
                      		 <h4 class="mt-0">List Cuti Pegawai siplah</h4>
                                <table id="example" class="display nowrap" style="width:100%">
                                   <thead>
                                        <tr>
                                           <th style="text-align:center">No</th>
                                           <th style="text-align:center">Tanggal Pengajuan</th>
                                           <th>Nama</th>
                                           <th style="text-align:center">Tanggal Cuti</th>
                                           <th>Alasan Cuti</th>
                                           <th style="text-align:center">Status</th>  
                                        </tr>
                                   </thead>
                                   
                                   <tbody>
                                          <?php
            
                                            for($i=0; $i < count($allCuti); $i++)
                                            {
                                                
                                                
                                                    $id = $allCuti[$i]->id;
                                                    $tgl = $allCuti[$i]->tgl;
                                                    $id_pegawai = $allCuti[$i]->id_pegawai;
                                                    $jns_cuti = $allCuti[$i]->jns_cuti;
                                                    $alasan_cuti = $allCuti[$i]->alasan_cuti;
                                                    $tgl_dari = $allCuti[$i]->tgl_dari;
                                                    $tgl_sampai = $allCuti[$i]->tgl_sampai;
                                                    $alamat_cuti = $allCuti[$i]->alamat_cuti;
                                                    $no_tlp = $allCuti[$i]->no_tlp;
                                                    $jmlh_hari = $allCuti[$i]->hari_cuti;
                                                    $catatan = $allCuti[$i]->catatan; 
                                                    $status = $allCuti[$i]->status;
                                                    $id_pengganti = $allCuti[$i]->id_pengganti;
                        
                                                    $nama_pengaju     = $this->master_model->getNamaPegawai($id_pegawai);
                                                    $jenis_cuti 		= $this->master_model->getNamaCuti($jns_cuti);
                                                    $nama_pengganti     = $this->master_model->getNamaPegawai($id_pengganti);
                                                    
                                                    $bulan1 = date('m', strtotime($tgl_dari));
                                                    $bulan2 = date('m', strtotime($tgl_sampai));
                                                    
                                                    if($bulan1==$bulan2)
                                                    {
                                                        $tgl1 = date('d', strtotime($tgl_dari));
                                                        $tgl2 = date('d', strtotime($tgl_sampai));
                                                        $tahun = date('Y', strtotime($tgl_sampai));
                                                        
                                                        $tanggal_cuti = '<strong>'.$tgl1.'</strong> - <strong>'.$tgl2.'</strong> '.getBulan($bulan1);
                                                    }else{
                                                        $tanggal_cuti = '<strong>'.format_view($tgl_dari).'</strong>&nbsp;  s/d &nbsp;  <strong>'.format_view($tgl_sampai).'</strong>';
                                                    }
                                                    
                                                    if($jmlh_hari==1)
                                                    {
                                                        $tanggal_cuti = format_slash($tgl_dari);
                                                    }
                                                    
                                                    
                                                    
                                                    
                                                    if($status==0)
                                                    {
                                                        $new_status = '<span class="badge badge-warning">Pending</span>';
                                                        $btn_action = '<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/1" class="mybtn btn-success">Setujui</a>
                                                        <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/2" class="mybtn btn-danger">Tolak</a>';
                                                    }else if($status==1){
                                                        $new_status = '<span class="badge badge-success">disetujui</span>';
                                                        $btn_action = '<a class="mybtn btn-dis"> Setujui</a>
                                                        <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/0" class="mybtn btn-batal"> batalkan</a>';
                                                    }else{
                                                        $new_status = '<span class="badge badge-danger">ditolak</span>';
                                                        $btn_action = '<a class="mybtn btn-"">Setujui</a>
                                                        <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="mybtn btn-batal"> batalkan</a>';
                                                    }
                                                
                                                echo '
                                                 <tr>
                                                     <td style="text-align:center">'.($i+1).'</td>
                                                     <td style="text-align:center"><a href="#" class="text-info" alt="'.$id.'">'.format_slash($tgl).'</a></td>
                                                     <td style="text-align:left"><a href="#" class="text-info lihat-detail-cuti" alt="'.$id.'"  data-toggle="modal" data-target="#exampleModal">'.strtoupper($nama_pengaju).'</a></td>
                                                     <td style="text-align:center">'.$tanggal_cuti.'  &nbsp; ('.$jmlh_hari.' hari)</td>
                                                     <td>'.$alasan_cuti.'</td>
                                                
                                                     <td style="text-align:center" id="td_status'.$id.'">'.$new_status.'</td>
                                                                                                 </tr>
                                                
                                                ';
                                            }
                                     ?>
                          
                              
                                  </tbody>
                            </table>
                    		</div>
                    
                      </div>
                    </div>
                    
                    <div class="tab-pane fade" id="profile-1" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="media">
                       
                        <div class="media-body">
                          <h4 class="mt-0">Pengajuan Cuti (Pending)</h4>
                          
                         <table id="example2" class="display nowrap" style="width:100%">
                           <thead>
                                <tr>
                                   <th style="text-align:center">No</th>
                                   <th style="text-align:center">Tanggal Pengajuan</th>
                                   <th>Nama</th>
                                   <th style="text-align:center">Tanggal Cuti</th>
                                   <th>Alasan Cuti</th>
                                   <th style="text-align:center">Status</th>
                                   <th style="text-align:center" width="150">Action</th>
                                </tr>
                           </thead>
                           
                           <tbody>
                            	  <?php
	
									for($i=0; $i < count($getPengajuanCuti); $i++)
									{
										
										
											$id = $getPengajuanCuti[$i]->id;
											$tgl = $getPengajuanCuti[$i]->tgl;
											$id_pegawai = $getPengajuanCuti[$i]->id_pegawai;
											$jns_cuti = $getPengajuanCuti[$i]->jns_cuti;
											$alasan_cuti = $getPengajuanCuti[$i]->alasan_cuti;
											$tgl_dari = $getPengajuanCuti[$i]->tgl_dari;
											$tgl_sampai = $getPengajuanCuti[$i]->tgl_sampai;
											$alamat_cuti = $getPengajuanCuti[$i]->alamat_cuti;
											$no_tlp = $getPengajuanCuti[$i]->no_tlp;
											$jmlh_hari = $getPengajuanCuti[$i]->hari_cuti;
											$catatan = $getPengajuanCuti[$i]->catatan; 
											$status = $getPengajuanCuti[$i]->status;
											$id_pengganti = $getPengajuanCuti[$i]->id_pengganti;
				
											$nama_pengaju     = $this->master_model->getNamaPegawai($id_pegawai);
											$jenis_cuti 		= $this->master_model->getNamaCuti($jns_cuti);
											$nama_pengganti     = $this->master_model->getNamaPegawai($id_pengganti);
											
											$bulan1 = date('m', strtotime($tgl_dari));
											$bulan2 = date('m', strtotime($tgl_sampai));
											
											if($bulan1==$bulan2)
											{
												$tgl1 = date('d', strtotime($tgl_dari));
												$tgl2 = date('d', strtotime($tgl_sampai));
												$tahun = date('Y', strtotime($tgl_sampai));
												
												$tanggal_cuti = '<strong>'.$tgl1.'</strong> - <strong>'.$tgl2.'</strong> '.getBulan($bulan1);
											}else{
												$tanggal_cuti = '<strong>'.format_view($tgl_dari).'</strong>&nbsp;  s/d &nbsp;  <strong>'.format_view($tgl_sampai).'</strong>';
											}
											
											if($jmlh_hari==1)
											{
												$tanggal_cuti = format_slash($tgl_dari);
											}
											
											
											
											
											if($status==0)
											{
												$new_status = '<span class="badge badge-warning">Pending</span>';
												$btn_action = '<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/1" class="mybtn btn-success">Setujui</a>
												<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/2" class="mybtn btn-danger">Tolak</a>';
											}else if($status==1){
												$new_status = '<span class="badge badge-success">disetujui</span>';
												$btn_action = '<a class="mybtn btn-dis"> Setujui</a>
												<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/0" class="mybtn btn-batal"> batalkan</a>';
											}else{
												$new_status = '<span class="badge badge-danger">ditolak</span>';
												$btn_action = '<a class="mybtn btn-"">Setujui</a>
												<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="mybtn btn-batal"> batalkan</a>';
											}
										
										echo '
										 <tr>
											 <td style="text-align:center">'.($i+1).'</td>
											 <td style="text-align:center"><a href="#" class="text-info" alt="'.$id.'">'.format_slash($tgl).'</a></td>
											 <td style="text-align:left"><a href="#" class="text-info lihat-detail-cuti" alt="'.$id.'"  data-toggle="modal" data-target="#exampleModal">'.strtoupper($nama_pengaju).'</a></td>
											 <td style="text-align:center">'.$tanggal_cuti.'  &nbsp; ('.$jmlh_hari.' hari)</td>
											 <td>'.$alasan_cuti.'</td>
										
											 <td style="text-align:center" id="td_status'.$id.'">'.$new_status.'</td>
											 <td style="text-align:center">
											 '.$btn_action .'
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
                    <div class="tab-pane fade" id="contact-1" role="tabpanel" aria-labelledby="contact-tab">
                   			 <div class="col-md-12">
                              <h4>Kalender Cuti</h4>
                              
                              <div class="row">
                             	 <div class="col-md-7">
                                      <div class="card">
                                      	<div class="monthly" id="mycalendar"></div> 
                                      </div>
                                    </div>
                                    
                                    <div class="col-md-5 grid-margin stretch-card">
                                      <div class="card">
                                        <div class="card-body">
                                          <h4 class="card-title">Datalist Cuti</h4>
                                         
                                         <?php
										   		
													$dataJson = array();
													for($a=0; $a < count($dataCuti); $a++)
													{
																												
															$id = $dataCuti[$a]->id;
															$tgl = $dataCuti[$a]->tgl;
															$alasan_cuti = $dataCuti[$a]->alasan_cuti;
															$id_pegawai_cuti = $dataCuti[$a]->id_pegawai;
															$tgl_dari = $dataCuti[$a]->tgl_dari;
															$tgl_sampai = $dataCuti[$a]->tgl_sampai;
															$jmlh_hari = $dataCuti[$a]->hari_cuti;
															$status = $dataCuti[$a]->status;
															$id_pengganti = $dataCuti[$a]->id_pengganti;
															
															$color_code = $dataCuti[$a]->color_code;
														
															$nama_pengaju       = $this->master_model->getNamaPegawai($id_pegawai_cuti);
															$nama_pengganti     = $this->master_model->getNamaPegawai($id_pengganti);
															
															$bulan1 = date('m', strtotime($tgl_dari));
															$bulan2 = date('m', strtotime($tgl_sampai));
															
															if($bulan1==$bulan2)
															{
																$tgl1 = date('d', strtotime($tgl_dari));
																$tgl2 = date('d', strtotime($tgl_sampai));
																$tahun = date('Y', strtotime($tgl_sampai));
																
																$tanggal_cuti = '<strong>'.$tgl1.'</strong> - <strong>'.$tgl2.'</strong> '.getBulan($bulan1);
																$tanggal_cuti2 = ''.$tgl1.' - '.$tgl2.' '.getBulan($bulan1);
															}else{
																$tanggal_cuti = '<strong>'.format_view($tgl_dari).'</strong>&nbsp;  s/d &nbsp;  <strong>'.format_view($tgl_sampai).'</strong>';
																$tanggal_cuti2 = ''.format_view($tgl_dari).' '.format_view($tgl_sampai).'';
															}
															
											
															if($jmlh_hari==1)
															{
																$start =  $tgl_dari;
																$end   = '';
																$tanggal_cuti = $tanggal_cuti2 =format_slash($tgl_dari);
															}else{
																$start = $tgl_dari;
																$end   = $tgl_sampai;
																
															}
															
															if($status==0)
															{
																$new_status = '<span class="badge badge-warning">Pending</span>';
																
															}else if($status==1){
																$new_status = '<span class="badge badge-success">disetujui</span>';
																
															}else if($status==2){
																$new_status = '<span class="badge badge-danger">ditolak</span>';
																
															}else{
																$new_status = '<span class="badge badge-danger">Dibatalka</span>';
															
															}
															
															if($color_code=='')
															{
																$color_code ='#2fc1ed';
															}
														
														echo '
														 <table class="mytable">
																
																<tr style="background:'.$color_code.'; color:#FFF">
																	<td width="200">Nama </td>
																	<td>'.$nama_pengaju.'</td>
																</tr>
															
																<tr>
																	<td width="200">Tanggal Cuti </td>
																	<td><strong>'.$tanggal_cuti.'</strong></td>
																</tr>
																<tr>
																	<td width="200">Jumlah Hari Cuti </td>
																	<td>'.$jmlh_hari.' Hari</td>
																</tr>
																<tr>
																	<td width="200">Alasan Cuti </td>
																	<td>'.$alasan_cuti.'</td>
																</tr>
																 <tr>
																	<td width="200">Nama Pengganti </td>
																	<td>'.$nama_pengganti.'</td>
																</tr>
																 <tr>
																	<td width="200">Status </td>
																	<td>'.$new_status.' <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="mybtn btn-batal"> batalkan</a>
																	
																	</td>
																</tr>
															</table>
															<p>&nbsp;</p>
														
														';
														
														$dataJson[] = array(
															'id' => $id,
															'name' => $nama_pengaju.' ('.$tanggal_cuti2.') ',
															'startdate' => $start,
															'enddate' => $end,
															'color' => ''.$color_code.'',
														);
														
														
													}
											
													$newDataJson = json_encode($dataJson);
													
													
												 ?>
								
                                        </div>
                                      </div>
                                    </div>
                                   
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
                  <h5 class="modal-title" id="exampleModalLabel">Detail Cuti</h5>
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

<script src="<?php echo base_url();?>assets/jquery-calendar-event/jquery.js"></script>
<script src="<?php echo base_url();?>assets/jquery-calendar-event/monthly.js"></script>

  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

  <!-- Custom js for this page-->
  <script src="<?php echo base_url();?>assets/js/custom/dashboard.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/data-table.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/dataTables.bootstrap4.js"></script>



<script type="text/javascript">

	var sampleEvents = {
		"monthly": <?php echo $newDataJson;?>
	};

	$(".lihat-detail-cuti").click(function(e) {
        
		var id_cuti = $(this).attr("alt");
		
		$.ajax({
			type: "POST",
			dataType:"html",
			data: "id="+id_cuti,
			url:"<?php echo base_url();?>absensi/get_detail_cuti",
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
			 "pageLength": 25
		} );

	$(window).load( function() {
		$('#mycalendar').monthly({
			mode: 'event',
			dataType: 'json',
			events: sampleEvents
		});
	});
</script>


 
</body>
</html>
