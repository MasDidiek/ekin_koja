<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Ekinerja Cilincing</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>materialdesignicons.min.css">
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>dataTables.bootstrap4.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?php echo NEW_CSS_PATH;?>style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <style>
	.container-flex
	{
		width:100%;
		background:#FFF;
		display: flex;
		justify-content: space-between;
		padding:20px 0;

	}

   .grid{
	    flex: 1;
		margin-right:20px;
		height:200px;
		background:#FFF;
		border-radius:3px;
   }
   .home
   {
	   background:#FFE6E7;
	    height:100%;
		color:#8A1315;

   }
   .logout
   {

	    background:#FFFEF2;
		 height:100%;
   }
   .search{
	  background:#E0E8FC;
	  height:100%;
	  color:#104174;
   }
   .bobot
   {
	  background:#FDFBE4;
	   height:100%;
	   color:#B37605;

   }

     .total
   {
		background:#DFFFE2;
		flex:1.5;
		margin-right:0;
		height:100%;
		color:#13720C;

   }

   .note{
	   width:55%;
	   height:100px;
	   float:left;
	   padding:10px;
   }

   .value{

		width:43%;
		height:100px;
		float:right;
		padding:10px;
		font-size:26px;
		text-align:center;
		font-weight:bold;
		padding-top:30px;
   }

   .mytable{
    width:100% ;
   }
   .mytable td{
     border:1px solid #F8F8F8;
     padding: 8px 0;
	 font-size:14px;

   }


   .box-capaian{
	   background:#FFF;
	   color:#276FB1;
	   width:31%;
	   height:150px;
	   float:left;
	   margin:1%;
	   border:2px solid #82B7E1;
	   font-size:18px;
	   border-radius:5px;
   }

   .orange-bg{
	   background:#FFF;
	   color:#A65F06;
	   border:2px solid #E1C17C;
   }

   .green-bg{
	   background:#FFF;
	   color:#0F5E29;
	   border:2px solid #B1E3AA;
   }



   .box2{
	   height:110px;
	   padding:10px;
   }
   .nilai{
	   font-size:30px;
	   font-weight:bold;
	   margin:10px 0;
   }

   .btn-update{
	   background:#5C99C5;
	   color:#F2FDFF;
	   width:100%;
	   padding:8px 10px;
	   display:block;
	   border-bottom-left-radius:5px;
	   border-bottom-right-radius:5px;
   }


   .orange{
	   background:#EFA240;
   }
   .green{
	   background:#53AB5D;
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

      <?php  $this->load->view('master/new_menu');?>

      <?php
					$id_pegawai = $this->uri->segment(3);
					$nama_uri = $this->uri->segment(4);
					$usergroup = $this->session->userdata('usergroup');

					$tahun 		= $this->session->userdata('periode_tahun');
					$bulan 		= $this->session->userdata('periode_bulan');


					$day = date('d');
					$month =$bulan;
					$year = $tahun;

					$bulanNow = date('m');
					$now = date('Y-m-d');
					$arrayBulan = array_bulan();

					$nama_bulan = getBulan($bulan);

					$totalJam   	= $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);

					//print_array($detail_pegawai);
					$id_pegawai = $detail_pegawai[0]->id_pegawai;
					$nama = $detail_pegawai[0]->nama;
					$tgl_masuk = $detail_pegawai[0]->tgl_masuk;
					$jabatan = $detail_pegawai[0]->jabatan;
					$status = $detail_pegawai[0]->status;
					$pendidikan = $detail_pegawai[0]->id_pend;
					$NIP = $detail_pegawai[0]->nip;
					$photo = $detail_pegawai[0]->photo;
					$no_ktp = $detail_pegawai[0]->no_ktp;
					$npwp = $detail_pegawai[0]->npwp;
					$no_hp = $detail_pegawai[0]->no_hp;
					$status = $detail_pegawai[0]->status;
					$id_puskesmas = $detail_pegawai[0]->id_puskesmas;
					$kota_lahir = $detail_pegawai[0]->kota_lahir;
					$tgl_lahir = $detail_pegawai[0]->tgl_lahir;
					$alamat = $detail_pegawai[0]->alamat;
					$jns_kel = $detail_pegawai[0]->jns_kel;
					$status_pernikahan= $sp = $detail_pegawai[0]->status_pernikahan;
					$status_pegawai = $detail_pegawai[0]->status_pegawai;
					$id_bagian = $detail_pegawai[0]->id_bagian;
					$sel = 'selected="selected"';

					$nama_jabatan = $detail_pegawai[0]->nama_jabatan;
					$puskesmas = $detail_pegawai[0]->puskesmas;


					$id_validator = $detail_pegawai[0]->id_validator;
					$no_rekening = $detail_pegawai[0]->no_rekening;

					if($photo==''){
						$photo ='user.png';
					}


					//print_array($rekap_tkd);

					$cuti 		 = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'CUTI');
					$izin 		 = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'IZIN');
					$sakit 		 = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'SAKIT');
					$telat 		 = $this->Absensi_model->getTotalTelat($id_pegawai, $bulan, $tahun);
					$alpa 		 = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'ALPHA');
					$total_menit = $rekap_tkd[0]->total_menit;
					$pdp 		 = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'PDP - POSITIF');
					$pc 		 = $this->Absensi_model->hitung_pulang_cepat($id_pegawai, $bulan, $tahun);

					$totalMenitIzin  = $izin*300;
					$totalMenitSakit = $sakit*300;
					$totalMenitCuti  = $cuti*300;
					$totalMenitAlpa  = $alpa*600;

					$totalMenitPDP   = $pdp*300;


					$totalPengurang = $totalMenitIzin+$totalMenitSakit+$telat+$totalMenitAlpa+$pc;
					$totalPenambah  = $totalMenitPDP+$totalMenitCuti;

					$waktuEfektif   = $totalJam-$totalPengurang ;


					$bobot_aktifitas = $rekap_tkd[0]->bobot_aktifitas;
					$perilaku        = $rekap_tkd[0]->perilaku;
					$serapan         = $rekap_tkd[0]->serapan;
					$total           = $rekap_tkd[0]->total;



			?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">

          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Profile Pegawai</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Capaian Kinerja Pegawai</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                </div>
              </div>
            </div>
          </div>


        <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="border-bottom text-center pb-4">
                        <img src="<?php echo base_url();?>uploads/photo/<?php echo $photo;?>" alt="profile" class="img-lg rounded-circle mb-3">
                        <div class="mb-3">
                          <h3><?php echo $nama;?></h3>
                          <div class="d-flex align-items-center justify-content-center">
                            <h5 class="mb-0 mr-2 text-muted"><?php echo $nama_jabatan;?> - <?php echo $puskesmas;?></h5>

                          </div>
                        </div>
                        <p class="w-75 mx-auto mb-3"><?php echo $alamat;?>. </p>
                        <div class="d-flex justify-content-center">
                           <a href="#" class="btn btn-success mr-1">Edit Profile</a>
                          <a href="#" class="btn btn-info">Edit Photo</a>
                        </div>
                      </div>
                      <br><br>

                      <div class="py-4">


                         <div class="inputan" style=" color:#666">
                        		 <?php echo $nama_bulan;?> <?php echo $tahun;?>

                              <h3 style="color:#212121">Data Absensi</h3>
                             	 <table>
                              		<tr height="50">
                                    	<td width="360">Terlambat</td>
                                        <td style="text-align:right"><strong style="color:#D94346;"><?php echo rupiah($telat);?> menit</strong></td>
                                    </tr>

                                    <tr>
                                    	<td>Pulang Cepat</td>
                                        <td style="text-align:right"><strong style="color:#C32D30;"><?php echo rupiah($pc);?> menit</strong></td>
                                    </tr>

                                    <tr height="50">
                                    	<td>Sakit</td>
                                        <td style="text-align:right"><strong style="color:#D46D27;"><?php echo $sakit;?> <span> hari</span></strong></td>
                                    </tr>

                                    <tr>
                                    	<td>Izin</td>
                                        <td style="text-align:right"><strong style="color:#D46D27;"><?php echo $izin;?> <span>hari</span></strong></td>
                                    </tr>



                                    <tr height="50">
                                    	<td>Alpa</td>
                                        <td style="text-align:right"><strong style="color:#900;"><?php echo $alpa;?> <span>hari</span></strong></td>
                                    </tr>

                                    <tr>
                                    	<td>PDP - Positif</td>
                                        <td style="text-align:right"><strong style="color:#1F7C36;"> <?php echo $pdp;?> <span>hari</span></strong></td>
                                    </tr>

                                     <tr height="50">
                                    	<td>Cuti</td>
                                        <td style="text-align:right"><strong style="color:#1F7C36;"><?php echo $cuti;?> <span>hari</span></strong></td>
                                    </tr>


                                     <tr height="50">
                                    	<td style="background:#FEFFEB; padding:10px"><strong style="color:#866002; font-size:18px"> Jam Kerja  </strong></td>
                                        <td style="background:#FEFFEB; padding:10px; text-align:right"><strong style="color:#866002; font-size:18px"> <?php echo rupiah($totalJam);?>  <span>menit</span></strong></td>
                                    </tr>
                                     <tr height="50">
                                    	<td style="background:#FFEEEE; padding:10px"><strong style="color:#900; font-size:18px"> Total Pengurang </strong></td>
                                        <td style="background:#FFEEEE; padding:10px; text-align:right"><strong style="color:#900; font-size:18px;"> <?php echo rupiah($totalPengurang);?>  <span>menit</span></strong></td>
                                    </tr>

                                   <tr height="50">
                                    	<td style="background:#E1FFFD; padding:10px"><strong style="color:#05476B; font-size:18px"> Waktu Efektif </strong></td>
                                        <td style="background:#E1FFFD; padding:10px; text-align:right"><strong style="color:#05476B; font-size:18px"> <?php echo rupiah($totalJam-$totalPengurang);?>  <span>menit</span></strong></td>
                                    </tr>


                                </table>



                             </div>


                      </div>
                      <a href="<?php echo base_url();?>absensi/lihat_absensi_pegawai/<?php echo $id_pegawai.'/'.$nama_uri;?>" class="btn btn-info" target="_blank">lihat absensi</a>


                    </div>

                     <?php
          						$menit_penambah     = $totalMenitCuti+$totalMenitPDP;
          						$menit_kinerja      = $input_accept+$menit_penambah;
          						$totalMenitKinerja  = $menit_kinerja;
          						$min 				= $waktuEfektif;

          						if($waktuEfektif > $totalMenitKinerja)
          						{
          							$min = $totalMenitKinerja;
          						}


          						$nilaiAktifitas  = round(($min/$totalJam)*100,2);

          						$bobot = ($nilaiAktifitas*70)/100;
          						$new_bobot = round($bobot,2);

          					  ?>
                  	  <div class="col-lg-8" style="border-left:1px solid #EEE">
                    		<div class="box-capaian">
                               <div class="box2">
                                 <div class="nilai"> <?php echo $bobot_aktifitas;?>%</div>
                            	    Bobot Aktifitas
                                </div>

                             <a href="<?php echo base_url();?>capaian_kinerja_pegawai/updateBobotAktifitasPegawai/<?php echo $id_pegawai.'/'.$nama_uri.'/'.$nilaiAktifitas.'/'.$new_bobot;?>" class="btn-update">Update</a>


                             </div>
                              <div class="box-capaian orange-bg">
                                  <div class="box2">
                                     <div class="nilai"><?php echo $perilaku;?>%</div>
                                      Perilaku
                                   </div>

                                      <a href="#" class="btn-update orange">Update</a>
                              </div>
                              <div class="box-capaian green-bg">
                                  <div class="box2">
                                     <div class="nilai"><?php echo $total;?>%</div>
                                    Total Capaian
                                  </div>

                                   <a href="#" class="btn-update green">Update</a>
                             </div>

                             <div style="clear:both"></div>
                             <hr>
                             <div class="inputan" style="padding:20px; color:#666">
                              <h3 style="color:#212121">Input Kinerja</h3>
                             	 <table>
                              		<tr height="50">
                                    	<td width="350">Input Kinerja</td>
                                        <td><strong style="color:#1067A6"><?php echo rupiah($total_input);?> menit</strong></td>
                                    </tr>

                                    <tr>
                                    	<td>Disetujui</td>
                                        <td><strong style="color:#1F7C36"><?php echo rupiah($input_accept);?> menit</strong></td>
                                    </tr>
                                </table>



                             </div>

                              <div class="inputan" style="padding:20px; color:#666">
                              <h3  style="color:#212121">Menit Penambah</h3>
                             	 <table>
                              		<tr  height="50">
                                    	<td width="350">Cuti</td>
                                        <td><strong><?php echo rupiah($totalMenitCuti);?></strong> menit &nbsp; (<?php echo $cuti;?> hari)</strong></td>
                                    </tr>

                                    <tr>
                                    	<td>POSITIF COVID-19 </td>
                                        <td><strong><?php echo rupiah($totalMenitPDP);?></strong> menit &nbsp;  (<?php echo $pdp;?> hari)</td>
                                    </tr>

                                     <tr  height="50">
                                    	<td><strong>Total</strong> </td>
                                        <td><strong style="color:#1F7C36; font-size:24px"><?php echo rupiah($menit_kinerja);?></strong> Menit </td>
                                    </tr>
                                 </table>




                             </div>

                              <?php


									  // echo round($bobot,2);
									  // $AktifitasBobot  = round(($nilaiAktifitas*70)/100);
									 ?>



                                <div class="inputan" style="padding:20px; color:#666">
                              		<h3 style="color:#212121">Perhitungan Aktifitas</h3>
                                     <br>
                                    <table>

                                    <tr>
                                      <td width="350">Waktu efektif ( <?php echo $nama_bulan;?> <?php echo $tahun;?>)</td>

                                      <td><strong style="color:#333"><?php echo rupiah($waktuEfektif);?> </strong> menit </td>
                                     </tr>

                                    <tr height="50">
                                      <td>Total Input kinerja + menit Penambah </td>

                                      <td> <strong  style="color:#333"><?php echo rupiah($totalMenitKinerja);?></strong> menit</td>
                                     </tr>

                                    <tr>
                                      <td>Min (nilai terkecil) </td>

                                      <td> <strong style="font-size:20px; color:#921517"><?php echo rupiah($min);?></strong>  menit  </td>
                                    </tr>

                                    <tr height="50">
                                      <td>Min / waktu efektif) x 100</td>

                                      <td> ( <strong style="color:#A4191B"><?php echo rupiah($min);?> </strong> /
                                      <strong style="color:#0A628C"><?php echo rupiah($totalJam);?></strong> ) *  <strong>100</strong> = &nbsp;
                                      <strong style="color:#A25E12"> <?php echo $nilaiAktifitas;?> </strong> %</td>
                                    </tr>
                                    <tr>
                                      <td>  Bobot Aktifitas =</td>
                                      <td> <strong  style="color:#A25E12">( <?php echo $nilaiAktifitas;?></strong> * 70 ) / 100 </td>
                                     </tr>


                                  <tr height="80">
                                      <td style="text-align:right">&nbsp;   &nbsp;  </td>
                                      <td> <strong style="font-size:30px; color:#5C99C5"><?php echo $new_bobot;?></strong>  %  </td>

                                     </tr>


                              </table>

                              </div>


                      </div>





                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2018 <a href="https://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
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

  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

</body>
</html>
