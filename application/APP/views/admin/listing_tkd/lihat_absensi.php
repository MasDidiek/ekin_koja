
<!DOCTYPE html>

<html class="light-style layout-menu-fixed" data-theme="theme-default" data-assets-path="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/" data-base-url="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo" data-framework="laravel" data-template="vertical-menu-laravel-template-free">

<head>
    <?php $this->load->view('admin/layout/new_header');?>
    <style>
        .data-absensi{
            width:100%;
            background: #FFF;
            padding:20px;
        }

        .data-absensi table{
             width:100%;
        }
        .data-absensi th{
            padding:5px;
            font-size:12px;
            border:1px solid #FFF;
            color:#333;
            text-align:center;
            background:#7ed2b2;
        }
        .data-absensi td{
            padding:5px;
            font-size:13px;
            border:1px solid #EEE;
            color:#000;
            text-align:center;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>

<body>
            <!-- Layout Content -->
            <div class="layout-wrapper layout-content-navbar ">
                <div class="layout-container">
                    <?php $this->load->view('admin/layout/new_sidebar');?>
                        <!-- Layout page -->
                        <div class="layout-page">
                            <!-- BEGIN: Navbar-->
                                <!-- Navbar -->
                                <?php $this->load->view('admin/layout/top_profile');?>


                                <!-- Content wrapper -->
                                <div class="content-wrapper">

                                        <div class="container-xxl flex-grow-1 container-p-y">
                    
                                            <h4 class="fw-bold py-3 mb-4">
                                                    <span class="text-muted fw-light">Listing TKD /</span>  <span class="text-muted fw-light">Capaian Kinerja/</span> Lihat Absensi
                                            </h4>

                                            <div class="row">
                                                <?php 

                                                   # print_array($detail_tkd);
                                                    $id_listing = $this->uri->segment(5);
                                                    $nip = $this->uri->segment(4);
                                                    $pin       = substr($nip, -4);
                                                    


                                                    $tahun          = $this->session->userdata('periode_tahun');
                                                    $bulan          = $this->session->userdata('periode_bulan');

                                                    $detail_pegawai = $this->Pegawai_model->getDataPenggajianPegawai($nip, $tahun);

                                                    #print_array($detail_pegawai);
                                                  
                                                    $nama = $detail_pegawai[0]->nama;
                                                    $nip = $detail_pegawai[0]->NIP;
                                                    $id_pegawai = $detail_pegawai[0]->id_pegawai;


                                                    $detailPegawaiAbsen = $this->Absensi_model->detailPegawaiAbsen($pin);


                                                    $id_pegawai_absen = $detailPegawaiAbsen[0]->id_pegawai;
                                                    $shift            = $detailPegawaiAbsen[0]->shift;

                                                    $getRakapTKD = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);
                                                    #print_array($getRakapTKD);
                                                    if (!empty($getRakapTKD)) {
                                                        $nilaiAktifitas  = $getRakapTKD[0]->nilai_aktifitas;
                                                        $bobot_aktifitas = $getRakapTKD[0]->bobot_aktifitas;
                                                        $perilaku 		 = $getRakapTKD[0]->perilaku;
                                                        $serapan 		 = $getRakapTKD[0]->serapan;
                                                        $cuti		     = $getRakapTKD[0]->cuti;
                                                        $izin 			 = $getRakapTKD[0]->izin;
                                                        $sakit 		 	 = $getRakapTKD[0]->sakit;
                                                        $rekap_telat 		 	 = $getRakapTKD[0]->telat;
                                                        $total_menit 	 = $getRakapTKD[0]->total_menit;
                                                        $p_awal		     = $getRakapTKD[0]->p_awal;
                                                    } else {
                                                        $nilaiAktifitas  = 0;
                                                        $bobot_aktifitas = 0;
                                                        $perilaku 		 = 0;
                                                        $serapan 		 = 0;
                                                        $cuti		     = 0;
                                                        $izin 			 = 0;
                                                        $sakit 		 	 = 0;
                                                        $rekap_telat 		 	 = 0;
                                                        $total_menit 	 = 0;
                                                        $p_awal		     = 0;
                                                    }

                                                 
                                                    $periode        = $tahun . '-' . $bulan;
                                                    $periode        = date('Y-m', strtotime($periode));
                                                    $lastDate       = date('t', strtotime($periode));

                                                    $firstDate      = $periode . '-01';

                                                    $dataCuti = $this->Absensi_model->getDataCutiPegawai($id_pegawai_absen, $periode);
                                                    $cekCuti = array();
                                                    for ($d = 0; $d < count($dataCuti); $d++) {
                                                        $tanggal_cuti   = $dataCuti[$d]->tanggal;
                                                        array_push($cekCuti, $tanggal_cuti);
                                                    }


                                                   # print_array($detail_pegawai);
                                                  
                                                ?>
                                                <div class="col-lg-8 mb-4 order-0">
                                                    <div class="card">
                                                    <div class="d-flex align-items-end row">
                                                        <div class="col-sm-7">
                                                        <div class="card-body">
                                                            <h5 class="card-title"><?php echo $nama ;?> 
                                                            <p class="mb-4"><?php echo $nip;?>  </p>

                                                            <a href="<?php echo base_url();?>admin/listing_tkd/detail_capaian/<?php echo $id_listing;?>" class="btn btn-sm btn-outline-danger">Back</a>
                                                        </div>
                                                        </div>
                                                        <div class="col-sm-5 text-center text-sm-left">
                                                        <div class="card-body pb-0 px-0 px-md-4">
                                                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                                                        </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>


                                                
                                                <div class="col-lg-4 col-md-4 order-1">
                                                    <div class="row">
                                                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                        <div class="card">
                                                        <div class="card-body">
                                                            <div class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/icons/unicons/chart-success.png" alt="chart success" class="rounded">
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>

                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <span class="fw-semibold d-block mb-1">Izin</span>
                                                            <h3 class="card-title mb-2"><?php echo $izin;?></h3>
                                                            <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> hari</small>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                        <div class="card">
                                                        <div class="card-body">
                                                            <div class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded">
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <span>Sakit</span>
                                                            <h3 class="card-title text-nowrap mb-1"><?php echo $sakit;?></h3>
                                                            <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i>hari</small>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
  <!-- Total Revenue -->
                                                <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
                                                    <div class="card">
                                                    <div class="row row-bordered g-0">
                                                        <div class="col-md-12">
                                                        <h5 class="card-header m-0 me-2 pb-3">Absensi</h5>
                                                        
                                                    </div>
                                                           
                                                          
                                                    <div class="data-absensi">
                                                            <h5>Periode : &nbsp; <?php echo getBulan($bulan);?>  <?php echo $tahun;?></h5>

                                                           <table >
                                                                    <thead style="text-align: center">
                                                                        <tr>
                                                                            <th>Tanggal</th>
                                                                            <th>Hari</th>
                                                                            <th>Jam Kerja</th>
                                                                            <th>Masuk</th>
                                                                            <th>Keluar</th>
                                                                            <th>Terlambat</th>
                                                                            <th>P. Awal</th>
                                                                            <th>Keterangan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $totalTelat = 0;
                                                                        $totalPC = 0;


                                                                        $t_izin = 0;
                                                                        $t_sakit = 0;
                                                                        $t_cuti = 0;
                                                                        $t_dl_penuh = 0;
                                                                        $t_dl_awal = 0;
                                                                        $t_dl_akhir = 0;
                                                                        $t_alpha = 0;


                                                                        $keterangan = '';
                                                                        for ($i = 0; $i < $lastDate; $i++) {

                                                                            $tgl = $i + 1;
                                                                            $fullDate    = $periode . '-' . $tgl;
                                                                            $formatDate  = format_db($fullDate);
                                                                            $day = date('D', strtotime($formatDate));
                                                                            $hari = format_hari($day);
                                                                            $jam_masuk   = $this->Absensi_model->getJamAbsenMasuk($pin, $formatDate);


                                                                            $jam_pulang  = $this->Absensi_model->getJamAbsenPulang($pin, $formatDate);

                                                                        #echo $formatDate.'- '. $jam_pulang;

                                                                            $cekAbsenKeluar      = false;
                                                                            $telat =  0;
                                                                            $pc =  0;


                                                                            if ($hari == 'Minggu' || $hari == 'Sabtu') {
                                                                                $bg = '#fef5f5; color:#b33030';
                                                                                $JamKerjaShift = $this->master_model->detailShiftByKode('OFF');
                                                                                $jam_kerja_pegawai = '-';
                                                                            } else {
                                                                                $bg = '#FFF';



                                                                                if ($hari == 'Jumat') {
                                                                                    $JamKerjaShift = $this->master_model->detailShiftByKode('REG-JUM');
                                                                                } else {
                                                                                    $JamKerjaShift = $this->master_model->detailShiftByKode('REG');
                                                                                }

                                                                                $keterangan = '';
                                                                                $getHariLibur = $this->Absensi_model->hariLibur($formatDate);
                                                                                if ($getHariLibur <> '') {
                                                                                    $jam_masuk = '<span class="text-danger fw-bold">Libur Nasional</span>';
                                                                                    $jam_pulang =  '<span class="text-danger fw-bold">Libur Nasional</span>';
                                                                                    $telat = 0;
                                                                                    $pc = 0;
                                                                                    $jam_kerja_pegawai = '-';
                                                                                } else {

                                                                                    if ($bulan == 4) {
                                                                                        $jamMasuk    =  '08:00:00';
                                                                                        $jamPulang   =  '15:00:00';
                                                                                    } else {
                                                                                        $jamMasuk    = $JamKerjaShift[0]->jam_masuk;
                                                                                        $jamPulang   = $JamKerjaShift[0]->jam_pulang;
                                                                                    }

                                                                                    $jam_kerja_pegawai  = $jamMasuk . '-' . $jamPulang;

                                                                                    if ($jam_masuk == '-') {
                                                                                        $telat = 300;

                                                                                        $cekAbsenDL = $this->Absensi_model->cekAbsenDL($id_pegawai_absen, $formatDate);
                                                                                        if (!empty($cekAbsenDL)) {
                                                                                            $jns_dl = $cekAbsenDL[0]->jns_dl;
                                                                                            $keterangan = $cekAbsenDL[0]->keterangan;
                                                                                            if ($jns_dl == 1) {
                                                                                                $jam_masuk = '<span class="text-success"><strong>DL-AWAL</strong></span>';

                                                                                                $telat = 0;
                                                                                            } else if ($jns_dl == 3) {
                                                                                                $jam_masuk = '<span class="text-success"><strong>DL-PENUH</strong></span>';
                                                                                                $jam_pulang = '<span class="text-success"><strong>DL-PENUH</strong></span>';
                                                                                                $telat = 0;
                                                                                                $cekAbsenKeluar = true; //klo true berarti pc = 0 
                                                                                            } else {
                                                                                                $telat = 300;
                                                                                            }
                                                                                        } else {


                                                                                            // echo $id_pegawai;
                                                                                            $cekAbsenIzinSakit = $this->Absensi_model->cekAbsenIzin($id_pegawai_absen, $formatDate);

                                                                                            // print_array($cekAbsenIzinSakit);
                                                                                            $jam_masuk = $cekAbsenIzinSakit[0];
                                                                                    
                                                                                            $telat     = $cekAbsenIzinSakit[1];
                                                                                            $cekAbsenKeluar = $cekAbsenIzinSakit[2];  // true /  false. klo true berarti pc = 0 

                                                                                            // Test if string contains the word 
                                                                                            if (strpos($jam_masuk, 'IZIN') !== false) {
                                                                                                $t_izin = $t_izin + 1;
                                                                                            }

                                                                                            if (strpos($jam_masuk, 'SAKIT') !== false) {
                                                                                                $t_sakit = $t_sakit + 1;
                                                                                            }  // true /  false. klo true berarti pc = 0 


                                                                                        }
                                                                                    } else {
                                                                                        $telat = hitungTelat($jamMasuk, $jam_masuk);
                                                                                    }



                                                                                    if ($jam_pulang == '-') {

                                                                                        $cekDlAkhir = $this->Absensi_model->cekAbsenDLAkhir($id_pegawai_absen, $formatDate);

                                                                                        if ($cekDlAkhir) {

                                                                                            $isDL = $cekDlAkhir[0];
                                                                                            $keterangan = $cekDlAkhir[1];
                                                                                            $idDL = $cekDlAkhir[2];

                                                                                            if ($isDL == true) {
                                                                                                $pc = 0;
                                                                                                $jam_pulang = '<span class="text-success"><strong>DL-AKHIR</strong></span>';
                                                                                            } else {
                                                                                                $pc = 150;
                                                                                            }
                                                                                        } else {
                                                                                            if ($cekAbsenKeluar) {
                                                                                                $jam_pulang = $jam_masuk;
                                                                                                $pc = 0;
                                                                                            } else {
                                                                                                $pc = 150;
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }




                                                                            $cekIsoman = $this->Absensi_model->cekAbsenIsoman($id_pegawai_absen, $formatDate);


                                                                            if ($cekIsoman == true) {
                                                                                $jam_masuk  = '<span class="text-success"><strong>ISOMAN</strong></span>';
                                                                                $jam_pulang = '<span class="text-success"><strong>ISOMAN</strong></span>';
                                                                                $telat = 0;
                                                                                $pc = 0;
                                                                            }


                                                                            if (in_array($formatDate, $cekCuti)) {
                                                                                $jam_masuk  = '<span class="text-success"><strong>CUTI</strong></span>';
                                                                                $jam_pulang = '<span class="text-success"><strong>CUTI</strong></span>';
                                                                                $telat = 0;
                                                                                $pc = 0;
                                                                            }



                                                                            $totalTelat = $totalTelat + $telat;
                                                                            $totalPC    = $totalPC + $pc;


                                                                            echo '
                                                                                    <tr style="background:' . $bg . '">
                                                                                            <td>' . $tgl . '</td>
                                                                                            <td>' . $hari . '</td>
                                                                                            <td>' . $jam_kerja_pegawai . '</td>
                                                                                            <td>' . $jam_masuk . '</td>
                                                                                            <td>' . $jam_pulang . '</td>
                                                                                            <td>' . $telat . '</td>
                                                                                            <td>' . $pc . '</td>
                                                                                            <td>' . $keterangan . '</td>
                                                                                    </tr>';
                                                                        }
                                                                        ?>

                                                                        <tr>
                                                                            <td colspan="5"></td>
                                                                            <td align="center"><strong><?php echo $totalTelat; ?></strong></td>
                                                                            <td align="center"><strong><?php echo $totalPC; ?></strong></td>
                                                                            <td></td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                    </div>
                                                    </div>
                                                </div>
  <!--/ Total Revenue -->
                                                <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
                                                    <div class="row">
                                                     <div class="col-6 mb-4">
                                                        <div class="card">
                                                        <div class="card-body">
                                                            <div class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/icons/unicons/paypal.png" alt="Credit Card" class="rounded">
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <span class="d-block mb-1">Cuti</span>
                                                            <h3 class="card-title text-nowrap mb-2"><?php echo $cuti;?></h3>
                                                            <small class="text-info fw-semibold"><i class="bx bx-down-arrow-alt"></i>hari</small>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 mb-4">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="card-title d-flex align-items-start justify-content-between">
                                                                <div class="avatar flex-shrink-0">
                                                                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/icons/unicons/chart-success.png" alt="chart success" class="rounded">
                                                                </div>
                                                                <div class="dropdown">
                                                                    <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                                    </button>
                                                                    <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                                                        <a class="dropdown-item" href="<?php echo base_url();?>admin/listing_tkd/lihat_absensi/<?php echo $nip ;?>">Lihat Absensi</a>
                                                                        <a class="dropdown-item" href="<?php echo base_url();?>admin/capaian_kinerja/updateSingleData/<?php echo $id_pegawai.'/'.$id_pegawai_absen.'/'.$nip.'/tkd' ;?>">Update Rekap</a>
                                                                    </div>
                                                                </div>
                                                                </div>
                                                                <span class="fw-semibold d-block mb-1">Total menit</span>
                                                                <h3 class="card-title mb-2"><?php echo $total_menit ;?></h3>
                                                                <small class="text-danger fw-semibold"><i class="bx bx-up-arrow-alt"></i> telat : <?php echo $rekap_telat;?></small> &nbsp; |  &nbsp;
                                                                <small class="text-warning fw-semibold"><i class="bx bx-up-arrow-alt"></i> P. Awal : <?php echo $p_awal;?></small>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                            </div>


                                           

                                        </div><!--container-xxl flex-grow-1 container-p-y-->
                                        
                                </div>
                
                        </div>
                    </div>

            <!--/ Transactions -->
            </div>

<!-- / Content -->


        <!--/ Footer-->
                            <!-- / Footer -->
                <div class="content-backdrop fade"></div>
                </div>
                <!--/ Content wrapper -->
            </div>
            <!-- / Layout page -->
            </div>

                <!-- Overlay -->
            <div class="layout-overlay layout-menu-toggle"></div>
                <!-- Drag Target Area To SlideIn Menu On Small Screens -->
            <div class="drag-target"></div>
        </div>
        <!-- / Layout wrapper -->
            <!--/ Layout Content -->


        <!-- Include Scripts -->

        <!-- Include Scripts -->
        <!-- BEGIN: Vendor JS-->
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/vendor/libs/jquery/jquery.js?id=c9eab148c98f81221c99ba6da84fdbe2"></script>
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/vendor/libs/popper/popper.js?id=3b2f93fa0eb2f0ed310a789319de72fc"></script>
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/vendor/js/bootstrap.js?id=f4406bcd0acdeffbdcca24c2e1033ae6"></script>
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js?id=2f948c841c6aca9e3a18f6ef2c65b140"></script>
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/vendor/js/menu.js?id=3421096250c82e0d3760f641a4d2dba0"></script>
        <!-- END: Page Vendor JS-->
        <!-- BEGIN: Theme JS-->
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/js/main.js?id=0c91cceb5195b308a36d5ac021b16464"></script>

        <!-- END: Theme JS-->
        <!-- Pricing Modal JS-->
        <!-- END: Pricing Modal JS-->
        <!-- BEGIN: Page JS-->
        <script src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/js/pages-account-settings-account.js"></script>
        <!-- END: Page JS-->

</body>

</html>
