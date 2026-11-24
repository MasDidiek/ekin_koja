<!doctype html>
<html class="no-js" lang="">

<head>
    <!--<![endif]-->
    <?php $this->load->view('master2/meta'); ?>
    <style>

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
                                <h1> Raw Absensi</h1>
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

                $list_bulan = array_bulan();
                $bulan = $this->session->userdata('periode_bulan');
                $tahun = $this->session->userdata('periode_tahun');

                $prd     = $tahun . '-' . $bulan;
                $periode = date('Y-m', strtotime($prd));


                $pin = $this->uri->segment(3);
                $nama = $this->uri->segment(4);
                $nama_pegawai = str_replace("-", " ", $nama);


                ?>

                <div class="card">

                    <div class="card-body">

                        <h3><?php echo  $nama_pegawai; ?></h3><br>


                        <div class="card">
                            <?php

                            $today = date('Y-m-d');


                            for ($b = 1; $b < 31; $b++) {
                                $tgl = $periode . '-' . $b;
                                $date = format_db($tgl);


                                $data = $this->Absensi_model->getRawAbensi($pin, $date);


                                echo '
                                <form method="post" action="' . base_url() . 'absensi/delete_select_absen/' . $pin . '/' . $nama . '">
                                
                                <div class="col-md-3 border mt-2"> 
                                    <h3><div style="background:#EEE">' . format_slash($date) . '
                                    <button type="submit" class="btn btn-danger float-right">Delete Selected</button></div> 
                                    </h3><br>

                            
                                        <table class="table">';
                                for ($d = 0; $d < count($data); $d++) {
                                    $id = $data[$d]->id;
                                    $tanggal = $data[$d]->tanggal;
                                    $status = $data[$d]->status;

                                    if ($status == 0) {
                                        $flag = '<span class="badge badge-success">MSK</span>';
                                        $status_baru = 1;
                                    } else {
                                        $flag = '<span class="badge badge-warning">PLG</span>';
                                        $status_baru = 0;
                                    }


                                    echo '<tr>
                                                    <td>' . $tanggal . ' </td>
                                                    <td>' . $flag . ' </td>
                                                    <td><a href="' . base_url() . 'absensi/ubah_status_absen/' . $pin . '/' . $id . '/' . $status_baru . '/' . $nama . '" class="badge badge-info">Ubah</a> 
                                                    <a href="' . base_url() . 'absensi/hapus_absen/' . $pin . '/' . $id . '/' . $nama . '" class="badge badge-danger">Hapus</a> </td>
                                                    <td>
                                                        <input type="checkbox" name="id_absen[]" value="' . $id . '">
                                                    </td>

                                                </tr>';
                                }
                                echo
                                ' 
                               
                                </table>
                                </div>
                                </form>';
                            }

                            ?>
                        </div>




                    </div>

                </div>

                <div class="row">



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





</body>

</html>