<!doctype html>
<html lang="en">

<head>
  <?php $this->load->view('master/meta'); ?>

  <style>
    .tgl_merah {
      color: crimson !important;
    }


    .disabled_date {
      color: rgb(196, 192, 190) !important;
      cursor: default;
      font-weight: 200;
    }

    .hari-raya ul li {
      font-size: 12px;
      color: #333;
    }

    .btn-opsi {
      background-color: #FFF;
      border: none;
      border: 1px solid #CCC;
      padding: 8px 15px;
      border-radius: 3px;

    }

    .num-accept {
      font-size: 12px;
      font-weight: 300;
      background-color: #0caf4a;
      color: #FFF;
      padding: 1px 7px;
      border-radius: 5px;
      display: block;
    }


    .num-reject {
      font-size: 12px;
      font-weight: 300;
      background-color: #e43535;
      color: #FFF;
      padding: 1px 7px;
      border-radius: 5px;
      display: block;
    }
  </style>

</head>

<body class=" layout-fluid">
  <div class="page">
    <?php $this->load->view('master/aside'); ?>

    <div class="page-wrapper">
      <div class="container-xl">

        <!-- Page title -->
        <div class="page-header d-print-none">
          <div class="row g-2 align-items-center">
            <div class="col">
              <!-- Page pre-title -->
              <div class="page-pretitle">
                Overview
              </div>
              <h2 class="page-title">
                <?php echo $title_page; ?>
              </h2>
            </div>
            <!-- Page title actions -->

          </div>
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


      <div class="page-body">
        <div class="container-xl">
          <div class="row row-deck row-cards">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Aktifitas Harian</h3>
                </div>


                <div class="row p-4">

                  <div class="col-md-4">
                    <div class="calendar" style="border: none;">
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

                        $dataAktifitas =  $this->Kinerja_model->getVolumePerhari($id_pegawai, $tahun, $bulan);

                        //print_array($dataAktifitas);
                        $class_validate = 'num-kinerja';
                        for ($a = 1; $a < $lastDate; $a++) {


                          $date    = $periode . '-' . $a;
                          $formatDate = format_db($date);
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
                          $num =  0;
                          for ($i = 0; $i < count($dataAktifitas); $i++) {
                            $tgl = $dataAktifitas[$i]->tgl;

                            $waktu = $dataAktifitas[$i]->waktu;
                            $volume = $dataAktifitas[$i]->volume;
                            $status = $dataAktifitas[$i]->status;

                            $total_input = $waktu * $volume;

                            if ($formatDate == $tgl) {
                              $num = $num + $total_input;
                            }

                            if ($status == 1) {
                              $class_validate = 'num-accept';
                            } else if ($status == 2) {
                              $class_validate = 'num-reject';
                            }
                          }




                          if ($datenow == $a) {
                            echo '<li class="active tgl_input ' . $tgl_merah . '" id="' . $formatDate . '" data-bs-toggle="modal" data-bs-target="#modal-large"><span >' . $a . '</span>
                            <br> <span class="num-kinerja">' . $num . '</span> </li> ';
                          } else {

                            if ($formatDate > $tgl_now) {
                              echo '<li class="disabled_date">' . $a . ' <br> &nbsp;</li>   ';
                            } else {

                              // if ($formatDate < '2022-06-01') {
                              //   echo '<li class="disabled_date">' . $a . ' <br> &nbsp;</li>   ';
                              // } else {

                              if ($num == 0) {
                                echo '<li class="tgl_input  ' . $tgl_merah . '" id="' . $formatDate . '" data-bs-toggle="modal" data-bs-target="#modal-large">' . $a . '<br> &nbsp;</li>   ';
                              } else {
                                echo '<li class="tgl_input  ' . $tgl_merah . '" id="' . $formatDate . '" data-bs-toggle="modal" data-bs-target="#modal-large">' . $a . ' <br> 
                              <span class="' . $class_validate . '">' . $num . ' </span></li>   ';
                              } //close if num
                            }
                            // } //close if tgl > now
                          } //close if  datenow == $a



                        }

                        ?>

                      </ul>
                    </div>

                    <!--calendar-->
                  </div>

                  <div class="col-lg-6">

                    <div class="card">
                      <div class="card-body" style="color:#666; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif, Helvetica, sans-serif">

                        <h3><?php echo date('M', strtotime($periode)); ?>
                          <?php echo  $tahun; ?></h3>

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

                          <div class="progress-box progress-1">
                            <h4 class="por-title">Aktifitas Disetujui</h4>
                            <div class="por-txt"><?php echo rupiah($aktifitas_disetujui); ?> Menit (<?php echo $persenApprove; ?>%)</div>
                            <div class="progress mb-2" style="height: 5px;">
                              <div class="progress-bar bg-flat-color-1" role="progressbar" style="width: <?php echo $persenApprove; ?>%;" aria-valuenow="<?php echo $persenApprove; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                          </div>
                        </div>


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
                  </div>



                  <div class="modal modal-blur fade" id="modal-large" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                      <div class="modal-content">
                          <?php
#echo $periode;

                          $bulanNow  = date('m'); //bulan sekarang
                          $bulanPast = $bulanNow-1; //bulan lalu

                          $dateClose = '18'; //tgl tutup. terkahir tanggal 5, tgl 6 sudah tidak bisa diakses
                          $dateNow   = date('d');

                          $periodeClose = date('Y').'-'.$bulanPast;
                          $periodeClose = strtotime($periodeClose);
                          $class_hide = '';

                          if($dateNow > $dateClose){
                            if(strtotime($periode) == $periodeClose){
                              $class_hide = 'class="d-none"';
                            }else{
                              $class_hide ='';
                            }
                            
                          }

                          ?>

                        <div class="modal-header ">
                          <h5 class="modal-title">Input Aktifitas Harian</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div style="width: 100%; text-align:right;   padding:5px 10px" <?php echo $class_hide;?>>
                          <button type="button" class="btn btn-info" id="inputUtama" value="">
                            <i class="fa fa-pencil"></i> Aktifitas Utama</button>
                          <button type="button" class="btn btn-seconday" id="inputTambahan" value=""><i class="fa fa-pencil"></i> Aktifitas Tambahan</button>
                        </div>




                        <div class="modal-body">
                          <div id="data_aktifitas" style="background-color: #FFF; padding:10px"></div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>

                        </div>
                      </div>
                    </div>
                  </div>





                  <div class="clearfix"></div>

                </div>
                <!--row-->


              </div>
            </div>
          </div>
        </div>
      </div>


      <?php $this->load->view('master/footer'); ?>
    </div>
  </div>

  <!-- Libs JS -->
  <script src="<?php echo base_url(); ?>assets/tabler/dist/libs/list.js/dist/list.min.js" defer></script>
  <!-- Tabler Core -->
  <script src="<?php echo DIST_PATH; ?>js/tabler.min.js" defer></script>

  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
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