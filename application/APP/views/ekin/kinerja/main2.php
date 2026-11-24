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
	
		  

		  $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');

		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m');
		  }
		  
		  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
		  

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
                            <h2>Penilaian Kinerja</h2>
                       </div>
                       
                       <br>
                        <form method="post" name="search" action="<?php echo EKIN;?>penilaian/change_date">
                        
                            
                            <select name="periode_bulan" class="form-control" style="width:150px; float:left; margin:0 10px">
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
                        
                            <select name="periode_tahun" class="form-control" style="width:120px; float:left;  margin-right:5px">
                              <?php
                                for($c=2018; $c < 2025; $c++)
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
                        
                
                         <button type="submit"  class="btn  btn-info">
                             Submit
                          </button>
                         
                        
                        </form>
                        
                        <div class="cleaner"></div>
                        <br><br>
                     </div>
                                        
                        <div class="body">
                        
                            <?php
							     for ($i=0; $i < count($data_pegawai); $i++) {
                                            # code...
                                        $id_pegawai =	$data_pegawai[$i]->id_pegawai;
                                        $nama =	$data_pegawai[$i]->nama;
                                        $nip =	$data_pegawai[$i]->nip;
                                        $jabatan =	$data_pegawai[$i]->jabatan;
                                        $puskesmas =	$data_pegawai[$i]->puskesmas;
                                        $photo =	$data_pegawai[$i]->photo;
                                        
                                        $aktifitas    = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
                                        
                                        $numAktifitas = count($aktifitas);
                                        
                                        if ($photo <> '')
                                        {
                                            $image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="80">';
                                        }else{
                                            $image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="80">';
                                        }
                                  ?>      
                           			<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="card">
                                            <div class="header">
                                                <h2>
                                                    <?php echo $nama;?> <small><?php echo $jabatan;?> - <strong><?php echo $nip;?></strong></small>
                                                </h2>
                                                <ul class="header-dropdown m-r--5">
                                                    <li class="dropdown">
                                                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                                            <i class="material-icons">more_vert</i>
                                                        </a>
                                                        <ul class="dropdown-menu pull-right">
                                                            <li><a href="javascript:void(0);" class=" waves-effect waves-block">Action</a></li>
                                                            <li><a href="javascript:void(0);" class=" waves-effect waves-block">Another action</a></li>
                                                            <li><a href="javascript:void(0);" class=" waves-effect waves-block">Something else here</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="body">
                                                <div class="photo-pegawai">
                                               	 <?php echo $image;?>
                                               	</div>
                                                
                                            <?php echo ' 
													
											                   
                                                <div class="info-aktivitas">
												
													<h6>Periode '.getBulan($bulan).' &nbsp;'.$tahun.'</h6>
													<br>
                                                	 <a href="'.EKIN.'penilaian/aktivitas/'.$id_pegawai.'"  class="btn btn-sm btn-primary" style="margin-right:5px;">
                                                 <i class="glyphicon glyphicon-transfer"></i>  Aktivitas  </a> 
                                                 <a href="'.EKIN.'penilaian/perilaku/'.$id_pegawai.'"  class="btn btn-sm btn-success">
                                                	 <i class="glyphicon glyphicon-thumbs-up"></i> Perilaku </a>  &nbsp; 
                                                 <a href="'.EKIN.'penilaian/capaian/'.$id_pegawai.'"  class="btn btn-sm btn-warning">
                                                 <i class="glyphicon glyphicon-stats"></i> Capaian </a>
                
                                                </div>
												';
												?>
                                                
                                                <div class="cleaner"></div>
                                            </div>
                                        </div>
                                    </div>
                        
                        	<?php  }   ?>
                        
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
