<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<?php  $err= $this->uri->segment(3);?>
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
    <?php $this->load->view('ekin/master/left_sidebar');
	
		
			$id_validator  =$this->uri->segment(3);
			$nama_validator  =$this->uri->segment(4);
			$validator = str_replace("-", " ", $nama_validator);
		?>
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
                        
                        	 <h4> Verifikator  :  <strong><?php echo $validator;?></strong></h4>
                        
                        
                        	  <div class="panel-options">
                               <a href="<?php echo EKIN;?>Master/add_bawahan/<?php echo $id_validator.'/'.$nama_validator;?>" class="btn btn-info pull-right">
                                 Tambah bawahan
                                 </a> 
                                 <a href="<?php echo EKIN;?>Master/validator" style="margin-right:5px;" class="btn btn-danger pull-right">Kembali</a> 
                                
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
                                        
                                        <tr>
                                            <td style="text-align:center"><?php echo ($a+1);?></td>
                                            <td> <?php echo $nama ;?>  </td>
                                            <td style="text-align:center"> <?php echo $nip;?></td>
                                            <td style="text-align:center"> <?php echo $tgl_masuk;?></td>
                                            <td style="text-align:left"> <?php echo $puskesmas;?></td>
                                            <td style="text-align:center">
                                               <a href="<?php echo EKIN;?>master/delete_bawahan/<?php echo $id_pegawai.'/'.$id_validator.'/'.$nama_validator;?>" class="btn btn-xs btn-danger" onClick="return confirm('Hapus pegawai  dari validator ini?');">hapus</a>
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
                
               <div class="modal fade" id="defaultModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="defaultModalLabel">Tambah Validator</h4>
                        </div>
                        <div class="modal-body">
                        <form method="post" name="add_validator" action="<?php echo EKIN;?>Master/insert_validator">
                                <label for="Nama Pegawai">Nama</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input  name="name"  class="form-control" placeholder="masukkan nama pegawai" type="text" id="input_nama" autocomplete="off">
                                          <div class="autocomplete"></div>
                                        <input type="hidden" name="id_pegawai" value="" id="id_pegawai">
                                    </div>
                                </div>
                                <label for="Rumpun">Rumpun</label>
                                <div class="form-group">
                                    <div class="form-line">
                                    
                                    <div class="demo-radio-button">
                                            <input name="rumpun" id="radio_1" checked="" type="radio" value="1">
                                            <label for="radio_1">Admen</label>
                                            <input name="rumpun" id="radio_2" type="radio"  value="2">
                                            <label for="radio_2">UKP</label>
                                            <input name="rumpun" id="radio_3" type="radio"  value="3">
                                            <label for="radio_3">UKM</label>
                                           
                           			 </div>
                            
                                   
                                    </div>
                                </div>
                                 <label for="Level">Validator Level</label>
                                <div class="form-group">
                                    <div class="form-line">                                   
                                        <div class="demo-radio-button">
                                                <input name="level" id="radio_4" class="level_validator"  type="radio"  value="1">
                                                <label for="radio_4">1 (higher)</label>
                                                <input name="level" id="radio_5" checked="" class="level_validator" type="radio" value="2">
                                                <label for="radio_5">2 (lower)</label>
                                          
                                         </div>
                            	   </div>
                                </div>
                                
                               
                               
                                     <div class="form-group">
                                        <label>Keterangan</label> <br>
                                        <textarea name="ket" placeholder="puskesmas kel semper barat" class="form-control" style="border:1px solid #DDD; padding:10px;"></textarea>
                                        
                                    </div>
                    
                    
                              <p>&nbsp;</p>
                                
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success waves-effect">SAVE</button>
                            <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                        
                        </form>
                    </div>
                </div>
            </div>
                
            </div>
        </div>
    </section>
    
<?php $this->load->view('ekin/master/footer');?>
   
</body>
</html>
