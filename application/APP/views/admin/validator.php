<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
    <style>
        .btn-table {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px
        }

        .badge {
            background: #EEE;
            padding: 5px 8px;
        }

        .badge-light-success {
            background-color: #cbfdd9;
            color: #399b43;
        }

        .badge-light-warning {
            background-color: #faf2e5;
            color: #9e6031;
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
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Data Validator</h4>

                                    </div>
                                    <hr />
                                    <div class="row">


                                        <div class="table table-absensi">

                                            <?php
                                            $msg_info = $this->session->flashdata('msg');


                                            if ($msg_info <> '') {
                                                echo '<div class="alert alert-success">' . $msg_info . '</div>';
                                            }



                                            ?>



                                            <a href="<?php echo base_url(); ?>admin/validator/add_validator" class="btn btn-primary float-right my-2">
                                                <i class="fa fa-plus"></i> Add New Validator</a>
                                            <div class="clearfix"></div>


                                            <table class="table table-bordered table-sm text-center" id="dataTable">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>NRK</th>
                                                        <th>NIP</th>
                                                        <th>Nama</th>
                                                        <th>Puskesmas</th>
                                                        <th>Jabatan</th>
                                                        <th>Keterangan</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <?php

                                                    //print_array($data_pegawai);
                                                    for ($i = 0; $i < count($validator); $i++) {

                                                        $id_validator   = $validator[$i]->id_validator;
                                                        $nama           = $validator[$i]->nama;
                                                        $nip            = $validator[$i]->nip;
                                                        $nrk            = $validator[$i]->nrk;
                                                        $id_puskesmas   = $validator[$i]->id_puskesmas;
                                                        $jabatan        = $validator[$i]->jabatan;
                                                        $keterangan     = $validator[$i]->ket;




                                                        echo '
                                                                                    <tr>
                                                                                        <td style="text-align:center">' . ($i + 1) . '</td>
                                                                                        <td>' . $nrk . '</td>
                                                                                        <td> ' . $nip . '</td>

                                                                                        <td style="text-align:left">
                                                                                        <a href="' . ADMIN_EKIN . 'validator/list_pegawai/' . $id_validator . '/' . url_title($nama) . '"  class="text-info">
                                                                                        ' . $nama . '
                                                                                        </a>
                                                                                        <td> </td>
                                                                                        <td> ' . $jabatan . '</td>
                                                                                        <td> ' . $keterangan . '</td>
                                                                                      
                                                                                        <td align="center">

                                                                                                <a href="' . ADMIN_EKIN . 'validator/edit_validator/' . $id_validator . '/' . url_title($nama) . '"  class="btn-table btn-info">
                                                                                                <i class="fa fa-pencil"></i>  Edit
                                                                                                </a>
                                                                                        </td>

                                                                                    </tr>

                                                                                    ';
                                                    }
                                                    ?>

                                                </tbody>
                                            </table>


                                            <p>&nbsp;</p>
                                        </div>




                                        <!-- Latest Customers end -->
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
    <?php $this->load->view('admin/layout/footer_js'); ?>
</body>

<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>

<script>
    $('#dataTable').dataTable();
</script>

</html>