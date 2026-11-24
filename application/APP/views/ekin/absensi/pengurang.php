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
			$id_pegawai = $this->uri->segment(4);
			$info_update = $this->uri->segment(5);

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
                            <h2>Pengurangan Batas Maksimal Waktu Efektif</h2>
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
                            <form method="post" name="update_pengurang" action="<?php echo EKIN;?>absensi/update_pengurang/<?php echo $id_pegawai;?>">
                                              
                           
                                 <a href="<?php echo EKIN;?>absensi/index" class="btn btn-danger"> <i class="glyphicon glyphicon-arrow-left"></i> Kembali</a>
                                <button type="submit" name="simpan" class="btn btn-success"><i class="glyphicon glyphicon-check"></i> Simpan</button>  
                               <div class="cleaner"></div>     <br>
                               <?php 
                                 
                                 if($info_update=='updated'){
                                 echo ' 
                                  <div class="alert alert-success">
                                      <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span> 
                                      <strong>Success !</strong> data penambahan capaian waktu efektif berhasil diupdate.
                                    </div>';
                                 }
                                 ?>
                                         
                                         
                                      <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                    
                                                        <th style="text-align:center">No.</th>
                                                        <th width="300">Jenis Absensi</th>           
                                                        <th>Jumlah Hari</th>
                                                        <th>Menit Penambah</th>
                                                        <th>Keterangan</th>
                                
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                      $totalHari = 0;
                                                      $totalMenit = 0;
                                                      for($c=0; $c < count($data_pengurangan); $c++)
                                                      {
                                                          
                                                          
                                                          $menit 	 = $data_pengurangan[$c]->menit_penambahan;
                                                          $id 		= $data_pengurangan[$c]->id;
                                                          
                                                          
                                                          $cekRecord = $this->Ekin_model->cekRecord('ts_pengurangan', $id, $id_pegawai, $periode);
                                                          if(!empty($cekRecord))
                                                          {
                                                              $jmlh_hari = $cekRecord[0]->jmlh_hari; 
                                                              $keterangan = $cekRecord[0]->keterangan; 
                                                              
                                                              $menit_total =  $jmlh_hari * $menit;
                                                            
                                                          }else{
                                                              $jmlh_hari = 0;
                                                              $keterangan = '';
                                                              $menit_total = 0;
                                                    
                                                          }
                                                        
                                                         $totalHari = $totalHari +  $jmlh_hari;
                                                         $totalMenit =  $totalMenit +  $menit_total;
														 
														 
														 if($id==4)
														 {
															 //khusus telat atau pulang cepat
															 $title = 'Menit';
														 }else{
															 $title = 'Hari';
														 }
														 
                                                          echo '<tr>
                                                           <input type="hidden" name="id_jenis[]" value="'. $id.'">
                                                                    <td>'.($c+1).'. </td>
                                                                    <td>'.$data_pengurangan[$c]->jenis_absensi.'</td>
                                                                    <td> <input type="number" value="'.$jmlh_hari.'" name="jumlah_hari[]" style="width:50px;"> &nbsp; '.$title.'</td>
                                                                    <td> '. $menit.' menit </td>
                                                                    <td><input type="text" name="keterangan[]" class="form-control" value="'.$keterangan.'"></td>
                                                        
                                                                </tr>';
                                                          }
                                                    ?>
                                                        
                                                 
                                                   <tr>
                                                        <td colspan="2"><strong>Total </strong></td>
                                                        
                                                        <td><strong><?php echo $totalHari;?> hari</strong></td>
                                                        <td><strong><?php echo $totalMenit;?> menit</strong></td>
                                                        <td></td>
                                                        
                                                    </tr>
                                                 </tbody>
                                              </table>
                                        </div>
                                    </div>
                                
                                </form> 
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
