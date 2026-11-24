<!DOCTYPE html>
<html lang="en">

<head>

    <?php

    define('CALESTIAL_PATH', base_url() . 'assets/calestial/');

    //print_array($this->session->userdata);
    ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Ekinerja Puskesmas Cilincing</title>
    <!-- base:css -->
    <link rel="stylesheet" href="<?php echo CALESTIAL_PATH; ?>font/typicons.css">
    <link rel="stylesheet" href="<?php echo CALESTIAL_PATH; ?>css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="<?php echo CALESTIAL_PATH; ?>css/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
      .mytable{
        width: 100%;
        border-collapse: collapse;
      }

      .mytable th, td{
        font-family: 'Heebo', sans-serif;
        border: 1px solid #DDD;
        padding: 10px;
        text-align: center;
        font-size: 16px;
        color:#333;
      }

      th{
        background-color: #EEE
      }
  </style>

</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand brand-logo" href="<?php echo base_url(); ?>dashboard/index"><img src="<?php echo base_url(); ?>assets/images/logo_puskes_ori.png" alt="logo" /></a>
                <a class="navbar-brand brand-logo-mini" href="index.html"><img src="images/logo-mini.svg" alt="logo" /></a>
                <button class="navbar-toggler navbar-toggler align-self-center d-none d-lg-flex" type="button" data-toggle="minimize">
                    <i class="fa fa-bars"></i>
                </button>
            </div>

            <?php

            $nama = $this->session->userdata('nama');
            $nip = $this->session->userdata('nip');
            ?>
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">

                <ul class="navbar-nav navbar-nav-right">

                    <li class="nav-item nav-profile dropdown">
                        <a class="nav-link dropdown-toggle  pl-0 pr-0" href="#" data-toggle="dropdown" id="profileDropdown">
                            <i class="typcn typcn-user-outline mr-0"></i>
                            <span class="nav-profile-name"><?php echo $nama; ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                            <a class="dropdown-item">
                                <i class="typcn typcn-cog text-primary"></i>
                                Settings
                            </a>
                            <a href="<?php echo base_url(); ?>login/logout" class="dropdown-item">
                                <i class="typcn typcn-power text-primary"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
                    <span class="typcn typcn-th-menu"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <div class="theme-setting-wrapper">
                <div id="settings-trigger"><i class="typcn typcn-cog-outline"></i></div>
                <div id="theme-settings" class="settings-panel">
                    <i class="settings-close typcn typcn-delete-outline"></i>
                    <p class="settings-heading">SIDEBAR SKINS</p>
                    <div class="sidebar-bg-options" id="sidebar-light-theme">
                        <div class="img-ss rounded-circle bg-light border mr-3"></div>
                        Light
                    </div>
                    <div class="sidebar-bg-options selected" id="sidebar-dark-theme">
                        <div class="img-ss rounded-circle bg-dark border mr-3"></div>
                        Dark
                    </div>
                    <p class="settings-heading mt-2">HEADER SKINS</p>
                    <div class="color-tiles mx-0 px-4">
                        <div class="tiles success"></div>
                        <div class="tiles warning"></div>
                        <div class="tiles danger"></div>
                        <div class="tiles primary"></div>
                        <div class="tiles info"></div>
                        <div class="tiles dark"></div>
                        <div class="tiles default border"></div>
                    </div>
                </div>
            </div>
            <!-- partial -->
            <!-- partial:partials/_sidebar.html -->
            <nav class="sidebar sidebar-offcanvas " id="sidebar">
                <ul class="nav">
                    <li class="nav-item">
                        <div class="d-flex sidebar-profile">
                            <div class="sidebar-profile-image">
                                <img src="<?php echo CALESTIAL_PATH; ?>faces/face29.png" alt="image">
                                <span class="sidebar-status-indicator"></span>
                            </div>
                            <div class="sidebar-profile-name">
                                <p class="sidebar-name">
                                    <?php echo $nama; ?>
                                </p>
                                <p class="sidebar-designation">
                                    <?php echo $nip; ?>
                                </p>
                            </div>
                        </div>
                        <div class="nav-search">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Type to search..." aria-label="search" aria-describedby="search">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="search">
                                        <i class="typcn typcn-zoom"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <p class="sidebar-menu-title">Dash menu</p>
                    </li>


                    <?php
                    $menu = array('Dashboard', 'Penilaian Kinerja', 'Capaian Kinerja', 'Listing TKD', 'Absensi', 'Data Pegawai', 'Data Cuti');
                    $controller = array('dashboard', 'admin/penilaian_kinerja', 'admin/capaian_kinerja', 'admin/listing_tkd', 'admin/absensi', 'admin/data_pegawai', 'cuti');
                    $icon = array('fa fa-home', 'fa fa-check-square', 'fa fa-area-chart', 'fa fa-file-text-o', 'fa fa-calendar', 'fa fa-users', 'fa fa-calendar-times-o');

                    for ($i = 0; $i < count($menu); $i++) {
                        echo '
                           <li class="nav-item">
                               <a class="nav-link" href="' . base_url() . '' . $controller[$i] . '">
                                   <i class="' . $icon[$i] . '"></i>
                                   <span class="menu-title" style="margin-left:10px">' . $menu[$i] . '</span>
                               </a>
                           </li> ';
                    }

                    ?>


                </ul>
                
            </nav>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row  mt-3">
                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Absensi Pegawai</h4>
                                    </div>

                                    <?php
                                        $pin = $this->uri->segment(4);
                                        $nama = $detail_pegawai[0]->nama_pegawai;
                                        $nip = $detail_pegawai[0]->nip;
                                        $id_pegawai = $detail_pegawai[0]->id_pegawai;
                                        $shift = $detail_pegawai[0]->shift;
                                                                                
                                        $bulan = $this->session->userdata('periode_bulan');
                                        $tahun = $this->session->userdata('periode_tahun');

                                        

                                        if ($bulan == '') {
                                            $bulan   = date('m');
                                            $tahun   = date('Y');
                                        }

                                        $periode = date('Y-m', strtotime($tahun . '-' . $bulan));

                                        

                                       
                                    ?>
                                    <div class="row">
                                        <div class="col-12">

                                                <h2><?php echo $nama;?> <br> <small><?php echo $nip;?></small></h2>
                                                <h4><?php  echo 'Periode : '.date('F Y', strtotime($periode));?></h4>

                                            <br>
                                           
                                        <?php
                                            if($shift==1){
                                        ?>



                                                <table class="mytable">

                                                <tr>
                                                    <th>Hari</th>
                                                    <th>Tanggal</th>
                                                    <th>Shift</th>
                                                    <th>Jam Kerja</th>
                                                    <th>Jam Absen <br />  (Masuk)</th>
                                                    <th>Jam Absen <br />  (Keluar)</th>
                                                    <th>Terlambat</th>
                                                    <th>P. Awal</th>
                                                </tr>

                                               <?php    
                                               
                                                    $keterangan_absen = '';
                                                    $lastDate = date('t', strtotime($periode)) + 1;

                                                    for ($t = 1; $t < $lastDate; $t++) {

                                                        $tanggal = $periode . '-' . $t;
                                                        $date = date('Y-m-d', strtotime($tanggal));

                                                        $absenMasuk  = $this->Absensi_model->getAbsenMasuk($pin, $date);
                                                        $absenPulang = $this->Absensi_model->getAbsenPulang($pin, $date);


                                                        $day = date('l', strtotime($tanggal));
                                                        $day_no = date('N', strtotime($tanggal));

                                                        $hari       = getNamahari($date);
                                                        $harilibur  = $this->Absensi_model->hariLibur($tanggal);
                                                        $telat =  0;
                                                        $pc = 0;

                                                        $shiftKerja = $this->Absensi_model->getShiftPegawai($id_pegawai, $date);
                                            
                                                        if($shiftKerja == 'OFF'){
                                                            $jam_kerja = '-';
                                                            $jam_masuk_kerja = '00:00:00';
                                                        }else{
                                                            $JamKerjaShift = $this->Absensi_model->getJamKerjaShift($shiftKerja);
                                                            $jam_masuk_kerja =  $JamKerjaShift[0]->jam_masuk;
                                                            $jam_kerja =   $jam_masuk_kerja.' - '. $JamKerjaShift[0]->jam_pulang;
    
                                                        }
                                                       
                                                      

                                                        if($absenMasuk == '-'){
                                                            if($jam_masuk_kerja == '00:00:00'){
                                                                $telat  = 0;
                                                            }else{
                                                                $telat  = 300;
                                                                $izin   =  $this->Absensi_model->getIzin($id_pegawai, $date);
                                                                $sakit  =  $this->Absensi_model->getSakit($id_pegawai, $date);
                                                                $DLP    =  $this->Absensi_model->getAbsenDLP($id_pegawai, $date);

                                                                if($izin[0] == true){
                                                                    $absenMasuk = $absenPulang = '<span class="text-warning">IZIN</span>';
                                                                    $telat = 0;
                                                                    $pc = 0;
                                                                }

                                                                if($sakit[0] == true){
                                                                    $absenMasuk = $absenPulang = '<span class="text-warning">SAKIT</span>';
                                                                    $telat = 0;
                                                                    $pc = 0;
                                                                }


                                                                if($DLP[0] == true){
                                                                    $absenMasuk = $absenPulang = '<span class="text-info">DL-PENUH</span>';
                                                                    $telat = 0;
                                                                    $pc = 0;
                                                                }
                                                            }
                                                            


                                                        }else{
                                                            $telat = hitungTelat($jam_masuk_kerja, $absenMasuk);
                                                        }



                                                        echo '
                                                        <tr>
                                                            <td> '.$hari.' </td>
                                                            <td> '.format_view($date).' </td>
                                                            <td>'.$shiftKerja.'</td>
                                                            <td> '.$jam_kerja.'  </td>
                                                            <td> '.$absenMasuk.' </td>
                                                            <td> '. $absenPulang.' </td>
                                                            <td> '.$telat.' </td>
                                                            <td> '.$pc.' </td>
                                                        </tr>
                                                        ';




                                                    }

                                                ?>

                                                </table>
                                                


                                            </table>



                                            <?php  }else{ ?>


                                            <table class="mytable">

                                                <tr>
                                                <th>Tanggal</th>
                                                    <th>Hari</th>
                                                    
                                                    <th>Jam Kerja</th>
                                                    <th>Jam Absen <br />  (Masuk)</th>
                                                    <th>Jam Absen <br />  (Keluar)</th>
                                                    <th>Terlambat</th>
                                                    <th>P. Awal</th>
                                                </tr>

                                                <?php
                                              

                                                    $keterangan_absen = '';
                                                    $lastDate = date('t', strtotime($periode)) + 1;

                                                    for ($t = 1; $t < $lastDate; $t++) {

                                                        $tanggal = $periode . '-' . $t;
                                                        $date = date('Y-m-d', strtotime($tanggal));

                                                        $absenMasuk  = $this->Absensi_model->getAbsenMasuk($pin, $date);
                                                        $absenPulang = $this->Absensi_model->getAbsenPulang($pin, $date);


                                                        $day = date('l', strtotime($tanggal));
                                                        $day_no = date('N', strtotime($tanggal));

                                                        $hari       = getNamahari($date);
                                                        $harilibur  = $this->Absensi_model->hariLibur($tanggal);
                                                        $telat =  0;
                                                        $pc = 0;

                                                        if($day_no < 6){
                                                        if ($hari == 'Jumat') {
                                                                $shiftCode = 'REG-JUM';
                                                                $JamKerjaShift = $this->Absensi_model->getJamKerjaShift($shiftCode);
                                                                $jam_masuk_kerja =  $JamKerjaShift[0]->jam_masuk;
                                                                $jam_kerja =   $jam_masuk_kerja.' - '. $JamKerjaShift[0]->jam_pulang;

                                                        } else {
                                                            $shiftCode = 'REG';
                                                            $JamKerjaShift = $this->Absensi_model->getJamKerjaShift($shiftCode);
                                                            $jam_masuk_kerja =  $JamKerjaShift[0]->jam_masuk;
                                                            $jam_kerja =   $jam_masuk_kerja.' - '. $JamKerjaShift[0]->jam_pulang;


                                                        }

                                                        if($absenMasuk == '-'){
                                                            $telat  = 300;
                                                            $izin   =  $this->Absensi_model->getIzin($id_pegawai, $date);
                                                            $sakit  =  $this->Absensi_model->getSakit($id_pegawai, $date);
                                                            $DLP    =  $this->Absensi_model->getAbsenDLP($id_pegawai, $date);

                                                            if($izin[0] == true){
                                                                $absenMasuk = $absenPulang = '<span class="text-warning">IZIN</span>';
                                                                $telat = 0;
                                                                $pc = 0;
                                                            }

                                                            if($sakit[0] == true){
                                                                $absenMasuk = $absenPulang = '<span class="text-warning">SAKIT</span>';
                                                                $telat = 0;
                                                                $pc = 0;
                                                            }


                                                            if($DLP[0] == true){
                                                                $absenMasuk = $absenPulang = '<span class="text-info">DL-PENUH</span>';
                                                                $telat = 0;
                                                                $pc = 0;
                                                            }


                                                        }else{
                                                            $telat = hitungTelat($jam_masuk_kerja, $absenMasuk);
                                                        }


                                                        }else{
                                                            $jam_kerja = '-';

                                                        }



                                                        if ($harilibur == '') {


                                                        }else{

                                                            $telat = 0;
                                                            $pc = 0;
                                                            $absenMasuk  = '<span class="text-info"><strong>'.$harilibur.'</strong></span>';
                                                            $absenPulang = '<span class="text-info"><strong>'.$harilibur.'</strong></span>';
                                                        }

                                                        echo '
                                                        <tr>
                                                             <td> '.$t.' </td>
                                                            <td> '.$hari.' </td>
                                                            
                                                            <td> '.$jam_kerja.'  </td>
                                                            <td> '.$absenMasuk.' </td>
                                                            <td> '. $absenPulang.' </td>
                                                            <td> '.$telat.' </td>
                                                            <td> '.$pc.' </td>
                                                        </tr>
                                                        ';




                                                    }

                                                ?>

                                                </table>
                                                
                                                <?php } ?>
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
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- base:js -->
    <script src="<?php echo CALESTIAL_PATH; ?>js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page-->
    <!-- End plugin js for this page-->
    <!-- inject:js -->
    <script src="<?php echo CALESTIAL_PATH; ?>js/off-canvas.js"></script>
    <script src="<?php echo CALESTIAL_PATH; ?>js/hoverable-collapse.js"></script>
    <script src="<?php echo CALESTIAL_PATH; ?>js/template.js"></script>
    <script src="<?php echo CALESTIAL_PATH; ?>js/settings.js"></script>

    <!-- endinject -->

    <!-- End plugin js for this page -->
    <!-- Custom js for this page-->
    <script src="<?php echo CALESTIAL_PATH; ?>js/dashboard.js"></script>
    <!-- End custom js for this page-->
</body>

</html>