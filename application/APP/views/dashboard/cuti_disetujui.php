<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('master/meta'); ?>
<link href="<?php echo base_url();?>assets/jquery-calendar-event/monthly.css" rel='stylesheet' />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.4/css/buttons.dataTables.min.css">

<style>
    #example tr td, th
{
	padding:10px 14px !important;
	font-size:14px;
}

#example tr td a
{
	color:#1581B5;
}



.btntab{
	color:#333;
	border:1px solid #CCC;
	border-radius:6px;
	padding:8px 15px;
}

.aktif{
	background:#38B724;
	color:#FFF;
	border:1px solid #1C8E1B;
}


.mybtn{
	padding:8px 15px;
}
.btn-danger{
	color:#FFF !important;
	padding:8px 10px !important;
	border-radius:3px;
}
.badge
{
	border-radius:5px;
	padding:3px 5px;
}

.dt-button{
	background:#E3EBE1 !important;
	display:inline-block;
	padding:5px 10px  !important;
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
                    <h2>Dashboard</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-primary mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">&nbsp;/&nbsp;Cuti Pegawai&nbsp;/&nbsp;</p>
                    <p class="text-muted mb-0 hover-cursor">Pengajuan Cuti Pegawai</p>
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
                                <h2> Cuti Setujui</h2>
                            
                               <hr>
                                <p>&nbsp;</p>       
                              <a href="<?php echo base_url();?>dashboard/datalist_pengajuan_cuti" class="btntab">Pengajuan Cuti</a>
                              <a href="<?php echo base_url();?>dashboard/cuti_disetujui" class="btntab aktif">Cuti Disetujui</a>
                              <a href="<?php echo base_url();?>dashboard/cuti_dibatalkan" class="btntab">Cuti Dibatalkan</a>
                              <p>&nbsp;</p>                            
                                                          
                                                          
                                                          
                                <table id="example" class="border" style="width:100%">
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
                                    <tbody>
                                        <?php
                                                for($i=0; $i < count($cuti_disetujui); $i++)
                                                {
                                                    
                                                    
                                                        $id = $cuti_disetujui[$i]->id;
                                                        $tgl = $cuti_disetujui[$i]->tgl;
                                                        $id_pegawai = $cuti_disetujui[$i]->id_pegawai;
                                                        $jns_cuti = $cuti_disetujui[$i]->jns_cuti;
                                                        $alasan_cuti = $cuti_disetujui[$i]->alasan_cuti;
                                                        $tgl_dari = $cuti_disetujui[$i]->tgl_dari;
                                                        $tgl_sampai = $cuti_disetujui[$i]->tgl_sampai;
                                                        $alamat_cuti = $cuti_disetujui[$i]->alamat_cuti;
                                                        $no_tlp = $cuti_disetujui[$i]->no_tlp;
                                                        $jmlh_hari = $cuti_disetujui[$i]->hari_cuti;
                                                        $catatan = $cuti_disetujui[$i]->catatan; 
                                                        $status = $cuti_disetujui[$i]->status;
                                                        $id_pengganti = $cuti_disetujui[$i]->id_pengganti;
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
                                                            $btn_action = '<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="btn btn-danger"> batalkan</a>';
                                                        }else{
                                                            $new_status = '<span class="badge badge-danger">ditolak</span>';
                                                            $btn_action = '<a class="mybtn btn-"">Setujui</a>
                                                            <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="btn btn-danger"> batalkan</a>';
                                                        }
                                                    
                                                    echo '
                                                    <tr>
                                                        <td style="text-align:center">'.($i+1).'</td>
                                                        <td style="text-align:center"><a href="#" class="text-info" alt="'.$id.'">'.format_slash($tgl).'</a></td>
                                                      
                                                        <td style="text-align:left"><a href="#" class="text-info">'.strtoupper($nama_pengaju).'</a></td>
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
            <!----------------------row------------------------>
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
  
	<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.print.min.js"></script>
	 <script>
     $(document).ready(function() {
        $('#example').DataTable( {
           "scrollX": false,
            "pageLength": 50
        } );
    } );
     </script>
 
</body>
</html>
