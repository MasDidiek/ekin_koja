<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<?php  $err= $this->uri->segment(3);?>
<style>
    .list-pertanyaan
	{
		background:#F8F8F8;
		padding:10px 20px;
		margin-bottom:5px;
		margin-left:-30px;
		font-size:14px;
	}
	.ques
	{
		list-style:decimal;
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
		  	$id_pegawai 	= $this->uri->segment(3);
			$tahun 			= $this->session->userdata('periode_tahun');
			$bulan 			= $this->session->userdata('periode_bulan');
			if($bulan=='')
			{
				$tahun = date('Y');
				$bulan = date('m');
			}
		    $date = $bulan.'-'.$tahun;
			$bln = str_replace("0", "", $bulan);
			$WHERE = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bln AND periode_tahun = $tahun";

		//	echo $WHERE;
			$getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
			$total = $getDataPenilaian[0]->total;
		   $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
			$id_pegawai =	$data_pegawai[0]->id_pegawai;
			$nama =	$data_pegawai[0]->nama;
			$nip =	$data_pegawai[0]->nip;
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
			if ($photo <> '')
			{
				$image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="80">';
			}else{
				$image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="80">';
			}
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
                            <h2>Penilaian Perilaku</h2>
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
                                <div class="body">
                                         <div class="alert alert-danger">
                                            <strong>Petunjuk Pengisian : </strong><br>
                                            <p>Anda akan menghadapi pernyataan yang berkaitan dengan perilaku rekan/bawahan Anda.<br>
                                            Pilihlah skor angka yang paling menggambarkan perilaku
                                            rekan/bawahan Anda dalam melaksanakan tugasnya.
                                           </p>
                                           <p>
                                            Skor dimulai dari angka 1 sampai dengan angka 10<br>
                                            (+) : Skor 1 menunjukkan nilai yang paling rendah.
                                            Sedangkan skor 10 menunjukkan nilai yang paling tinggi.<br>
                                            (-) : Skor 1 menunjukkan nilai yang paling tinggi.
                                            Sedangkan skor 10 menunjukkan nilai yang paling rendah. </p>
                                          </div>
                           					  <a href="<?php echo EKIN;?>penilaian/index" class="btn btn-danger btn-sm">
                                             	 <i class="glyphicon glyphicon-arrow-left"></i>  Kembali
                                              </a>
                                              <div class=" cleaner"></div>
                                              <br><br>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="card">
                                                        <div class="header">
                                                             <h2>
                                                                <?php echo $nama;?> <small><?php echo $nip;?> </small>
                                                             </h2>
                                                        </div>
                                                        <div class="body">
                                                         <h4>
                                                                Periode  <?php echo getBulan($bulan);?> <?php echo $tahun;?> <br> <br><h5>Hasil Penilaian Perilaku</h5>
                                                            </h4>
															                                <?php
																														  if($total=='')
																														  {
																															  echo '
																															  <p class="col-pink">Belum ada pernilaian perilaku untuk bulan
																															   <strong>
																															  '.getBulan($bulan). ' &nbsp;'.$tahun.' !!!</strong>
																															   </p>
																															 ';
																														  }else{
																															  $hasil = ($total/250)*10;
																															  echo  '<h5>Total Poin : <strong> '.$total.'</strong></h5>
																															    <h4 style="color:#1ab394">Total Penilaian : <strong> '.$hasil.'</strong></h4> ';
																														  }
																														?>
                                                        </div>
                                                    </div>
                                                </div>
                                               <div class="cleaner"></div>
                                               <br>
                                               <div>
                                                  <h4 class="alert-heading"><strong>Hasil Penilaian Perilaku</strong></h4>
                                                  <p>
                                                  </p>
                                                </div>
                                            <form method="post" action="<?php echo EKIN;?>penilaian/simpan_penilaian/<?php echo $id_pegawai;?>" name="penilaian">
                                              <?php
																							    //print_array($penilaian);
																								$alert = array('info','success','warning','danger','info');
																							    for($a=0; $a < count($datalist); $a++)
																								{
																									 $id_kat = $datalist[$a]->id;
																									 $daftar = $this->Ekin_model->select_in("daftar_pertanyaan", "*", "WHERE id_kategori = $id_kat");
																									echo '
																									  <div class="alert alert-'.$alert[$a].'">
																									      <strong>'.$datalist[$a]->nama.'</strong>
																									  </div>
																									  <ul style="margin:20px 0;">';
																									  for($i=0; $i < count($daftar); $i++)
																									  {
																										  $pertanyaan = $daftar[$i]->pertanyaan;
																										  $id         = $daftar[$i]->id;
																										  $jns_item   = $daftar[$i]->jns_item;
																										  $getJawaban  = $this->Ekin_model->getJawaban($id_pegawai, $id, $bulan, $tahun );



																										  if($jns_item==1)
																										  {
																											  $jns = '(+)';
																										  }else{
																											   $jns = '(-)';
																										  }
																										  echo '<div class="list-pertanyaan">
																											  <li class="ques"> Pertanyaan : '.$pertanyaan .' <br>
																												 Jenis Item &nbsp; :  '. $jns .'
																											  </li>
																										  </div>
																										  <div class="demo-radio-button">';
																										  for($p=1; $p < 11; $p++)
																										  {
																											  if($getJawaban ==$p)
																											  {
																												  $selec = 'checked="checked"';
																											  }else{
																												  $selec = '';
																											  }
																											  echo '
																												<input name="jawaban'.$id.'" type="radio" id="radio_'.$id.'_'.$p.'"  '.$selec.' value="'.$p.'">
																												<label for="radio_'.$id.'_'.$p.'">'.$p.'</label>
																												';
																										  }
																										 echo '</div>';
																									  }
																									  echo ' </ul>';
																								}
																							  ?>
                                             <p>&nbsp; </p>
                                              <button type="submit" name="simpan data" class="btn btn-success">Simpan</button>
											</form>
                                        </div>
                                </div>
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
