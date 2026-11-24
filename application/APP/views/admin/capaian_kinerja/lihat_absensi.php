<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">

    <style>
      #loading_update{
        border: 1px solid #EEE;
        padding:10px;
        margin: 10px 0;
        border-radius: 20px;
        display: none;
      }
    </style>
</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php $this->load->view('admin/layout/top-navbar'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php $this->load->view('admin/layout/navbar'); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row  mt-3">

                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div>
                                        <h4 class="card-title mb-3">Absensi Pegawai</h4>

                                      
                                        <?php
                                        $nip          = $this->uri->segment(5);
                                        $id_pegawai   = $this->uri->segment(4);
                                        $usergroup = $this->session->userdata('usergroup');
                                        $tahun     = $this->session->userdata('periode_tahun');
                                        $bulan     = $this->session->userdata('periode_bulan');

                                        #print_array($this->session->userdata);
                                        $day = date('d');
                                        $month = $bulan;
                                        $year = $tahun;

                                        $bulanNow = date('m');
                                        $now = date('Y-m-d');


                                        $tgl_dari = $year . '-' . $month . '-01';


                                        if ($month < $bulanNow) {
                                            $day = date('t', strtotime($tgl_dari));
                                            // $tgl_sampai = $year.'-'.$month.'-'.$day;
                                        }

                                    
                                       
                                        $pin = substr($nip, -4);

                                        $detailPegawaiAbsen = $this->Absensi_model->detailPegawaiAbsen($pin);


                                        $id_pegawai_absen = $detailPegawaiAbsen[0]->id_pegawai;
                                        $shift            = $detailPegawaiAbsen[0]->shift;



                                        $data['id_pegawai_absen'] = $id_pegawai_absen;
                                        $data['pin'] = $pin;
                                        $data['detailPegawai'] = $detail_pegawai;

                                       
                                        if ($shift == 0) {
                                            $this->load->view('absensi/absensi_reguler', $data);
                                        } else {
                                            $this->load->view('absensi/absensi_shift', $data);
                                        }

                                        ?>



                                    </div>

                                    <hr>




                                </div>

                            </div>

                        </div>

                    </div>
                </div>

                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
            </div>
        </div>
        <?php $this->load->view('admin/layout/footer_js'); ?>
</body>

<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>

</html>
