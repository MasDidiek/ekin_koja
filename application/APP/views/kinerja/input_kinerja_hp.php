<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>

<style>
    .list-aktifitas {
        background: #FFF;
        padding: 12px 8px;
        width: 99%;
        margin-top: 1px;
        border-bottom: 1px solid #DDD;
        border-left: 1px solid #DDD;
        border-right: 1px solid #DDD;
        display: none;
        max-height: 200px;
        overflow: auto;
    }

    .datalistaktifitas {
        display: block;
        cursor: pointer;
        color: #4E4E4E;
        font-size: 14px;
        border-bottom: 1px solid #EEE;
        padding: 5px;
    }

    .datalistaktifitas:hover {
        display: block;
        cursor: pointer;
        color: #175988;
        background: #F8F8F8;
    }

    .title-page {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 20px;
        color: green;
    }

    .mycalendar {
        width: 100%;
        background-color: #FFF;
    }


    .date_cal {
        width: auto;
    }

    .null {
        display: inline-block;
        width: 14%;
        height: 60px;
        display: inline-block;
        font-size: 0.9rem;
        text-align: right;
        color: #FFF;
        border: 1px solid #EEE;
        padding: 2px;
    }


    .list-tanggal {
        width: 14%;
        height: auto;
        display: inline-block;
        font-size: 0.7rem;
        text-align: right;
        color: #333 !important;
        border-bottom: 1px solid #F8F8F8;
        padding: 2px;

    }


    .weekend {
        width: 14%;
        height: auto;
        display: inline-block;
        font-size: 0.7rem;
        text-align: right;
        color: #900 !important;
        border-bottom: 1px solid #F00;
        padding: 2px;

    }

    .nama_hari {
        font-size: 11px;
    }

    .tanggal {
        font-size: 16px;
        font-weight: bold;
    }

    .badge {
        padding: 5px;
        color: #FFF;
        display: block;
        margin-top: 6px;

    }
</style>

<head>
</head>

<body>
    <!-- Left Panel -->
    <?php $this->load->view('master2/sidemenu'); ?>
    <!-- Left Panel -->
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <?php $this->load->view('master2/topmenu'); ?>
        <!-- Header-->
        <?php

        $id_pegawai = $detPegawai[0]->id_pegawai;
        $nama = $detPegawai[0]->nama;

        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');
        //$tahun = '2021';
        //$mo    = date('m');
        //$bulan = $mo - 1;


        $periode       = $tahun . '-' . $bulan;
        $tgl_dari      = $periode . '-01';
        $day           = date('t', strtotime($tgl_dari));
        $tgl_sampai    = $periode . '-' . $day;

        $prev_month = $bulan - 1;
        $next_month = $bulan + 1;

        $prev_year = '2021';
        $next_year = '2021';


        $totalInputan = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
        $jamkerja    = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);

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


        //print_array($data_absen);

        ?>
        <div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1> <?php echo '<strong>' . $nama . '</strong>';  ?></h1>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li><a href="#">Kinerja</a></li>
                                    <li class="active"> Aktifitas</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="content">
            <div class="animated fadeIn">
                <div class="row">

                    <div class="col-lg-4">

                        <div class="card">

                            <div class="card-body">


                                <a href="<?php echo base_url(); ?>kinerja/create_session_periode/<?php echo $prev_month . '/' . $prev_year; ?>">
                                    <i class="fa fa-chevron-circle-left"></i>
                                </a>
                                <?php echo getNamaBulan($bulan); ?> <?php echo $tahun; ?>

                                <a href="<?php echo base_url(); ?>kinerja/create_session_periode/<?php echo $next_month . '/' . $next_year; ?>"><i class="fa fa-chevron-circle-right"></i> </a>


                                <br> <br>

                                <div class="mycalendar">

                                    <div id="date_calendar">

                                        <?php


                                        for ($i = 0; $i < 30; $i++) {
                                            $tgl = $i + 1;
                                            $fullDate = $periode . '-' . $tgl;
                                            $formatDate2 = format_db($fullDate);

                                            $dataAktifitas =  $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $formatDate2);
                                            $data_absen    = $this->master_model->getAbsensiTidakHadirByDate($id_pegawai, $formatDate2);

                                            //print_array($data_absen);

                                            $hari = format_hari($formatDate2);

                                            $class_bg = '';

                                            $totalVolume = 0;
                                            if (!empty($dataAktifitas)) {
                                                for ($c = 0; $c < count($dataAktifitas); $c++) {
                                                    $volume = $dataAktifitas[$c]->volume;
                                                    $waktu = $dataAktifitas[$c]->waktu;
                                                    $status = $dataAktifitas[$c]->status;
                                                    $total = $volume * $waktu;
                                                    $totalVolume = $totalVolume + $total;



                                                    if ($status == 1) {
                                                        $class_bg = 'badge bg-success';
                                                    } else if ($status == 2) {
                                                        $class_bg = 'badge bg-danger';
                                                    } else {
                                                        $class_bg = 'badge bg-warning';
                                                    }
                                                }
                                            } //close if

                                            if ($totalVolume == 0) {
                                                $class_bg = 'badge bg-light';
                                            }


                                            if (!empty($data_absen)) {
                                                $jns_absen = $data_absen[0]->jns_absen;

                                                if ($jns_absen == 'CUTI') {
                                                    $class_bg = 'badge bg-info';
                                                    $totalVolume = 'CUTI';
                                                } else {
                                                    $class_bg = 'badge bg-danger';
                                                    $totalVolume = 'SAKIT';
                                                }
                                            }


                                            if ($hari == 'Sabtu' || $hari == 'Minggu') {
                                                $class_day = 'weekend';
                                            } else {
                                                $class_day = '';
                                            }

                                            echo '<div class="list-tanggal ' . $class_day . '" id="' . $formatDate2 . '" data-toggle="modal" data-target="#scrollmodal"> 

                                                    <a>
                                                     <center> <span class="nama_hari">' . $hari . '</span>  </center> 
                                                    
                                                     <span class="tanggal"> ' . $tgl . ' </span>
                                                     <br>
                                                     <span class="' . $class_bg . '">' . $totalVolume . '</span>
                                                    
                                                   </a> 
                                                </div>';
                                        }
                                        ?>


                                    </div>


                                </div>


                                <p>&nbsp;</p>
                                <div class="card-body">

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

                                    <a href="<?php echo base_url(); ?>kinerja/input_kinerja" class="btn btn-info">Input Kinerja dari Komputer</a>


                                    <!-- <div class="progress-box progress-2">
                                        <h4 class="por-title">Aktifitas Ditolak</h4>
                                        <div class="por-txt">99,658 Users (90%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-4" role="progressbar" style="width: 90%;" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div> -->



                                </div>


                            </div>
                        </div>
                    </div>





                    <div class="col-lg-8">
                        <div class="card">

                            <div class="card-body" id="data_aktifitas">

                                Pilih tanggal

                            </div>
                        </div>
                    </div>



                    <div class="modal fade" id="scrollmodal" tabindex="-1" role="dialog" aria-labelledby="scrollmodalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="scrollmodalLabel">Input Aktifitas Kinerja Pegawai</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        loading
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>



                    <div class="modal fade none-border" id="event-modal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title"><strong>Add New Event</strong></h4>
                                </div>
                                <div class="modal-body"></div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-success save-event waves-effect waves-light">Create event</button>
                                    <button type="button" class="btn btn-danger delete-event waves-effect waves-light" data-dismiss="modal">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>
            </div><!-- .animated -->
        </div><!-- .content -->

        <div class="clearfix"></div>


        <?php $this->load->view('master2/footer'); ?>

    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/moment@2.22.2/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.9.0/dist/fullcalendar.min.js"></script>



    <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script type="text/javascript" src="<?php echo NEW_JS_PATH; ?>jquery-clock-timepicker.js"></script>

    <script>
        $(document).ready(function() {
            id_pegawai = '<?php echo $id_pegawai; ?>';

            $(".list-tanggal").click(function() {
                var tanggal = $(this).attr("id");

                $(".modal-body").html('loading');

                $.ajax({
                    type: 'POST',
                    url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/kinerja/get_list_aktifitas_hp',
                    data: "tanggal=" + tanggal + "&id_pegawai=" + id_pegawai,
                    success: function(msg) {
                        $(".modal-body").html(msg);
                    }
                })
            });

        });
    </script>






</body>

</html>