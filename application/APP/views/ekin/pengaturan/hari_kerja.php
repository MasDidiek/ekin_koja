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
		  $arrayBulan = array_bulan();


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
                            <h2>Setting Hari/jam kerja</h2>
                       </div>
                       
                       
                        <div class="cleaner"></div>
                        <br><br>
                        
                        	<div class="body">
                                       <div style="width:100%; height:50px; padding:5px; background:#FFF;">
                                      <button type="button" class="btn btn-info waves-effect pull-right" data-toggle="modal" data-target="#mdModal">Tambah</button>
                                            
                                  </div> 
                               <div class="cleaner"></div>
                               <p>&nbsp;</p>
                            <br><br>
                            
                              <div class="table-responsive">
                        		 <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                   <thead>
                                        <tr>
                                          <th scope="col" style="text-align:center">No</th>
                                          <th>Bulan</th>
                                          <th scope="col" style="text-align:center">Jumlah Hari</th>
                                          <th scope="col" style="text-align:center">Jam Kerja Perhari</th>
                                          <th scope="col" style="text-align:center">Batas Maksimal</th>
                                          <th scope="col" style="text-align:center">Action</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        
                                          for($a=0; $a < count($datalist); $a++)
                                          {
                                                $id = $datalist[$a]->id;
                                                $bulan = $datalist[$a]->bulan;
                                                $tahun = $datalist[$a]->tahun;
                                                $jumlah_hari = $datalist[$a]->jumlah_hari;
                                                $jam_kerja_perhari = $datalist[$a]->jam_kerja_perhari;
                                                
                                                $batas_max= $jumlah_hari*$jam_kerja_perhari;
                                                echo '
												 <tr>
													  <th style="text-align:center">'.($a+1).'</th>
													  <td>'.getBulan($bulan).'  '.$tahun.' </td>
													  <td style="text-align:center">'.$jumlah_hari.'</td>
													  <td style="text-align:center">'.$jam_kerja_perhari.'</td>
													  <td style="text-align:center">'.$batas_max.' menit</td>
													
													  <td style="text-align:center">
														 <button type="button" class="btn btn-success btn-xs" onClick="getDataEdit('.$id.');"  data-toggle="modal" data-target="#mdModal">Edit</button>
														 <a href="'.EKIN.'pengaturan/hapus_setting/'.$id.'" class="btn btn-danger btn-xs" onClick="return confirm(\'Apakah anda ingin menghapus record ini?\');">
															Hapus
														 </a>
													  </td>
													</tr>  ';
                                                  
                                          }
                                          
                                        
                                      ?>
                                       
                                        
                                        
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

      <!-- For Material Design Colors -->
            <div class="modal fade" id="mdModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="defaultModalLabel">Tambah Hari Kerja</h4>
                        </div>
                        <div class="modal-body">
                          <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>pengaturan/insert_jamkerja">
                            
                             
                              <p>
                               
                                   
                                        <label>Bulan</label>
                                                                 
                                            <select name="periode_bulan" class="form-control">
											  <?php
                                                for($b=0; $b < 13; $b++)
                                                {
                                                
                                                    echo ' <option value="'.$b .'">'.$arrayBulan[$b] .'</option>';	
                                                }
                                              ?>
                                             
                                            </select>
                               <br>
                                        <label>Tahun</label>
                                                                  
                                         <select name="periode_tahun" class="form-control">
										  <?php
                                            for($c=2018; $c < 2025; $c++)
                                            {
                                                echo ' <option value="'.$c .'">'.$c .'</option>';	
                                            }
                                          ?>
                                        </select>
                                      
                               <br>
                                        <label>Jumlah Hari</label>

										  <select name="jumlah_hari" class="form-control" style="width:130px">
										  <?php
                                            for($d=10; $d < 31; $d++)
                                            {
                                                echo ' <option value="'.$d .'">'.$d .'</option>';	
                                            }
                                          ?>
                                        </select>
                                    
                                  
                              </p>
         
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success waves-effect">SIMPAN</button>
                            <button type="button" class="btn  waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                         </form>   
                    </div>
                </div>
            </div>

<?php $this->load->view('ekin/master/footer');?>

   <script>
        function getDataEdit(id)
		{
			  $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>pengaturan/edit_setting',
                     data: "id="+id,
                     success: function(msg) {             
                        $(".modal-content").html(msg);
                     }
                 })
                 return false;
		}
  </script>
   

</body>

</html>
