<!doctype html>
<html class="no-js" lang="">

<head>
    <!--<![endif]-->
    <?php $this->load->view('master2/meta'); ?>
    <style>
        #table-header table tr td {
            font-size: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-weight: bold;
            border: none;
            text-align: left;
        }


        table {
            width: 100%;
        }

        table tr th {
            font-size: 15px;
            padding: 7px;
            border: 1px solid #DDD;
            background-color: cadetblue;
            color: #FFF;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            text-transform: uppercase;
        }

        table tr td {
            font-size: 14px;
            padding: 7px;
            border: 1px solid #DDD;
            text-align: center;
            color: #333;
            font-family: Verdana, Geneva, Tahoma, sans-serif
        }

        .btn {
            font-size: 14px;
        }

        .btn-default {
            border: 1px solid cadetblue;
            color: cadetblue;
        }

        .btn-default:hover {
            border: 1px solid darkcyan;
            color: darkcyan;
        }
    </style>

</head>

<body>
    <!-- Left Panel -->
    <?php $this->load->view('master2/sidemenu'); ?>
    <!-- Left Panel -->
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <?php $this->load->view('master2/topmenu'); ?>
        <!-- Header-->

        <div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1> Kehadiran</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active"> Absensi Kehadiran</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="animated fadeIn">

                <?php

                $tahun          = $this->session->userdata('periode_tahun');
                $bulan          = $this->session->userdata('periode_bulan');

                $usergroup = $this->session->userdata('usergroup');


                $list_bulan = array_bulan();
                $url_nama = $this->uri->segment(4);
                $periode = $tahun . '-' . $bulan;


                $shift = $detailPegawai[0]->shift;
                $nama  = $detailPegawai[0]->nama_pegawai;
                $nip   = $detailPegawai[0]->nip;
                $id_pegawai = $detailPegawai[0]->id_pegawai;
                $pin       = substr($nip, -4);
                ?>
                <div class="card">
                    <div class="card-body">

                        <div id="table-header">
                            <table>
                                <tr>
                                    <td width="130">Nama</td>
                                    <td width="30"> : </td>
                                    <td><?php echo $nama; ?></td>
                                </tr>
                                <tr>
                                    <td>NIP</td>
                                    <td> : </td>
                                    <td><?php echo $nip; ?></td>
                                </tr>
                                <tr>
                                    <td>Periode</td>
                                    <td> : </td>
                                    <td><?php echo date('F Y', strtotime($periode)); ?></td>
                                </tr>

                            </table>
                        </div>

                        <hr>
                        <a href="<?php echo base_url(); ?>absensi/print_absen/<?php echo  $pin . '/' . $id_pegawai . '/' . $url_nama; ?>" class="btn btn-default pull-right" target="_blank">
                            <i class="fa fa-print"></i>
                            Print Absen</a>
                        <a href="<?php echo base_url(); ?>absensi/sinkron_data_absen/<?php echo  $pin . '/' . $id_pegawai . '/' . $url_nama; ?>" class="btn btn-info pull-right" style="margin-right: 5px;">
                            <i class="fa fa-refresh"></i>
                            Sinkron Absen</a>
                        <div class="clearfix"></div>
                        <br>

                        <?php


                        if ($shift == 0) {
                            $this->load->view('absensi/admin/absensi_reguler');
                        } else {
                            $this->load->view('absensi/admin/absensi_shift');
                        }



                        // if ($usergroup == 3) {


                        //     # superadmin
                        //     if ($shift == 0) {
                        //         $this->load->view('superadmin/absensi_reguler');
                        //     } else {
                        //         $this->load->view('superadmin/absensi_shift');
                        //     }
                        // } else {
                        //     #admin kelurahan
                        //     if ($shift == 0) {
                        //         $this->load->view('absensi/admin/absensi_reguler');
                        //     } else {
                        //         $this->load->view('absensi/admin/absensi_shift');
                        //     }
                        // }


                        ?>
                    </div>

                </div>

            </div><!-- .animated -->
        </div><!-- .content -->
        <div class="clearfix"></div>
        <?php $this->load->view('master2/footer'); ?>
    </div><!-- /#right-panel -->
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>

</body>

</html>