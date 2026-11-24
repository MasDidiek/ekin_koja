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
		  $periode = $bulan.'-'.$tahun;
		  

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
                       <form method="post" name="search" action="<?php echo EKIN;?>absensi/change_date">
                        
                            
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
                        
                        	<div class="body">
                            <h4> <?php echo 'Periode '.getBulan($bulan).' &nbsp;'.$tahun;?></h4>
                            <br><br>
                            
                              <div class="table-responsive">
                        		 <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                   <thead>
                                        <tr>
                                        <th>No.</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Puskesmas</th>
                                        <th>Pengurangan</th>
                                        <th>Penambahan</th>
                                        <th>Status Absen</th>    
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
                                                
                                                $cekAbsen = $this->Ekin_model->select_in('ts_absensi_pegawai', 'id', "WHERE id_pegawai = '$id_pegawai' AND year(tanggal) = '$tahun' AND month(tanggal) = '$bulan' LIMIT 10");
                                                if(!empty($cekAbsen))
                                                {
                                                    $absen = '<span class="label label-success"><i class="glyphicon glyphicon-check"></i> Sudah input</span>';
                                                    $action = '<a href="'.EKIN.'absensi/import_absensi/'.$id_pegawai.'" class="btn btn-xs btn-warning">Update Absen</a>';
                                                }else{
                                                    $absen = '<span class="label label-danger"><i class="glyphicon glyphicon-remove-circle"></i> Belum input</span>';
                                                    $action = '<a href="'.EKIN.'absensi/import_absensi/'.$id_pegawai.'" class="btn btn-xs btn-info">Import Absen</a>';
                                                }
                                                
                                                
                                                $jmlh_hari = $this->Ekin_model->getJumlahHariPengurangan($id_pegawai, $periode);
                                                $jmlh_hari2 = $this->Ekin_model->getJumlahHariPenambahan($id_pegawai, $periode);
                                            
                                        ?>
                                        
                                        <tr>
                                            <td style="text-align:center"><?php echo ($a+1);?></td>
                                           
                                            <td style="text-align:center"> <?php echo $nip;?></td>
                                            <td> <?php echo $nama ;?>  </td>
                                            <td style="text-align:left"> <?php echo $puskesmas;?></td>
                                            <td>  <a href="<?php echo EKIN;?>absensi/pengurang/<?php echo $id_pegawai;?>"><?php echo $jmlh_hari;?> hari</a> </td>
                                            <td>  <a href="<?php echo EKIN;?>absensi/penambah/<?php echo $id_pegawai;?>"><?php echo $jmlh_hari2;?> hari</a> </td>
                                            <td style="text-align:center"><?php echo $absen;?> </td>
                                           
                                            <td style="text-align:center">
                                               <?php echo $action;?>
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
                </div>
                <!-- #END# Task Info -->
             
                </div>
            </div>
                
            </div>
        </div>
    </section>

    
<?php $this->load->view('ekin/master/footer');?>

   

</body>

</html>
