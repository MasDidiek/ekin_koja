<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
     
</head>
<?php  
$err= $this->uri->segment(2);
$id_validator  =$this->uri->segment(3);
			$nama_validator  =$this->uri->segment(4);
			$validator = str_replace("-", " ", $nama_validator);
?>
 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
 
 
  <script>
        $(document).ready(function() {
             $('.btn-info').click(function() {
				 var id_pegawai = $(this).val();
				 var id_validator = '<?php echo $id_validator;?>';
				  
				//alert(id_pasien);
				//return false;
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/save_bawahan',
                     data: "id_pegawai="+id_pegawai+"&id_validator="+id_validator,
                     success: function(msg) {
                          alert(msg);
                          $("#"+id_pegawai).fadeOut(500);
                        
                     }
                 })
                 return false;
             });
        });
  </script>
<style>
.photo-pegawai
{
	background:#F9D2D3;
	width:100px;
	height:120px;
	float:left;
}
.photo-pegawai img
{
	width:100px;
	height:120px;
}
.info-aktivitas
{
	float:left;
	width:auto;
	height:100px;
	margin-left:20px;
}
</style>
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
                            <h2>Data Pegawai </h2>
                       </div>
                       
                  
                                        
                        <div class="body">
                        		 <h4> Tambah data pegawai bawahan</strong></h4>
                        	     <h6> Verifikator  :  <strong><?php echo $validator;?></strong></h6>
                        
                        
                        	  <div class="panel-options">
                             
                                 <a href="<?php echo EKIN;?>Master/list_bawahan/<?php echo $id_validator.'/'.$nama_validator;?>" style="margin-right:5px;" class="btn btn-danger pull-right">Kembali</a> 
                                
                              </div>
                              
                        <div class="cleaner"></div>
                        <p>&nbsp;</p>
                        
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                       <tr>
                                        <th>No.</th>
                                        <th>Nama</th>
                                        <th>NIP</th>
                                        <th>Tgl Masuk</th>
                                        <th>Puskesmas</th>
                                        <th>Action</th>	
                                        </tr>
                                    </thead>
                                    <tbody class="get_customer">
                                        <?php
                
                                          for ($a=0; $a < count($datalist) ; $a++) { 
                                              # code...
                                       
                                                $id_pegawai      = $datalist[$a]->id_pegawai;
                                                $nama      = $datalist[$a]->nama;
                                                $nip      = $datalist[$a]->nip;
                                                $puskesmas      = $datalist[$a]->puskesmas;
                                                $tgl_masuk      = $datalist[$a]->tgl_masuk;
                                            
                                        ?>
                                        
                                       <tr id="<?php echo $id_pegawai;?>" >
                                            <td style="text-align:center"><?php echo ($a+1);?></td>
                                            <td> <?php echo $nama ;?>  </td>
                                            <td style="text-align:center"> <?php echo $nip;?></td>
                                            <td style="text-align:center"> <?php echo $tgl_masuk;?></td>
                                            <td style="text-align:left"> <?php echo $puskesmas;?></td>
                                            <td style="text-align:center">
                                            	<button type="button" name="tambah_pegawai" class="btn btn-info" value="<?php echo  $id_pegawai;?>">Tambahkan</button>
                                              
                                            </td>
                                     
                                        </tr>
                                       
                                       <?php } ?> 
                                        
                                    </tbody>
                                </table>
                     
                            </div>
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
       
            </div>
        </div>
    </section>
    
<?php $this->load->view('ekin/master/footer');?>
   
</body>
</html>
