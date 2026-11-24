
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/calendar.css">
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <?php $this->load->view('admin/master/aside');?>
      <!-- Navbar -->
     
      <?php $this->load->view('admin/master/header');?>
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-fluid">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">
                  Overview
                </div>
                <h2 class="page-title">
                Penilaian Kinerja Pegawai
                </h2>
              </div>
              <!-- Page title actions -->
             
              <?php
                             $datenow = date('d');
                             $id_pegawai   = $this->uri->segment(4);
                             $id_pegawai_ekin   = $this->uri->segment(5);
                             $tgl_validasi   = $this->uri->segment(6);
 
                            # echo $id_pegawai_ekin;
 
                             $detailPegawai =  $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
                             #print_array($detailPegawai);
 
 
                             $nip            =  $detailPegawai[0]->NIP;
                             $nama_pegawai   =  $detailPegawai[0]->nama;
                             $jabatan        = $detailPegawai[0]->jabatan;
 
                             $bulan = $this->session->userdata('periode_bulan');
                             $tahun = $this->session->userdata('periode_tahun');
 
                             if ($bulan == '') {
                                 $bulan   = date('m');
                                 $tahun   = date('Y');
                             }
 
                             $prev_month = $bulan - 1;
                             $next_month = $bulan + 1;
 
                             $arrayBulan         = array_bulan();
 
                             $periode = $tahun . '-' . $bulan;
 
                             $prev = date('m/Y', strtotime($tahun . '-' . $prev_month));
                             $next = date('m/Y', strtotime($tahun . '-' . $next_month));
 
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
 
 
                            
                             $totalInputan = $this->master_model->countTotalInputKinerja($id_pegawai_ekin, $tgl_dari, $tgl_sampai);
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
 
 
                             $aktifitas_disetujui = $this->master_model->countTotalInputKinerja($id_pegawai_ekin, $tgl_dari, $tgl_sampai, 1);
 
                             if ($totalInputan == 0) {
                                 $persenApprove = 0;
                             } else {
                                 $persenApprove = round(($aktifitas_disetujui / $totalInputan) * 100);
                             }
 
                      
                              ?>




              
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
                        <div class="col-sm-4 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                
                                    <div class="h1 mb-3"><?php echo $nama_pegawai; ?> - <small><?php echo $jabatan;?></small> </div>
                                        <div class="d-flex mb-2">
                                            <div> <?php echo  $nip; ?></div>
                                            <div class="ms-auto">
                                           
                                            </div>
                                        </div>
                                      
                                    </div>
                            </div>
                        </div>
                        <div class="col-sm-4 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                
                                    <div class="h1 mb-3"><?php echo rupiah($totalInputan); ?> Menit </div>
                                           <div class="d-flex mb-2">
                                              <div>Total Input Kinerja</div>
                                                <div class="ms-auto">
                                                    <span class="text-green d-inline-flex align-items-center lh-1">
                                                    <?php echo $persen; ?>% <!-- Download SVG icon from http://tabler-icons.io/i/trending-up -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M3 17l6 -6l4 4l8 -8"></path><path d="M14 7l7 0l0 7"></path></svg>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="progress">
                                                    <div class="progress-bar bg-primary" style="width:  <?php echo $width_persen; ?>%" role="progressbar" aria-valuenow=" <?php echo $width_persen; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">
                                                        <span class="visually-hidden"> <?php echo $width_persen; ?>% Complete</span>
                                                    </div>
                                            </div>

                                        <br>
                                            <div class="d-flex mb-2">
                                                <div>Aktifitas Disetujui</div>
                                                
                                                <div class="ms-auto">
                                                    <span class="text-green d-inline-flex align-items-center lh-1">
                                                    <?php echo $persenApprove; ?>% <!-- Download SVG icon from http://tabler-icons.io/i/trending-up -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M3 17l6 -6l4 4l8 -8"></path><path d="M14 7l7 0l0 7"></path></svg>
                                                    </span>
                                                </div>
                                           </div>
                                            <div class="progress">
                                                    <div class="progress-bar bg-green" style="width:  <?php echo $persenApprove; ?>%" role="progressbar" aria-valuenow=" <?php echo $persenApprove; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">
                                                        <span class="visually-hidden"> <?php echo $persenApprove; ?>% Complete</span>
                                                    </div>
                                            </div>

                                            <?php echo rupiah($aktifitas_disetujui); ?> Menit 
                                      
                                      
                                    </div>
                            </div>
                        </div>
                        <div class="col-sm-4 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                       Periode :    
                                        <div class="text-primary"><strong><?php echo date('M', strtotime($periode)); ?>
                                                <?php echo  $tahun; ?></strong>
                                        </div>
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
                                                <h5>Hari Libur Nasional :</h5>


                                                <div class="hari-raya">

                                                <ul>

                                                <?php
                                                for ($m = 0; $m < count($getHariLibur); $m++) {
                                                    $tgl = $getHariLibur[$m]->tanggal;
                                                    $keterangan = $getHariLibur[$m]->keterangan;

                                                    echo ' <li class="text-danger">' . format_view($tgl) . '. &nbsp; - ' . $keterangan . '</li>';
                                                }


                                                ?>

                                                </ul>
                            </div>

                        </div>

                       
                  </div>

                  
          </div>
        </div>
       
         <div class="row">

                    <div class="col-lg-4 mt-4">
                        <div class="card">
                          <div class="card-body">
                             <h3 class="card-title">Kalander Input Aktifitas</h3>
                                 <div class="calendar" style="border: none;">
                                            <div class="month">
                                                <ul>
                                                    <li class="prev"><a href="<?php echo PENILAIAN_KINERJA; ?>ubah_periode/<?php echo $id_pegawai . '/' . $prev; ?>"> &#10094;</a></li>
                                                    <li class="next"> <a href="<?php echo PENILAIAN_KINERJA; ?>ubah_periode/<?php echo $id_pegawai . '/' . $next; ?>">&#10095;</a></li>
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

                                                //$dataAktifitas =  $this->Kinerja_model->getVolumePerhari($id_pegawai, $tahun, $bulan);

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

                                                    $dataAktifitas =  $this->Kinerja_model->getTotalInputPerhari($id_pegawai_ekin, $formatDate);
                                                    if (!empty($dataAktifitas)) {
                                                        $total = 0;
                                                        for ($i = 0; $i < count($dataAktifitas); $i++) {
                                                            $total_volume = $dataAktifitas[$i]->total_volume;
                                                            $status = $dataAktifitas[$i]->status;

                                                            $total =  $total + $total_volume;
                                                        }
                                                    } else {
                                                        $total =  0;
                                                        $status = 0;
                                                        //$class_validate = 'num-kinerja';
                                                    }




                                                    if ($status == 1) {
                                                        $class_validate = 'num-accept';
                                                    } else if ($status == 2) {
                                                        $class_validate = 'num-reject';
                                                    } else {
                                                        $class_validate = 'num-kinerja';
                                                    }



                                                    //print_array($dataAktifitas);
                                                    //getTotalInputPerhari($id_pegawai, $tgl)

                                                    if ($total == 0) {
                                                        echo '<li class="tgl_input  ' . $tgl_merah . '" id="' . $formatDate . '" data-toggle="modal" data-target="#mediumModal">' . $a . '<br> &nbsp;</li>   ';
                                                    } else {
                                                        echo '<li class="tgl_input  ' . $tgl_merah . '" id="' . $formatDate . '" data-toggle="modal" data-target="#mediumModal">' . $a . ' <br>
                                                                <span class="bg-validasi ' . $class_validate . '">' . $total . '</span></li>   ';
                                                    } //close if num




                                                }

                                                ?>

                                            </ul>
                                               
                                        </div>
                                        
                            
                                  </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-8 mt-4">
                        <div class="card">
                            <div class="card-body">
                             <h3 class="card-title">Kalander Input Aktifitas</h3>

                             <div id="data_aktifitas">List Aktifitas</div>


                            </div>
                        </div>
                    </div>

            </div>






        

      </div>
    </div>
   

    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>

    <script>
        $(document).ready(function() {

            var id_pegawai = '<?php echo $id_pegawai; ?>';
            var date_validate = '<?php echo $tgl_validasi; ?>';
            var  link = 'https://ekinerja-puskesmascilincing.jakarta.go.id/admin/penilaian_kinerja/get_list_aktifitas';

            if (date_validate != '') {
                $.ajax({
                    type: 'POST',
                    url: link,
                    data: "tanggal=" + date_validate + "&id_pegawai=" + id_pegawai,
                    success: function(msg) {
                        $("#data_aktifitas").html(msg);
                    }
                })
            }


            $(".tgl_input").click(function() {

                var tanggal = $(this).attr("id");
                //  alert(tanggal);
                //return false;
                $("#data_aktifitas").html('<img src="https://ekinerja-puskesmascilincing.jakarta.go.id/new_assets/images/loading_baru.gif" width="100"> Loading...');

                $.ajax({
                    type: 'POST',
                    url: link,
                    data: "tanggal=" + tanggal + "&id_pegawai=" + id_pegawai,
                    success: function(msg) {
                        $("#data_aktifitas").html(msg);
                    }
                })
            });


            
            $(".btn-info").click(function() {
                    var  link_absensi = 'https://ekinerja-puskesmascilincing.jakarta.go.id/admin/penilaian_kinerja/get_data_absensi_pegawai';
                    var nip = $(this).val();
                    $.ajax({
                            type: 'POST',
                            url: link_absensi,
                            data: "nip=" + nip,
                            success: function(msg) {
                                $(".modal-body").html(msg);
                            }
                        })
            });




           

        });
    </script>
    
  </body>
</html>