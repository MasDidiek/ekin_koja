<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->

<head>
    <?php $this->load->view('master2/meta'); ?>

    <style>
        .loader {
            border: 10px solid #f3f3f3;
            border-radius: 50%;
            border-top: 10px solid #3498db;
            width: 60px;
            height: 60px;
            -webkit-animation: spin 2s linear infinite;
            /* Safari */
            animation: spin 2s linear infinite;


        }

        /* Safari */
        @-webkit-keyframes spin {
            0% {
                -webkit-transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
        <?php

        $id_pegawai = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');
        $nip = $this->session->userdata('nip');
        $pin = substr($nip, -4);

        $bulan_capaian   = $this->session->userdata('bulan_capaian');
        $tahun_capaian   = $this->session->userdata('tahun_capaian');
        $prd = $tahun_capaian . '-' . $bulan_capaian;
        $periode = date('Y-m', strtotime($prd));

        $data_kinerja = $this->Kinerja_model->getDataKinerja($id_pegawai, $bulan_capaian, $tahun_capaian);
        //print_array($data_kinerja);
        $total_input = $data_kinerja['input'];
        $disetujui = $data_kinerja['disetujui'];
        $ditolak = $data_kinerja['ditolak'];

        if ($total_input != 0) {
            $total_input = rupiah($total_input);
        }

        if ($disetujui != 0) {
            $disetujui = rupiah($disetujui);
        }

        $nama_bulan         = getBulan($bulan_capaian);


        $nama = $this->session->userdata('nama');
        $list_bulan = array_bulan();

        $today = date('Y-m-d');


        if ($bulan_capaian < 1) {
            $bulan_capaian  = 12;
        } else {
            $bulan_capaian  = $bulan_capaian;
        }


        ?>


        <div class="content">
            <div class="animated fadeIn">
                <div class="row">


                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="page-title">
                                    <h1> Dashboard</h1>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-md-6">
                                        <form method="post" action="<?php echo base_url(); ?>dashboard/filter_periode" id="filter_date">
                                            <select name="bulan" class="form-control" style="width: 200px; float:left">
                                                <?php
                                                for ($a = 0; $a < count($list_bulan); $a++) {

                                                    if ($bulan_capaian == $a) {
                                                        echo '<option value="' . $a . '" selected>' . $list_bulan[$a] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $a . '">' . $list_bulan[$a] . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>


                                            <select name="tahun" class="form-control" style="width: 100px; float:left; margin:0 10px">
                                                <?php
                                                for ($t = 2021; $t < 2025; $t++) {

                                                    if ($tahun_capaian == $t) {
                                                        echo '<option value="' . $t . '" selected>' . $t . '</option>';
                                                    } else {
                                                        echo '<option value="' . $t . '">' . $t . '</option>';
                                                    }
                                                }
                                                ?>


                                            </select>

                                            <button type="submit" class="btn btn-info">Submit</button>
                                        </form>

                                    </div>


                                </div>

                                <p>&nbsp;</p>

                                <h2>Capaian</h2>
                                <br>
                                <table class="table table-bordered text-center">
                                    <tr>

                                        <th>Bobot Aktifitas</th>
                                        <th>Perilaku</th>
                                        <th>Serapan</th>
                                        <th>Total Capaian</th>
                                    </tr>

                                    <tr id="data_capaian" style="font-size: 20px; font-weight:bold">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>


                                <h2>Absensi</h2>
                                <br>
                                <table class="table table-bordered text-center">
                                    <tr>
                                        <th>Telat</th>
                                        <th>Pulang Cepat</th>
                                        <th>Sakit</th>
                                        <th>Izin</th>
                                        <th>Cuti</th>

                                    </tr>

                                    <tr id="data_rekap_absen" class="text-primary" style="font-size: 20px; font-weight:bold">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>

                                <br>
                                <h2>perhitungan TKD</h2>
                                <br>

                                <div id="data_tkd">

                                    <img src="<?php echo base_url(); ?>new_assets/images/loading_baru.gif" width="60"> loading data...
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
    <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>



    <script>
        $(document).ready(function() {

            // $.ajax({
            //     type: "POST",
            //     url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/dashboard/ajaxGetDataAbsensi',
            //     data: "",
            //     success: function(msg) {
            //         $("#dataabsen").html(msg);
            //     }

            // });

            $.ajax({
                type: "POST",
                url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/dashboard/ajaxUpdateRekapAbsensi',
                data: "",
                success: function(msg) {
                    $("#data_rekap_absen").html(msg);
                }

            });

            $.ajax({
                type: "POST",
                url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/dashboard/ajaxGetCapaianKinerja',
                data: "",
                success: function(msg) {
                    $("#data_capaian").html(msg);

                }

            });


            $.ajax({
                type: "POST",
                url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/dashboard/getDataPerhitunganTKD',
                data: "",
                success: function(msg) {
                    $("#data_tkd").html(msg);
                }

            });





        });
    </script>



</body>

</html>