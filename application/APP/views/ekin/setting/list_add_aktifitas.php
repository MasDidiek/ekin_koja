<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">

</head>
<?php  $err= $this->uri->segment(3);?>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script>
        $(document).ready(function() {
             $('.btn-success').click(function() {
				 var id = $(this).val();
				 var explod = id.split('/');
				 var id_pegawai = explod[0];
				 var id_aktifitas = explod[1];
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/insert_aktifitas_rutin_pegawai',
                     data: "id_pegawai="+id_pegawai+"&id_aktifitas="+id_aktifitas,
                     success: function(msg) {
                      	  $(".info_add_aktifitas").show();
                          $("#"+id_aktifitas).fadeOut(500);
						  
						  setTimeout( function ( ) { $(".info_add_aktifitas").fadeOut(); }, 5000 ); //displays msg in 10 seconds
						 
						  $("#list_table_kegiatan").html(msg);
                     }
                 })
                 return false;
             });
			 $('.btn-warning').click(function() {
				 var id_aktifitas_hapus = $(this).val();
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/delete_aktifitas',
                     data: "id_aktifitas="+id_aktifitas_hapus,
                     success: function(msg) {
						  $(".info_remove_aktifitas").show();
                          $("."+id_aktifitas_hapus).fadeOut(500);
						  setTimeout( function ( ) { $(".info_remove_aktifitas").fadeOut(); }, 5000 ); //displays msg in 10 seconds
						 // alert('sukses');
                     }
                 })
                 return false;
             });
        });
  </script>
  
  <style>
  .info_add_aktifitas
  {
	  width:400px;
	  height:auto;
	  padding:15px 20px;
	  background:#333;
	  color:#FFF;
	  border:1px solid #999;
	  left:40%;
	  top:150px;
	  position:fixed;
	  z-index:999;
	  display:none;
  }
  
  
  .info_remove_aktifitas
  {
	  width:400px;
	  height:auto;
	  padding:15px 20px;
	  background:#E44649;
	  color:#FFF;
	  border:1px solid #999;
	  left:40%;
	  top:150px;
	  position:fixed;
	  z-index:999;
	  display:none;
  }
  
  
  
  </style>
<body class="theme-cyan">
    <!-- Page Loader -->
 <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-cyan">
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
   
    <?php 
	$this->load->view('ekin/master/navbar');
	$this->load->view('ekin/master/left_sidebar');
	?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
     	<?php
			$id_pegawai =	$data_pegawai[0]->id_pegawai;
			$nama =	$data_pegawai[0]->nama;
			$nip =	$data_pegawai[0]->nip;
			$jabatan =	$data_pegawai[0]->nama_jabatan;
			$puskesmas =	$data_pegawai[0]->puskesmas;
			$photo =	$data_pegawai[0]->photo;
			$rumpun      = $data_pegawai[0]->rumpun;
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
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>Tambah Aktifitas Pegawai</h2>
                       </div>
                           <div class="body">
                            <div class="cleaner"></div>
                            <table>
                                <tr>
                                    <td width="100">NIP</td>
                                    <td width="50">:</td>
                                    <td><strong><?php echo $nip;?></strong></td>
                                </tr>
                                <tr height="30">
                                    <td>Nama</td>
                                    <td>:</td>
                                    <td><strong><?php echo $nama;?></strong></td>
                                </tr>
                                 <tr>
                                    <td>Jabatan</td>
                                    <td>:</td>
                                    <td><?php echo $jabatan;?></td>
                                </tr>
                                <tr height="30">
                                    <td>Lokasi Kerja</td>
                                    <td>:</td>
                                    <td><?php echo $puskesmas;?></td>
                                </tr>
                                <tr>
                                    <td>Rumpun</td>
                                    <td>:</td>
                                    <td><?php echo $rumpun_kerja;?></td>
                                </tr>
                            </table>
                            <br>
                            <p>
                              <a href="<?php echo EKIN;?>setting/setting_aktifitas_bawahan" style="margin-right:5px;" class="btn btn-danger">Kembali</a>
                            </p>
						  <a href="<?php echo EKIN;?>setting_aktifitas/add_aktifitas" type="button" class="btn btn-info waves-effect pull-right" >Tambah Aktifitas</a>
                          
                     		
                                
                            <br> <br>
                            	<div class="info_add_aktifitas">
                                  <strong>Success!</strong> aktifitas berhasil ditambahkan.
                                </div>
                                
                                <div class="info_remove_aktifitas">
                                  <strong>Success!</strong> aktifitas berhasil dihapus.
                                </div>
                                
                                
                                
                            <label>Pilih Aktifitas</label>
                           	 <div class="table-responsive">
                                       <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Aktifitas</th>
                                                        <th>Edit</th>
                                                        <th>Action</th>
                                                    </tr>
                                                   </thead>
                                                          <tbody>
                                                            <?php
                                                             //print_array($list_kegiatan);
                                                              for ($a=0; $a < count($list_kegiatan) ; $a++) {
                                                                    $id_aktifitas = $list_kegiatan[$a]->id;//id_aktifitas
                                                                    $cekKegiatan = $this->Ekin_model->cekKegiatan($id_aktifitas, $id_pegawai);
                                                                    $waktu = $list_kegiatan[$a]->waktu;//id_aktifitas
                                                                    if($cekKegiatan==false)
                                                                    {
                                                                         echo '
																		 <tr id="'.$id_aktifitas.'">
																			 <td style="text-align:center" width="11%">
																			   '.($a+1).'
																			 </td>
																			  <td>'.$list_kegiatan[$a]->nama_kegiatan.' (<span class="text-red">'.$list_kegiatan[$a]->waktu.' menit</span>)</td>
																			  <td style="text-align:center" width="11%">
																				<a href="'.EKIN.'setting_aktifitas/edit_aktifitas/'.$id_aktifitas.'" class="btn bg-blue waves-effect btn-xs">Ubah</a>
																			 </td>
																			 <td style="text-align:center" width="11%">
																				 <button type="button" class="btn btn-success btn-xs" value="'.$id_pegawai.'/'.$id_aktifitas.'" data-placement-from="top" data-placement-align="center" data-animate-enter="" data-animate-exit="" data-color-name="bg-black">
																					 Tambahkan
																				</button>
																			 </td>
																		</tr>';
                                                                    }
                                                              }
                                                            ?>
                                                        </tbody>
                                            </table>
                                            <hr>
                                            <p>
                                             <h4>List Aktifitas Harian Pegawai</h4>
                                            </p>
                                            <table class="table table-bordered table-striped table-hover" id="list_table_kegiatan">
                                                <thead>
                                                    <tr>
                                                    	<th>No</th>
                                                        <th>Nama Aktifitas</th>
                                                        <th style="text-align:center">Waktu</th>
                                                        <th style="text-align:center">Action</th>
                                                    </tr>
                                                   </thead>
                                                  <tbody>
														<?php
                                                            for ($a=0; $a < count($list_kegiatan_pegawai) ; $a++) {
                                                                $id_aktifitas_pegawai   = $list_kegiatan_pegawai[$a]->id;
                                                                $waktu 			= $list_kegiatan_pegawai[$a]->waktu;
                                                                echo '
                                                                 <tr class="'.$id_aktifitas_pegawai.'">
                                                                    <td>'.($a+1).'</td>
                                                                     <td style="font-weight:100">'.$list_kegiatan_pegawai[$a]->nama_kegiatan.'</td>
                                                                     <td style="text-align:center; font-weight:100">'.$list_kegiatan_pegawai[$a]->waktu.' menit </td>
                                                                     <td style="text-align:center; font-weight:100">
                                                                       <button type="button" class="btn btn-warning btn-xs" value="'.$id_aktifitas_pegawai.'">
                                                                            Hapus
                                                                        </button>
                                                                     </td>
                                                                </tr>';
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
                </div>
            </div>
            </div>
        </div>
    </section>

		
       <?php $this->load->view('ekin/master/footer');?>
     
        
        
        
</body>
</html>
