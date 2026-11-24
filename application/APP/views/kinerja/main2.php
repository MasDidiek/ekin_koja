
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/calendar.css">
    <style>
       .num-kinerja {
          font-size: 12px;
          font-weight: 300;
          background-color: #fcdc9f;
          color: #994317;
          padding: 1px 7px;
          border-radius: 5px;
          display: block;

      }
          
      
            
      .num-accept {
          font-size: 12px;
          font-weight: 300;
          background-color: #59e28a;
          color: #FFF;
          padding: 1px 7px;
          border-radius: 5px;
          display: block;
      }
    </style>
</head>


<body class="">
        <!-- [ Pre-loader ] start -->
        <div class="loader-bg">
            <div class="loader-track">
                <div class="loader-fill"></div>
            </div>
        </div>

        <?php 

        
            $datenow = date('d');
            $id_pegawai   = $this->session->userdata('id_pegawai_ekin');
            $bulan = $this->session->userdata('bulan');
            $tahun = $this->session->userdata('tahun');

            if ($bulan == '') {
              $bulan   = date('m');
              $tahun   = date('Y');
            }

            $prev_month = $bulan - 1;
            $next_month = $bulan + 1;

            $arrayBulan         = array_bulan();

            $periode = $tahun . '-' . $bulan;

            $prev = date('Y-m', strtotime($tahun . '-' . $prev_month));
            $next = date('Y-m', strtotime($tahun . '-' . $next_month));

            $format_periode = date('M Y', strtotime($periode));


            $lastDatePrevMonth = date('t', strtotime($prev));


            $lastDate = date('t', strtotime($periode)) + 1;
            //echo 'hari terakhir' . $lastDatePrevMonth;

            $firstDate = $periode . '-01';
            $firstDay  = date('N', strtotime($firstDate)) - 1;

            $date0      = $lastDatePrevMonth - $firstDay;
            $dateBefore = $date0 + 1;

            $tgl_dari      = $periode . '-01';
            $tgl_sampai    = $periode . '-' . $lastDate;

            $totalInputan = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
            $jamkerja    = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);

            $getHariLibur    = $this->master_model->getHariLiburMonth($tahun, $bulan);
            $hariLibur = '';
            for ($l = 0; $l < count($getHariLibur); $l++) {
              $libur = $getHariLibur[$l]->tanggal;

              $hariLibur .= $libur . ' / ';
            }



            //print_array($getHariLibur);


            $getHariKerja    = $this->master_model->getJumlahHariKerja($bulan, $tahun);
            $hari_kerja      = $getHariKerja[0]->jumlah_hari;
            $persen = round(($totalInputan / $jamkerja) * 100);
            if ($persen > 100) {
              $width_persen = 100;
            } else {
              $width_persen = $persen;
            }


            $aktifitas_disetujui = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);

            if ($totalInputan == 0) {
              $persenApprove = 0;
            } else {
              $persenApprove = round(($aktifitas_disetujui / $totalInputan) * 100);
            }

        ?>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->

    <?php $this->load->view('layout/nav_menu');?>
	<!-- [ Header ] start -->
	<?php $this->load->view('layout/header_topbar');?>

	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container">
		<div class="pcoded-content">
			<!-- [ breadcrumb ] start -->
			<div class="page-header">
				<div class="page-block">
					<div class="row align-items-center">
						<div class="col-md-12">
							<div class="page-header-title">
								<h5 class="m-b-10">Dashboard User</h5>
							</div>
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
								<li class="breadcrumb-item"><a href="#!">Input Kinerja</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!-- [ breadcrumb ] end -->
			<!-- [ Main Content ] start -->



			    <div class="row">
                    <div class="col-lg-4">
                        <div class="card p-4">
                           <div class="calendar">
                              <div class="month">
                                <ul>
                                  <li class="prev"><a href="<?php echo base_url(); ?>kinerja/ubah_periode/<?php echo $prev; ?>"> &#10094;</a></li>
                                  <li class="next"> <a href="<?php echo base_url(); ?>kinerja/ubah_periode/<?php echo $next; ?>">&#10095;</a></li>
                                  <li>
                                    <?php echo date('M', strtotime($periode)); ?> &nbsp;
                                    <span style="font-size:18px"><?php echo  $tahun; ?></span>
                                  </li>
                                </ul>
                              </div>

                              <ul class="weekdays">
                                <li>Se</li>
                                <li>Sl</li>
                                <li>Rb</li>
                                <li>Km</li>
                                <li>Jm</li>
                                <li>Sa</li>
                                <li>Mg</li>
                              </ul>

                              <ul class="days">

                                <?php

                                for ($b = 0; $b < $firstDay; $b++) {

                                  echo '<li><span class="month_before">' . $dateBefore . '</span>  <br> &nbsp;</li> ';

                                  $dateBefore = $dateBefore + 1;
                                }


                                $tgl_now = date('Y-m-d');

                                #$dataAktifitas =  $this->Kinerja_model->getVolumePerhari($id_pegawai, $tahun, $bulan);

                                //print_array($dataAktifitas);
                                $class_validate = 'num-kinerja';
                                for ($a = 1; $a < $lastDate; $a++) {


                                  $date    = $periode . '-' . $a;



                                  $formatDate = format_db($date);

                                  $dataAktifitas =  $this->Kinerja_model->getVolumePerhari($id_pegawai, $formatDate);
                                  $num        = $dataAktifitas[0];
                                  $status_validasi   = $dataAktifitas[1];


                                  if (strpos($hariLibur, $formatDate) !== false) {
                                    $tgl_merah = 'tgl_merah';
                                  } else {
                                    $tgl_merah = '';
                                  }


                                  $day = date('N', strtotime($formatDate));
                                  if ($day > 5) {
                                    $tgl_merah = 'tgl_merah';
                                  }
                                  //  $num = $this->Kinerja_model->getVolumePerhari(1, $formatDate);
                                // $num = 0;

                                // $status_validasi = 1;
                                //   ##print_array($dataAktifitas);
                                //   for ($i = 0; $i < count($dataAktifitas); $i++) {
                                //           $tgl = $dataAktifitas[$i]->tgl;

                                //           $waktu = $dataAktifitas[$i]->waktu;
                                //           $volume = $dataAktifitas[$i]->volume;
                                //           $status = $dataAktifitas[$i]->status;

                                //           $total_input = $waktu * $volume;

                                //           if ($formatDate == $tgl) {
                                //             $num = $num + $total_input;
                                //           }


                                //           echo $status;
                                //           if ($status == 0) {
                                //               $status_validasi = 0;
                                //           } 


                                //           // if ($status == 1) {
                                //           //     $class_validate = 'num-accept';
                                //           // } else if ($status == 2) {
                                //           //    $class_validate = 'num-reject';
                                //           // }
                                //   }




                                  if ($datenow == $a) {
                                      echo '<li class="active tgl_input ' . $tgl_merah . '" id="' . $formatDate . '"><span >' . $a . '</span>
                                      <br> <span class="num-kinerja">' . $num . '</span> </li> ';

                                  } else {

                                    if ($formatDate > $tgl_now) {
                                      echo '<li class="disabled_date">' . $a . ' <br> &nbsp;</li>   ';
                                    } else {

                                      // if ($formatDate < '2022-06-01') {
                                      //   echo '<li class="disabled_date">' . $a . ' <br> &nbsp;</li>   ';
                                      // } else {

                                      if ($num == 0) {
                                        echo '<li class="tgl_input  ' . $tgl_merah . '" id="' . $formatDate . '">' . $a . '<br> &nbsp;</li>   ';
                                      } else {

                                
                                     
                                        echo '<li class="tgl_input  ' . $tgl_merah . '" id="' . $formatDate . '" >' . $a . ' <br> 
                                        ';
                                        if ($status_validasi == 1) {
                                             # $class_validate = 'num-accept';
                                              echo '<span class="num-accept">' . $num . ' </span>';
                                          } else if ($status_validasi == 2) {
                                              #$class_validate = 'num-reject';
                                              echo '<span class="num-reject">' . $num . ' </span>';
                                          }else{
                                            echo '<span class="num-kinerja">' . $num . ' </span>';
                                          }

                                         
                                         
                                        echo'</li>   ';
                                        
                                      } //close if num
                                    

                                    }
                                    // } //close if tgl > now
                                  } //close if  datenow == $a



                                }

                                ?>

                              </ul>
                            </div>

                         </div>

                        <div class="card">
                            <div class="card-header">
                                <h3><?php echo date('M', strtotime($periode)); ?>
                                <?php echo  $tahun; ?></h3>

                            </div>

                            <div class="card-block">
                                  <br>
                                <table width="100%">
                                  <tr>
                                    <td width="70%"> Jumlah hari kerja </td>
                                    <td><strong><?php echo $hari_kerja; ?></strong> hari</td>
                                  </tr>

                                  <tr>
                                    <td>Menit efektif </td>
                                    <td><strong><?php echo $jamkerja; ?></strong> menit</td>
                                  </tr>
                                </table>


                                <div style="background-color:#FFF; border-top:1px solid #EEE; padding-top:20px">
                                  <div class="progress-box progress-2">
                                    <h4 class="por-title">Total Input Kinerja</h4>
                                    <div class="por-txt"><?php echo rupiah($totalInputan); ?> Menit (<?php echo $persen; ?>%)</div>
                                    <div class="progress mb-2" style="height: 5px;">
                                      <div class="progress-bar bg-flat-color-3" role="progressbar" style="width: <?php echo $width_persen; ?>%;" aria-valuenow="<?php echo $width_persen; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                  </div>
                                        <br>
                                  <div class="progress-box progress-1">
                                    <h4 class="por-title">Aktifitas Disetujui</h4>
                                    <div class="por-txt"><?php echo rupiah($aktifitas_disetujui); ?> Menit (<?php echo $persenApprove; ?>%)</div>
                                    <div class="progress mb-2" style="height: 5px;">
                                      <div class="progress-bar bg-flat-color-1" role="progressbar" style="width: <?php echo $persenApprove; ?>%;" aria-valuenow="<?php echo $persenApprove; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                  </div>
                                </div>
                                <br> <br>

                                <h5>Hari Libur Nasional :</h5>


                                <div class="hari-raya">

                                  <ul>
                                    <?php
                                    for ($m = 0; $m < count($getHariLibur); $m++) {
                                      $tgl = $getHariLibur[$m]->tanggal;
                                      $keterangan = $getHariLibur[$m]->keterangan;

                                      echo ' <li>' . format_view($tgl) . '. &nbsp; - ' . $keterangan . '</li>';
                                    }


                                    ?>

                                  </ul>

                                </div>
                            </div>
                        </div>

                        
                    </div><!--col md 4-->



                       <div class="col-xl-8 col-md-12">
                                
                            <div class="card">
                                  <div class="card-body">
                                      <div class="row align-items-center text-left">
                                          <div class="col-12">
                                              <h5>Data Aktifitas</h5>
                                              <hr>

                                              <div id="data_aktifitas"></div>
                                          </div>
                                      </div>
                                </div>
                            </div>
                        </div>

          </div>

                          

				<!-- Latest Customers end -->
			</div>
			<!-- [ Main Content ] end -->
		</div>
	</div>
	</div>
	<!-- Warning Section Ends -->
	<!-- Required Js -->
	<script src="<?php echo base_url();?>new_assets/js/user_js/vendor-all.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/plugins/bootstrap.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/pcoded.js"></script>

  <script type="text/javascript" src="<?php echo NEW_JS_PATH; ?>jquery-clock-timepicker.js"></script>
  <script>
    $(document).ready(function() {

      var id_pegawai = '<?php echo $id_pegawai; ?>';

      $(".tgl_input").click(function() {

        var tanggal = $(this).attr("id");
        //  alert(tanggal);
        $("#data_aktifitas").html('<img src="https://ekinerja-puskesmascilincing.jakarta.go.id/new_assets/images/loading_baru.gif" width="100"> Loading...');

        $("#inputUtama").val(tanggal);
        $("#inputTambahan").val(tanggal);

        $.ajax({
          type: 'POST',
          url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/kinerja/get_list_aktifitas',
          data: "tanggal=" + tanggal + "&id_pegawai=" + id_pegawai,
          success: function(msg) {
            $("#data_aktifitas").html(msg);
          }
        })
      });


    });
  </script>

</body>

</html>