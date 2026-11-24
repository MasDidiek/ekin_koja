<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<?php  $err= $this->uri->segment(3);?>
<body class="theme-red">
    <!-- Page Loader -->
 <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
  <!--  <div class="overlay"></div>-->
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">E-KINERJA CILINCING</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    <li><a href="javascript:void(0);" class="js-search" data-close="true"><i class="material-icons">search</i></a></li>
                    <!-- #END# Call Search -->
                
                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <?php $this->load->view('ekin/master/left_sidebar');?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
     
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2> DATA CUTI PEGAWAI</h2>
                        </div>
                          
                          
                        
                                      
                        <div class="body">
                           
                                <a href="<?php echo EKIN;?>cuti/buat_pengajuan_cuti" class="btn btn-info pull-right">Buat Pengajuan Cuti</a>  
                                <div class="cleaner"></div>
                                <p>&nbsp;</p>
                                     
                                <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                    	  <tr>
                                                <th>No.</th>
                                                <th>Tanggal Pengajuan</th>
                                                <th>Jenis Cuti</th>
                                                <th>Tanggal Dari</th>
                                                <th>Tanggal Sampai</th>
                                                <th>Jumlah Hari</th>
                                                <th>Alasan Cuti</th>
                                                <th>Pengganti Cuti </th>
                                                <th>Status </th>
                                                <th>Action </th>
                                             
                                               
                                         </tr>
                                    </thead>
                                   
                                    <tbody>
                                         <?php
										 // print_array($dataCuti);
										  
										  for($a=0; $a < count($dataCuti); $a++)
										  {
													
													$id= $dataCuti[$a]->id;
													$tgl= $dataCuti[$a]->tgl;
													$id_pegawai = $dataCuti[$a]->id_pegawai;
													$jns_cuti   = $dataCuti[$a]->jns_cuti;
													$alasan_cuti= $dataCuti[$a]->alasan_cuti;
													$tgl_dari= $dataCuti[$a]->tgl_dari;
													$tgl_sampai= $dataCuti[$a]->tgl_sampai;
													$alamat_cuti= $dataCuti[$a]->alamat_cuti;
													$no_tlp= $dataCuti[$a]->no_tlp;
													$catatan= $dataCuti[$a]->catatan;
													$status= $dataCuti[$a]->status;
													$id_pengganti= $dataCuti[$a]->id_pengganti;
													$check_pengganti = $dataCuti[$a]->check_pengganti;
													$check_kapus= $dataCuti[$a]->check_kapus;
													$nama_pengganti=$dataCuti[$a]->nama;
													$hari_cuti=$dataCuti[$a]->hari_cuti;
													
													if($check_pengganti==1)
													{
														$status_pengganti = '<span class="text-green">Disetujui</span>';
													}else if($check_pengganti==2){
														$status_pengganti = '<span class="text-red">Ditolak</span>';
													}else{
														$status_pengganti = '<span class="text-orange">Pending</span>';
													}
													
													
													
													if($status==1)
													{
														$status_verifikasi = '<span class="label label-success">Disetujui</span>';
													}else if($status==2){
														$status_verifikasi = '<span class="label label-danger">Ditolak</span>';
													}else{
														$status_verifikasi = '<span class="label label-warning">Pending</span>';
													}
													
													$cuti = getJenisCuti($jns_cuti);
													
													
													echo '
													  <tr>
													  	<td style="text-align:center">'.($a+1).'</td>
														<td>'.format_view($tgl).'</td>
														<td>'.$cuti.'</td>
														<td style="text-align:center">'.format_slash($tgl_dari).' </td>
														<td style="text-align:center">'.format_slash($tgl_sampai).'</td>
														<td style="text-align:center">'.$hari_cuti.' hari</td>
														<td>'.$alasan_cuti.'</td>
														<td>'.$nama_pengganti.' &nbsp; ('.$status_pengganti.')</td>
														<td style="text-align:center">'.$status_verifikasi.'</td>
														<td style="text-align:center">
														  <a href="'.EKIN.'cuti/edit_cuti/'.$id.'" class="btn btn-xs btn-success">Edit</a>
														  <a href="'.EKIN.'cuti/batal/'.$id.'" class="btn btn-xs btn-danger" onClick="return confirm(\'Apakah anda ingin membatalkan cuti ini?\');">Batal</a>
														  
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
                <!-- #END# Task Info -->
              
    </section>
    
<?php $this->load->view('ekin/master/footer');?>
   
</body>
</html>
