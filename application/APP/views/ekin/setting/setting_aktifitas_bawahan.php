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
                            <h2>Setting Aktifitas Bawahan</h2>
                       </div>


                        	<div class="body">
                             <p>
                              <a href="<?php echo EKIN;?>setting/add_bawahan" class="btn btn-primary pull-right">Tambah Bawahan</a>
                            </p>

                            <div class="cleaner"></div>
                            <br> <br>
                              <div class="table-responsive">
                        		 <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center">#</th>
                                            <th width="150">NIP</th>
                                            <th>Nama</th>
                                            <th>Jabatan/Unit Kerja</th>
                                            <th style="text-align:center">Jumlah Aktivitas</th>
                                            <th style="text-align:center"> Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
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

                                        <tr>
                                            <td style="text-align:center"><?php echo ($i+1);?></td>
                                            <td> <?php echo  $nip;?></td>
                                            <td><a href="<?php echo EKIN;?>Master/detail_pegawai/<?php echo $id_pegawai.'/'.url_title($nama);?>"> <?php echo $nama ;?></a>  </td>
                                            <td> <?php echo  $jabatan;?> / <?php echo $rumpun_kerja;?></td>
                                             <td style="text-align:center">  <?php echo $numAktifitas;?> </td>
                                             <td style="text-align:center">

                                               <a href="<?php echo EKIN;?>master/listKegiatan/<?php echo $id_pegawai;?>" class="btn btn-warning btn-xs">
                                                   Add  / Edit aktifitas
                                                 </a>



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


 <!-- Large Size -->
            <div class="modal fade" id="largeModal" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="largeModalLabel">Modal title</h4>
                        </div>
                        <div class="modal-body  list_kegiatan">
                       	 <!--view list kegiatan-->
                        </div>
                        <div class="modal-footer">
                            <a href="<?php echo EKIN;?>setting/setting_aktifitas_bawahan"  class="btn btn-link waves-effect">SAVE CHANGES</a>
                            <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                    </div>
                </div>
            </div>



<?php $this->load->view('ekin/master/footer');?>


 <script>

		   function listKegiatan(idPegawai)
		   {
			   $("#id_pegawai").val(idPegawai);
			  $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Master/listKegiatan",
					 data:"id_pegawai="+idPegawai,
					 success: function(msg){

						  $(".list_kegiatan").html(msg);

					 }
				  });


		   }

		     function aktifitas_pegawai(idPegawai)
		   {
			   $("#id_pegawai").val(idPegawai);
			  $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Master/listKegiatanPegawai",
					 data:"id_pegawai="+idPegawai,
					 success: function(msg){

						  $(".list_kegiatan").html(msg);

					 }
				  });




		   }



 </script>

</body>

</html>
