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
                            <h2>MASTER PEGAWAI</h2>
                        </div>
                                        
                        <div class="body">
                           
                                                
                                  <div style="width:100%; height:50px; padding:5px; background:#FFF;">
                                    <select name="jabatan" class="form-control pull-left" id="jabatan" style="width:15%; font-size:12px; margin-right:20px">
                                        <option value="0">--Jabatan--</option>
                                        <option value="0">Semua</option>
                                           
                                          <?php
                            
                                          for ($a=0; $a < count($mst_jabatan) ; $a++) { 
                                                $id_jab = $mst_jabatan[$a]->id;
                                                $selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true
                                            
                                                echo ' <option value="'.$id_jab.'" '.$selectd.'>'.$mst_jabatan[$a]->nama.'</option>';
                                          }
                                        ?>
                                        
                                      </select>
                                      
                                        <select name="id_puskesmas"  class="form-control pull-left" style="width:23%; font-size:12px; margin-right:20px">
                                            <option value="0">--Lokasi Kerja--</option>
                                            <option value="0">Semua</option>     
                                          <?php
                    
                                          for ($c=0; $c < count($mst_puskesmas) ; $c++) { 
                                                $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                                                $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                                                echo ' <option value="'.$idpuskes.'" '.$selectd1.'>'.$mst_puskesmas[$c]->nama.'</option>';
                                          }
                                        ?>
                                       </select>
                                   
                                   
                                    <select name="rumpun"  class="form-control pull-left" id="rumpun" style="width:15%; font-size:12px; margin-right:20px">
                                        <option value="0">--Rumpun Kerja--</option>
                                        <option value="0">Semua</option>
                                        <option value="1">Admen</option>
                                        <option value="2">UKP</option>
                                        <option value="3">UKM</option>
                                    
                                    </select>
                                    
                         
                                  
                                    <a href="<?php echo EKIN;?>Master/add_pegawai" class="btn btn-info pull-right">
                                        <i class="glyphicon glyphicon-plus"></i> Tambah Pegawai</a> 
                                            
                                  </div> 
                                  
                                  
                                <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                    	  <tr>
                                                <th>No.</th>
                                                <th>NIP</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th>Puskesmas</th>
                                                <th>Rumpun Kerja</th>
                                                <th>Action</th>	
                                               
                                         </tr>
                                    </thead>
                                   
                                    <tbody>
                                         <?php
                        
                                                  for ($a=0; $a < count($datalist) ; $a++) { 
                                                      # code...
                                               
                                                        $id_pegawai      = $datalist[$a]->id_pegawai;
                                                        $nama      = $datalist[$a]->nama;
                                                        $nip      = $datalist[$a]->nip;
                                                        $puskesmas      = $datalist[$a]->puskesmas;
                                                        $tgl_masuk      = $datalist[$a]->tgl_masuk;
                                                        $jabatan      = $datalist[$a]->jabatan;
														$rumpun      = $datalist[$a]->rumpun;
														
														if($rumpun==0)
														{
															$rumpun_kerja = 'Semua';
														}else if($rumpun==1){
															$rumpun_kerja = 'Admen';
														}else if($rumpun==2){
															$rumpun_kerja = 'UKP';
														}else{
															$rumpun_kerja = 'UKM';
														}
                                                    
                                                    
                                                ?>
                                                
                                                <tr>
                                                    <td style="text-align:center"><?php echo ($a+1);?></td>
                                                   
                                                    <td style="text-align:center"> <a href="<?php echo EKIN;?>master/detail_pegawai/<?php echo $id_pegawai;?>"> <?php echo $nip;?></a></td>
                                                    <td> <a href="<?php echo EKIN;?>master/detail_pegawai/<?php echo $id_pegawai;?>"><?php echo $nama ;?> </a> </td>
                                                    <td>   <?php echo $jabatan ;?></td>
                                                    <td style="text-align:left"> <?php echo $puskesmas;?></td>
                                                    <td>   <?php echo $rumpun_kerja ;?></td>
                                                    <td style="text-align:center">
                                                     <a href="<?php echo EKIN;?>master/edit_pegawai/<?php echo $id_pegawai;?>" class="btn btn-success btn-xs">Edit</a>
                                                    </td>
                                             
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
