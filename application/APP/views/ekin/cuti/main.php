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
                            <h2>MASTER DATA CUTI PEGAWAI</h2>
                        </div>
                          
                          
                        
                                      
                        <div class="body">
                           
                                <a href="<?php echo EKIN;?>cuti/edit_data_cuti" class="btn btn-info pull-right">Edit Cuti Pegawai</a>  
                                <div class="cleaner"></div>
                                <p>&nbsp;</p>
                                     
                                <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                    	  <tr>
                                                <th>No.</th>
                                                <th>NIP</th>
                                                <th>Nama</th>
                                                <th>Sisa Cuti</th>
                                                <th>Cuti Tahunan</th>
                                                <th>Cuti bersama </th>
                                                <th>CAP </th>
                                                <th>Total </th>
                                             
                                               
                                         </tr>
                                    </thead>
                                   
                                    <tbody>
                                         <?php
                        
                                                  for ($a=0; $a < count($datalist) ; $a++) { 
                                                      # code...
                                               
                                                        $id_pegawai      = $datalist[$a]->id_pegawai;
                                                        $nama      = $datalist[$a]->nama;
                                                        $nip      = $datalist[$a]->nip;
														
														$sisa_cuti = $datalist[$a]->sisa_cuti;
														$cuti_tahunan = $datalist[$a]->cuti_tahunan;
														$cuti_bersama = $datalist[$a]->cuti_bersama;
														$cap = $datalist[$a]->cap;
                                                   		
														$jmlh = $sisa_cuti+$cuti_tahunan+$cuti_bersama+$cap;
                                                    
                                                ?>
                                                
                                                <tr>
                                                    <td style="text-align:center"><?php echo ($a+1);?></td>
                                                   
                                                    <td style="text-align:center"> <a href="<?php echo EKIN;?>master/detail_pegawai/<?php echo $id_pegawai;?>"> <?php echo $nip;?></a></td>
                                                    <td> <a href="<?php echo EKIN;?>cuti/detail_cuti_pegawai/<?php echo $id_pegawai;?>"><?php echo $nama ;?> </a> </td>
                                               		<td style="text-align:center"><?php echo $sisa_cuti;?></td>
                                                    <td style="text-align:center"><?php echo $cuti_tahunan;?></td>
                                                    <td style="text-align:center"><?php echo $cuti_bersama;?></td>
                                                    <td style="text-align:center"><?php echo $cap;?></td>
                                                    <td style="text-align:center"><?php echo $jmlh;?></td>
                                           
                                                </tr>
                                               
                                               <?php } ?> 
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
