<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>
    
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
            $id_pegawai   = $this->uri->segment(3);

            $tgl_validasi   = $this->uri->segment(6);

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



            $detailPegawai = $this->master_model->detailPegawai($id_pegawai);

            $nama_pegawai = $detailPegawai[0]->nama;
            $nip = $detailPegawai[0]->nip;
            $jabatan = $detailPegawai[0]->jabatan;
            ?>


            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"><strong><?php echo $nama_pegawai; ?> </strong><br>
                                        <?Php echo $nip; ?>
                                    </h3>
                                </div>

                                <div class="row my-3">
                                    <div class="col-md-4 m-3">
                                        <div class="calendar" style="border: none;">
                                            <div class="month">
                                                <ul>
                                                    <li class="prev"><a href="<?php echo base_url(); ?>penilaian/ubah_periode/<?php echo $id_pegawai . '/' . $prev; ?>"> &#10094;</a></li>
                                                    <li class="next"> <a href="<?php echo base_url(); ?>penilaian/ubah_periode/<?php echo $id_pegawai . '/' . $next; ?>">&#10095;</a></li>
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

                                                    $dataAktifitas =  $this->Kinerja_model->getTotalInputPerhari($id_pegawai, $formatDate);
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
                                        <!--calendar-->

                                        <div class="card my-4">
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
                                                            <div class="progress-bar bg-green" role="progressbar" style="width: <?php echo $persenApprove; ?>%;" aria-valuenow="<?php echo $persenApprove; ?>" aria-valuemin="0" aria-valuemax="100"></div>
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

                                    <div class="col-md-7">
                                        <div id="data_aktifitas"></div>
                                    </div>
                                </div>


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
    <script src="<?php echo DIST_PATH; ?>js/demo.min.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                valueNames: ['sort-name', 'sort-telat', 'sort-total'],
                sortClass: 'table-sort',
                page: 20,
                pagination: true
            };

            var userList = new List('capaian', options);

        })
    </script>


    <script>
        $(document).ready(function() {

            var id_pegawai = '<?php echo $id_pegawai; ?>';
            var date_validate = '<?php echo $tgl_validasi; ?>';

            if (date_validate != '') {
                $.ajax({
                    type: 'POST',
                    url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/penilaian/get_list_aktifitas',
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
                    url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/penilaian/get_list_aktifitas',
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