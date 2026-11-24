<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>


    <style>
        .cleaner {
            clear: both;
        }

        .total-capaian-kinerja {
            border: 1px solid #2B74B8;
            background: #FFF;
            color: #10628F;
            border-radius: 5px;
        }

        .total-capaian-kinerja span {
            font-size: 36px;
            font-weight: bold;
            color: #0C7EAD;
            padding: 10px;
        }

        .box-kinerja {
            border-top: 1px solid #CCC;
            color: #333;
            padding-top: 10px;
        }

        .box-divider {
            width: 31.5%;
            float: left;
            margin-right: 5px;
            text-align: center;
        }

        .box-center {
            border-left: 1px solid #EEE;
            border-right: 1px solid #EEE;
            padding: 0 10px;
        }

        .header-box {
            background: #3F89D7;
            color: #FFF;
            padding: 10px;
            border-top-right-radius: 5px;
            border-top-left-radius: 5px;
        }


        .formm-control {
            padding: 5px 10px;
            border: 1px solid #CCC;
            margin-bottom: 10px;
        }

        .btn-submit {
            background: #1182AB;
            color: #FFF;
            padding: 7px 12px;
            border: none;
        }

        .btn-submit:hover {
            background: #147897;
        }


        #modal {
            left: 50%;
            margin: -250px 0 0 -32%;
            opacity: 0;
            position: absolute;
            top: -50%;
            visibility: hidden;
            width: 45%;
            box-shadow: 0 3px 7px rgba(0, 0, 0, .25);
            box-sizing: border-box;
            transition: all .4s ease-in-out;
            -moz-transition: all .4s ease-in-out;
            -webkit-transition: all .4s ease-in-out;
            z-index: 999;
        }

        #modal:target {
            opacity: 1;
            top: 50%;
            visibility: visible
        }


        #modal .header,
        #modal .footer {
            border-bottom: 1px solid #1ABC9C;
            border-radius: 5px 5px 0 0
        }

        #modal .footer {
            border: none;
            border-top: 1px solid #508ecc;
            border-radius: 0 0 5px 5px
        }

        #modal h2 {
            margin: 0;
            color: #900
        }

        #modal .btn {
            float: right
        }

        #modal .copy,
        #modal .header,
        #modal .footer {
            padding: 10px;
            color: #333
        }

        .modal-content {
            background: #508ecc;
            position: relative;
            z-index: 20;
            border-radius: 5px;
            color: #333;

        }

        #modal .copy {
            background: #FFF;
            padding: 20px;
        }

        #modal .overlay {
            background-color: #000;
            background: rgba(0, 0, 0, .8);
            height: 100%;
            left: 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 10
        }

        .btn {
            display: inline-block;
            margin: 0 5px;
            padding: 10px 15px;
            font-size: 16px;
        }

        .btn-default {
            border: 1px solid #CCC;
        }

        .btn-default:hover {
            background: #EEE;
        }

        .left-side {
            float: left;
            width: 63%;
            height: 200px;

        }


        .right-side {
            float: right;
            width: 35%;
            height: 200px;

        }
    </style>

</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex justify-content-center">
                <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
                    <a class="navbar-brand brand-logo" href="index.html"><img src="<?php echo base_url(); ?>assets/images/new_image/new_logo.PNG" alt="logo" /></a>
                    <a class="navbar-brand brand-logo-mini" href="index.html"><img src="<?php echo base_url(); ?>assets/images/new_image/logo-mini.svg" alt="logo" /></a>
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

            <?php $this->load->view('master/new_menu'); ?>
            <?php
            $id_pegawai = $this->session->userdata('id_user');
            $usergroup = $this->session->userdata('usergroup');


            $bulan_capaian   = $this->session->userdata('bulan_capaian');
            $tahun_capaian   = $this->session->userdata('tahun_capaian');

            $nama = $this->session->userdata('nama');
            $list_bulan = array_bulan();

            $today = date('Y-m-d');
            ?>



            <div id="modal">
                <div class="modal-content">
                    <div class="header">
                        <div style="color:#FFF; font-size:30px">Welcome back,</div>
                    </div>
                    <div class="copy">
                        <h1> Hi, <strong><?php echo ucwords(strtolower($nama)); ?></strong></h1>

                        <div class="left-side">

                            <!-- <h2>Jangan lupa untuk mengisi ekinerja setiap hari. </h2>
            <p>&nbsp;</p>
            <h5>pengisian kinerja paling lambat setiap tanggal 5 setiap bulannya dan akan ditutup setelahnya.</h5>-->



                            <h2>Jangan lupa untuk mengisi ekinerja setiap hari. </h2>
                            <p>&nbsp;</p>
                            Waktu pengisian ekinerja anda tinggal <strong>2 hari</strong> lagi. segera isi ekinerja
                            anda!

                        </div>

                        <div class="right-side">
                            <img src="<?php echo base_url(); ?>assets/images/input_kinerja.png" alt="input kinerja">
                        </div>

                        <div style="clear:both"></div>



                        <p>&nbsp;</p>




                        <a href="#" class="btn btn-default"><i class=" mdi mdi-window-close "></i> Tutup</a>

                        <a href="<?php echo base_url('kinerja/input_aktifitas_utama/' . $today); ?>" class="btn btn-info pull-left">
                            <i class="mdi mdi-pencil-box-outline "></i> Input Kinerja Hari Ini</a>

                    </div>




                </div>
                <div class="overlay"></div>
            </div>

            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row">
                        <div class="col-md-12 grid-margin">
                            <div class="d-flex justify-content-between flex-wrap">
                                <div class="d-flex align-items-end flex-wrap">
                                    <div class="mr-md-3 mr-xl-5">
                                        <h2>Welcome back, </h2>
                                        <p class="mb-md-0"> Hi,
                                            <strong><?php echo ucwords(strtolower($nama)); ?></strong>
                                            <br> Selamat Datang di ekineja Puskesmas Kecamatan Cilincing
                                        </p>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    <?php

                    //print_array($this->session->userdata);



                    if ($bulan_capaian < 1) {
                        $bulan_capaian  = 12;
                    } else {
                        $bulan_capaian  = $bulan_capaian;
                    }

                    $nama_bulan         = getBulan($bulan_capaian);



                    //	print_array($this->session->userdata);
                    if (!empty($rekap_tkd)) {
                        $bobot = $rekap_tkd[0]->bobot_aktifitas;
                        $perilaku = $rekap_tkd[0]->perilaku;
                        $serapan = $rekap_tkd[0]->serapan;
                        $total = $rekap_tkd[0]->total;
                        $total_menit = $rekap_tkd[0]->total_menit;
                    } else {
                        $bobot = 0;
                        $perilaku = 0;
                        $serapan =  0;
                        $total =  0;
                        $total_menit = 0;
                    }

                    $cuti   = $rekap_absensi[0]->cuti;
                    $pdp    = $rekap_absensi[0]->positif_covid;
                    $izin   = $rekap_absensi[0]->izin;
                    $sakit   = $rekap_absensi[0]->sakit;
                    $telat  = $rekap_absensi[0]->terlambat;
                    $alpa   = $rekap_absensi[0]->alpa;
                    $pulang_cepat   = $rekap_absensi[0]->pc;




                    $nama            = $data_pegawai[0]->nama;
                    $jabatan        = $data_pegawai[0]->jabatan;
                    $status_kerja      = $data_pegawai[0]->status_kerja;
                    $gp              = $data_pegawai[0]->gaji_pokok;
                    $pengali           = $data_pegawai[0]->pengali;

                    $tkd_pokok          = $gp * $pengali; //tkd pokok




                    ?>


                    <a href="#modal" id="open_modal">
                        Info Ekinerja
                    </a>


                    <div class="row bg-white py-3">

                        <div class="col-md-12">
                            <h3>Capaian Kinerja Pegawai</h3>
                            <br>


                            <form method="post" action="<?php echo base_url(); ?>dashboard/create_session_capaian" id="from_capaian_kinerja">
                                <select name="bulan" class="formm-control">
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

                                <select name="tahun" class="formm-control">
                                    <?php
                                    if ($tahun_capaian == 2020) {
                                        echo '<option value="2020" selected>2020</option>
                                                        <option value="2021">2021</option>';
                                    } else {
                                        echo '<option value="2020">2020</option>
                                                        <option value="2021" selected>2021</option>';
                                    }
                                    ?>


                                </select>

                                <button type="submit" class="btn-submit">Submit</button>
                            </form>

                            <br> <br>
                            <div class="total-capaian-kinerja">
                                <div class="header-box">
                                    Total Capaian &nbsp; - &nbsp; <strong style="color:#F8F8F8"><?php echo getBulan($bulan_capaian) . ' ' . $tahun_capaian; ?></strong>
                                </div>

                                <br>
                                <center>
                                    <span><?php echo $total; ?>%</span>
                                </center>

                                <br>
                                <div class="box-kinerja">
                                    <div class="box-divider">
                                        Kinerja <br>
                                        <h4 style="margin-top:10px; color:#D0810E"> <?php echo $bobot; ?>%</h4>

                                    </div>
                                    <div class="box-divider  box-center">
                                        Perilaku <br>
                                        <h4 style="margin-top:10px; color:#E51215"> <?php echo $perilaku; ?>%</h4>

                                    </div>
                                    <div class="box-divider">
                                        Serapan <br>
                                        <h4 style="margin-top:10px; color:#19962F"> <?php echo $serapan; ?>%</h4>

                                    </div>
                                    <div class="cleaner"></div>

                                </div>




                            </div>

                        </div>
                        <!--col-md-12-->

                        <div class="cleaner"></div>

                        <br><br><br>

                        <div class="col-md-12">

                            <br>
                            <div class="total-capaian-kinerja">
                                <div class="header-box" style="background:#F0F0F0; color:#000">
                                    <strong style="color:#000">Absensi</strong>
                                </div>

                                <br>
                                <center>
                                    <span><?php echo $total_menit; ?> <small> menit </small> </span>
                                </center>

                                <br>
                                <div class="box-kinerja">
                                    <div class="box-divider">
                                        Terlambat <br>
                                        <h4 style="margin-top:10px; color:#E4930D"> <?php echo $telat; ?> <small>
                                                menit</small></h4>
                                        <hr>
                                        Pulang Cepat <br>
                                        <h4 style="margin-top:10px; color:#E4930D"> <?php echo $pulang_cepat; ?> <small>
                                                menit</small></h4>

                                    </div>
                                    <div class="box-divider  box-center">
                                        izin <br>
                                        <h4 style="margin-top:10px; color:#E51215"> <?php echo $izin; ?> <small>
                                                hari</small></h4>

                                        <hr>
                                        Sakit<br>
                                        <h4 style="margin-top:10px; color:#E51215"> <?php echo $sakit; ?> <small>
                                                hari</small></h4>


                                    </div>
                                    <div class="box-divider">
                                        Cuti <br>
                                        <h4 style="margin-top:10px; color:#19962F"> <?php echo $cuti; ?> <small>
                                                hari</small></h4>

                                        <hr>
                                        Isolasi Mandiri <br>
                                        <h4 style="margin-top:10px; color:#19962F"> <?php echo $pdp; ?> <small>
                                                hari</small></h4>


                                    </div>
                                    <div class="cleaner"></div>

                                </div>




                            </div>

                        </div>
                        <!--col-md-12-->

                        <div class="col-md-12">
                            <?php
                            $pajak2  = 0;
                            $tgl_laporan =  $tahun_capaian . '-' . $bulan_capaian . '-01';
                            $jmhDiterima  = 0;
                            //  print_array($rekap_tunjangan);

                            if (!empty($rekap_tunjangan)) {

                                $nama_pegawai  = $rekap_tunjangan[0]->nama;
                                $nama_jabatan  = $rekap_tunjangan[0]->jabatan;
                                $total_capaian = $rekap_tunjangan[0]->capaian;
                                $bpjskes      = $rekap_tunjangan[0]->bpjs_kes;
                                $jamsostek       = $rekap_tunjangan[0]->jamsostek;
                                $periode       = $rekap_tunjangan[0]->periode;

                                $tkd_pokok = $rekap_tunjangan[0]->tkd_pokok;
                                $pajak_pph21 = $rekap_tunjangan[0]->pph21;
                                $masa_kerja = $rekap_tunjangan[0]->masa_kerja;
                                $keterangan = $rekap_tunjangan[0]->keterangan;

                                $lebih_bayar  = $rekap_tunjangan[0]->lebih_bayar;
                                $kurang_bayar  = $rekap_tunjangan[0]->kurang_bayar;

                                $tkd_bruto = round($total_capaian * $tkd_pokok / 100);

                                $total_tkd_bruto =  $tkd_bruto;


                                if ($lebih_bayar <> 0) {
                                    $total_tkd_bruto = $tkd_bruto + $lebih_bayar;
                                }

                                if ($kurang_bayar <> 0) {
                                    $total_tkd_bruto = $tkd_bruto - $lebih_bayar;
                                }

                                $pph21_plus = $total_tkd_bruto * 0.05;


                                $potongan = $pph21_plus + $bpjskes + $jamsostek;

                                $totalTHP =  $total_tkd_bruto - $potongan;
                            } else {
                                $total_tkd   = 0;
                                $pph    = 0;
                                $bpjs_kes   = 0;
                                $jamsostek   = 0;
                                $thp  = 0;
                                $pajak_pph21 = 0;
                                $tkd_bruto = 0;
                                $bpjskes = 0;
                                $totalTHP  = 0;
                            }

                            ?>
                            <br>
                            <div class="total-capaian-kinerja">
                                <div class="header-box" style="background:#F0F0F0; color:#000">
                                    <strong style="color:#000">Perhitungan TKD</strong>
                                </div>

                                <br>
                                <center>
                                    <span> <small> Rp.</small> <?php echo rupiah($totalTHP); ?> </span>
                                    <div class="info">Jumlah diterima</div>
                                </center>

                                <br>

                                <div style="padding:10px">


                                    <table class="table">
                                        <tr>
                                            <td><strong>TKD Bruto ( <font style="color:#1558A7">TKD Pokok x capaian
                                                        kinerja</font>)</strong></td>
                                            <td align="right"></td>
                                        </tr>
                                        <tr style="background-color:paleturquoise;">
                                            <td><strong>= <?php echo rupiah($tkd_pokok); ?> x
                                                    <?php echo $total; ?></strong>
                                            </td>
                                            <td align="right"><strong><?php echo rupiah($tkd_bruto); ?> </strong></td>
                                        </tr>

                                        <tr>
                                            <td>&nbsp; &nbsp; &nbsp; + &nbsp;Lebih Bayar Pajak </td>
                                            <td align="right"><strong><?php echo rupiah($lebih_bayar); ?> </strong></td>
                                        </tr>
                                        <tr>
                                            <td>&nbsp; &nbsp; &nbsp; - &nbsp;Kurang Bayar Pajak </td>
                                            <td align="right"><strong><?php echo rupiah($kurang_bayar); ?> </strong>
                                            </td>
                                        </tr>

                                        <tr style="background-color: #EEE;">
                                            <td style="font-size: 18px;"><strong>Total</strong> </td>
                                            <td style="font-size: 18px;" align="right">
                                                <strong><?php echo rupiah($total_tkd_bruto); ?> </strong>
                                            </td>
                                        </tr>


                                        <tr>
                                            <td colspan="2"><strong>+ Potongan</strong></td>

                                        </tr>

                                        <tr>
                                            <td> &nbsp; - PPh 21</td>
                                            <td align="right"><?php echo rupiah($pph21_plus); ?> </td>
                                        </tr>



                                        <tr>
                                            <td> &nbsp; - BPJS</td>
                                            <td align="right"><?php echo rupiah($bpjskes); ?> </td>
                                        </tr>
                                        <tr>
                                            <td> &nbsp; - BPJS TK</td>
                                            <td align="right"><?php echo rupiah($jamsostek); ?> </td>
                                        </tr>

                                        <tr style="background-color: palegreen; color:darkgreen">
                                            <td style="font-size: 18px;"><strong>Total</strong></td>
                                            <td style="font-size: 18px;" align="right">
                                                <strong><?php echo rupiah($totalTHP); ?> </strong>
                                            </td>
                                        </tr>


                                    </table>
                                </div>



                            </div>

                        </div>
                        <!--col-md-12-->



                    </div>



                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2020 <a href="https://www.puskesmascilincing.id/" target="_blank">Puskesmas Kecamatan
                                Cilincing</a>. All rights reserved.</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made
                            with <i class="mdi mdi-heart text-danger"></i></span>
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
    <script src="<?php echo NEW_JS_PATH; ?>vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page-->
    <script src="<?php echo NEW_JS_PATH; ?>jquery.dataTables.js"></script>
    <script src="<?php echo NEW_JS_PATH; ?>dataTables.bootstrap4.js"></script>
    <!-- End plugin js for this page-->
    <!-- inject:js -->
    <script src="<?php echo NEW_JS_PATH; ?>off-canvas.js"></script>
    <script src="<?php echo NEW_JS_PATH; ?>hoverable-collapse.js"></script>
    <script src="<?php echo NEW_JS_PATH; ?>template.js"></script>
    <script>
        $(document).ready(function(e) {
            //window.location.href = "<?php echo base_url(); ?>dashboard/new_dashboard#modal";

            $(".update_absensi").click(function() {
                $(".loading-process").show();


                $.ajax({
                    type: 'POST',
                    url: '<?php echo EKIN; ?>absensi/update_data_my_absensi',
                    data: "",
                    success: function(msg) {
                        $(".loading-process").html(msg);
                        //window.location.reload();
                        window.setInterval('refresh()', 4000);
                    }
                })
                return false;

            });

            // Refresh or reload page.




        });
    </script>
    <!-- End custom js for this page-->
</body>

</html>