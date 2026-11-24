<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('master/meta'); ?>



  <link rel="shortcut icon" href="images/favicon.png" />
  <style>

  .hari_tanggal
  {
	  border-top:1px solid #CCC;
	  border-left:1px solid #CCC;
	  border-right:1px solid #CCC;
	  padding:10px;
  }

  .weekday
  {

	   color:#2B5390
  }


  .weekend
  {

	  color:#A41C1F;
  }

	table tr th{
		font-weight:bold !important;
		font-size:14px !important;
		background:#EBEBEB;
	}

	.list-kinerja{
		background:#FFF;
		width:100%;
		height:auto;
		margin-bottom:20px;

	}

	.date-box{
		width:100%;
		padding:10px;
		background:#FFF;
		color:#333;
		border-bottom:1px solid #CCC;
		margin-bottom:10px;
		text-align:right;
	}

	.label{
		padding:3px;
		color:#FFF;
		font-size:12px;
	}
	.label-warning{
		background:#DF9202;
	}
	.label-danger{
		background:#E05E60;
	}
	.label-success{
		background:#43BF41;
	}
	.mybtn{
		background:#EEE;
		padding:6px 10px;
		font-size:14px;
		display:inline-block;
		margin-bottom:10px;
		border-radius:3px;
		float:right;
		margin-left:5px;
		text-decoration:none;
	}

	.edit{
		background:#2A9F01;
		color:#FFF;
		border:1px solid #159813;
	}

	.hapus{
		background:#C32F32;
		color:#FFF;
		border:1px solid #BF2426;
	}

	.utama{
		background:#3285C9;
		color:#FFF;
		border:1px solid #09548A;
	}

	.utama:hover{
		background:#09548A;
		color:#FFF;
		border:1px solid #09548A;
		text-decoration:none;
	}

	.tambahan{
		background:#F1F1F1;
		color:#333;
		border:1px solid #CCC;
	}

	.tambahan:hover{
		background:#DDD;
		color:#144F8E;
		border:1px solid #CCC;
		text-decoration:none;
	}

	.w3-light-grey{
		background-color:#E9E9E9;
		color:#3B3B3B;

	}

	.w3-red{
		background:#D13032;
		color:#FFF;
		text-align:center;
		padding:5px;
	}

	.w3-orange{
		background:#F39F26;
		color:#FFF;
		text-align:center;
		padding:5px;
	}

	.w3-green{
		background:#21AF35;
		color:#FFF;
		text-align:center;
		padding:5px;
	}

	.disabled{
	    border:1px solid #DDD;
	    background:#EEE;
	    color:#666;
	}
</style>
</head>
<body>



  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
          <a class="navbar-brand brand-logo" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/new_logo.PNG" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-sort-variant"></span>
          </button>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-4 w-100">
          <li class="nav-item nav-search d-none d-lg-block w-100">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="search">
                  <i class="mdi mdi-magnify"></i>
                </span>
              </div>
              <input type="text" class="form-control" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <?php
            $this->load->view('master/top_profile');
        ?>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">

      <?php  $this->load->view('master/new_menu');


		$id_pegawai = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun 		= $this->session->userdata('periode_tahun');
		$bulan 		= $this->session->userdata('periode_bulan');
		$arrayBulan = array_bulan();



		$periode = $tahun.'-'.$bulan;

		$fullDate = $periode.'-01';
		$newPeriode = date('Y-m', strtotime($fullDate));

		$jamkerja = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
		$totalInputan = $this->master_model->getInputanPerbulan($id_pegawai, $newPeriode);

		$persen = round(($totalInputan/$jamkerja)*100);
		if($persen > 100){
			$width_persen = 100;
		}else{
			$width_persen = $persen;
		}

		if($width_persen <= 20){
			$class_bar = 'w3-red';
		}else if($width_persen > 20 && $width_persen < 90){
			$class_bar = 'w3-orange';
		}else{
			$class_bar = 'w3-green';
		}


		 ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">

          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Input Kinerja Harian</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="fa fa-home"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Data Kinerja Harian</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">

                </div>
              </div>
            </div>
          </div>


          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                 <strong> Periode :</strong>
				   <p>
						<form method="post" name="search" action="<?php echo EKIN;?>kinerja/change_date">

							<select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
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
							<select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
							<?php
								for($c=2019; $c < 2025; $c++)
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
						<button type="submit"  class="btn btn-primary">
							Submit
						</button>
					</form>
					</p>


                 <br><br>

                 <h3>Input Kinerja : </h3>
                 <?php echo rupiah($totalInputan);?>/<?php echo rupiah($jamkerja) ;?>
                 <div class="w3-light-grey">
                  <div class="w3-container <?php echo $class_bar;?>" style="width:<?php echo $width_persen;?>%"><?php echo $persen;?>%</div>
                </div>

                  <br>

                  <?php
				  	//print_array($DataKinerja);

				     $totalKinerjaHarian = 0;
				     $tgl_penutupan   = 18; // diatas tanggl itu, ga bisa input ekinerja
				     $bulan_penutupan = date('m');
				     $tgl_now = date('d');

				     //echo $bulan;

					 for($a=0; $a < 31; $a++){
						 $no = $a+1;
						 $tgl = $no.'-'.$bulan.'-'.$tahun;

						 $format_db = format_db($tgl);
						 $hari = format_hari($format_db);

						 if($hari=='Sabtu' || $hari=='Minggu')
						 {
							$dateColor = 'weekend';
						 }else{
							$dateColor = 'weekday';
						 }

						if($bulan == $bulan_penutupan){



						     $btn_action = ' <a href="'.EKIN.'kinerja/input_aktifitas_tambahan/'.$format_db.'"  class="mybtn tambahan">
        										 <i class="mdi mdi-pencil mr-2"></i>Tambahan
        									  </a>


        									 <a href="'.EKIN.'kinerja/input_aktifitas_utama/'.$format_db.'"  class="mybtn utama">
        										<i class="mdi mdi-pencil mr-2"></i>Utama
        									 </a>
        									 ';

						}else if($bulan > $bulan_penutupan){
						      $btn_action = '
									 <button type="button"  class="mybtn disabled">
										 <i class="mdi mdi-pencil mr-2"></i>Tambahan
									  </button>


									  <button type="button"  class="mybtn disabled">
										<i class="mdi mdi-pencil mr-2"></i>Utama
									 </button>';
					    }else{


					                 $btn_action = ' <a href="'.EKIN.'kinerja/input_aktifitas_tambahan/'.$format_db.'"  class="mybtn tambahan">
    										 <i class="fa fa-plus"></i> Tambahan
    									  </a>


    									 <a href="'.EKIN.'kinerja/input_aktifitas_utama/'.$format_db.'"  class="mybtn utama">
    										<i class="fa fa-pencil"></i> Utama
    									 </a>
    									 ';

						   /*
						   if($tgl_now > $tgl_penutupan)
						   {
						       $id_pegawai   = $this->session->userdata('id_user');



						           $btn_action = '
									 <button type="button"  class="mybtn disabled">
										 <i class="mdi mdi-pencil mr-2"></i>Tambahan
									  </button>


									  <button type="button"  class="mybtn disabled">
										<i class="mdi mdi-pencil mr-2"></i>Utama
									 </button>';




						   }else{

					                 $btn_action = ' <a href="'.EKIN.'kinerja/input_aktifitas_tambahan/'.$format_db.'"  class="mybtn tambahan">
    										 <i class="mdi mdi-pencil mr-2"></i>Tambahan
    									  </a>


    									 <a href="'.EKIN.'kinerja/input_aktifitas_utama/'.$format_db.'"  class="mybtn utama">
    										<i class="mdi mdi-pencil mr-2"></i>Utama
    									 </a>
    									 ';
						   }
						   */
						}




						 echo '<div class="list-kinerja">
						 			<div class="date-box">
										<strong class="'.$dateColor.'">'.$hari.', '.format_full($tgl).'</strong>
									</div>

								        '.$btn_action.'

									 <table class="table table-bordered">
										<thead>
											<tr>
												<th style="text-align:center">No.</th>
												<th width="180" style="text-align:center">Waktu</th>
												<th>Kegiatan</th>
												<th>Deskripsi Pekerjaan</th>
												<th>Volume</th>
												<th>Total</th>
												<th width="80" style="text-align:center">Status</th>
												<th style="text-align:center"  width="170">Action</th>

											</tr>
										</thead>';

										echo '
											<tbody>';

												for($i=0; $i < count($DataKinerja); $i++){
													$tgl_ekin 		= $DataKinerja[$i]->tgl;
													$id 			= $DataKinerja[$i]->id;
													$nama_kegiatan  = $DataKinerja[$i]->nama_kegiatan;
													$waktu 			= $DataKinerja[$i]->waktu;
													$ket 			= $DataKinerja[$i]->ket;
													$volume 		= $DataKinerja[$i]->volume;
													$status         = $DataKinerja[$i]->status;
													$jns_kegiatan 		= $DataKinerja[$i]->jns_kegiatan;

													$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');

													$jam_mulai 			= $DataKinerja[$i]->jam_mulai;
													$jam_selesai 			= $DataKinerja[$i]->jam_selesai;
													$jam = format_jam($jam_mulai).' - '.format_jam($jam_selesai);




													if($status==0)
													{
														 $flag = '<div class="label label-warning" id="status_valid_'.$id.'">Belum</div>';
													}elseif($status==1){
													 	$flag = '<div class="label label-success" id="status_valid_'.$id.'">Disetujui</div>';
													}else{
														 $flag = '<div class="label label-danger" id="status_valid_'.$id.'">Ditolak</div>';
													}




													if($tgl_ekin == $format_db){
														$totalHarian = $waktu*$volume;
												        $totalKinerjaHarian = $totalKinerjaHarian +$totalHarian;
														$list_no = $i+1;
														echo '<tr>
																<td style="text-align:center">'.$list_no.'</td>
																<td style="text-align:center">'.$jam.'</td>
																<td><strong>'.$jns.'</strong><br> '.$nama_kegiatan.' ('.$waktu.')</td>
																<td>'.$ket.'</td>
																<td style="text-align:center">'.$volume.'</td>
																<td style="text-align:center">'.$totalHarian.'</td>
																<td style="text-align:center">'.$flag.'</td>
																<td style="text-align:center">
																	<a href="'.EKIN.'kinerja/edit_kinerja/'.$id.'/'.$jns_kegiatan.'"  class="mybtn edit" style="float:none">
																		 ubah
																	  </a>


																	 <a href="'.EKIN.'kinerja/hapus_kinerja/'.$id.'"  class="mybtn hapus" style="float:none" onClick="return confirm(\'apakah anda yakin menghapus kegiatan ini?\')">
																		hapus
																	 </a>
																</td>
														</tr>';

													}



												}

												  echo '<tr>
														  <td colspan="5"><strong>Total Kinerja Harian</strong></td>
														  <td style="text-align:right; width:50px;"><strong>'.$totalKinerjaHarian.'</strong></td>
														  <td></td>
														</tr>';

														$totalKinerjaHarian=0;

											echo '</tbody>
										</table>


						 	   </div>';


        					 }


        				   ?>


                  <div id="cash-deposits-chart-legend" class="d-flex justify-content-center pt-3"></div>
                  <canvas id="cash-deposits-chart"></canvas>
                </div>
              </div>
            </div>

          </div>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2018 <a href="https://puskesmascilincing.jakarta.go.id/" target="_blank">Puskesmas Cilincing</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->

  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

 <script>
    $('body').show();
    $('.version').text(NProgress.version);
    NProgress.start();
    setTimeout(function() { NProgress.done(); $('.fade').removeClass('out'); }, 1000);
  </script>


<script>

 $(document).ready(function(e) {

	 $(".btn-icon-text").click(function(e) {

		 $(this).html('loading...');
        	 var tgl = $(this).val();
			 $.ajax({
					type: "POST",
					dataType: "html",
					url: "<?php echo base_url();?>kinerja/ajaxGetKegiatanHarian",
					data:"tanggal="+tgl,
					success: function(msg){
						 $("#list-"+tgl).html(msg);
					}
				});
			});



    });

</script>



</body>
</html>
