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

.mybtn{
  background:#EEE;
  padding:5px 10px;
  color:#FFF !important;
}
.mybtn-danger
{
  background:#ef1e1e;
  
}

.mybtn-success
{
  background:#27af46;
  
}

.badge
{
	border-radius:5px;
	padding:3px 5px;
}

.loading_update{
	width:200px;
	height:200px;
	left:50%;
	position:absolute;
	z-index:969;
	top:10%;
	display:none;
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
			
		    $totalJamPerbulan        = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
			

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
                    <h2>Dashboard</h2>
                    <p class="mb-md-0">Cuti Pegawai</p>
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
                  <p class="card-title">Pengajuan Cuti Pegawai</p>
                      <p>
                        <form method="post" name="search" action="<?php echo EKIN;?>dashboard/filter_status_cuti">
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
                            
                         
                            <select name="status_cuti" class="form-control" style="width:200px; float:left;  margin-right:5px">
                               <option value="0">Pending</option>
                               <option value="1">Disetujui</option>
                               <option value="2">Ditolak</option>
                               <option value="3">Dibatalkan</option>
                              
                            </select>
                                 
                                        
                        <button type="submit"  class="btn btn-primary">
                          Submit
                        </button>
                      
                        </form>
                      </p>
					 
                  <br>
                         
                      <div class="loading_update">
                      		<img src="<?php echo base_url();?>assets/images/loading_blue.gif" width="100">
                      </div>    
                          
                       
                                                          
                        <table id="example" class="display nowrap" style="width:100%">
                          <thead>
                            <tr>
                              <th style="text-align:center">No</th>
                              <th style="text-align:center">Tanggal Pengajuan</th>
                              <th>Nama</th>
                              <th>Pengganti Cuti</th>
                              <th style="text-align:center">Tanggal Cuti</th>
                              <th>Alasan Cuti</th>
                              <th style="text-align:center">Status</th>
                              <th style="text-align:center" width="150">Action</th>
                            </tr>
                          </thead>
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
                                                    $btn_action = '<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/1" class="mybtn mybtn-success">Setujui</a>
                                                    <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/2" class="mybtn mybtn-danger">Tolak</a>';
                                                }else if($status==1){
                                                    $new_status = '<span class="badge badge-success">disetujui</span>';
                                                    $btn_action = ' <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/0" class="mybtn mybtn-danger"> batalkan</a>';
                                                }else{
                                                    $new_status = '<span class="badge badge-danger">ditolak</span>';
                                                    $btn_action = '<a class="mybtn btn-"">Setujui</a>
                                                    <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="mybtn mybtn-danger"> batalkan</a>';
                                                }
                                            
                                            echo '
                                            <tr>
                                                <td style="text-align:center">'.($i+1).'</td>
                                                <td style="text-align:center"><a href="#" class="text-info" alt="'.$id.'">'.format_slash($tgl).'</a></td>
                                              
                                                <td style="text-align:left"><a href="#" style="color:#069">'.strtoupper($nama_pengaju).'</a></td>
                                                <td>'.$nama_pengganti.'</td>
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
  <!-- container-scroller -->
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
	
	
	$(".btn-update-data").click(function(e) {
		 $(".loading_update").show();
	});
		
	
} );
 </script>



</body>
</html>
