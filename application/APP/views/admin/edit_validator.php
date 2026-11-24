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

                <?php 
                     $id_puskesmas = $date_edit[0]->id_puskesmas;
                     $ket = $date_edit[0]->ket;
                     $jabatan = $date_edit[0]->jabatan;

                ?>

                    <div class="row  mt-3">
                        <div class="col-xl-6 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Edit Validator</h4>

                                    <form class="forms-sample" method="post" action="<?php echo base_url(); ?>admin/validator/edit_process/<?php echo $date_edit[0]->id_validator;?>">
                                        <div class="form-group">
                                            <label for="exampleInputUsername1">NIP</label>
                                            <input type="text" class="form-control col-md-4" name="nip" id="exampleInputUsername1" value="<?php echo $date_edit[0]->nip;?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputUsername1">NRK</label>
                                            <input type="text" class="form-control col-md-2" name="nrk" id="exampleInputUsername1" value="<?php echo $date_edit[0]->nrk;?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputUsername1">Nama</label>
                                            <input type="text" class="form-control" name="nama" id="exampleInputUsername1"  value="<?php echo $date_edit[0]->nama;?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Puskesmas</label>
                                            <select name="id_puskesmas" class="form-control ">

                                                <?php
                                                for ($c = 0; $c < count($mst_puskesmas); $c++) {
                                                    $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                                                    $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                                                    echo ' <option value="' . $idpuskes . '" ' . $selectd1 . '>' . $mst_puskesmas[$c]->nama . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
<!-- 
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Jabatan</label>
                                            <select name="jabatan" class="form-control">
                                                <option value="kapuskel">KAPUSKES Kelurahan</option>
                                                <option value="kasatpel_ukp">KASATPEL UKP</option>
                                                <option value="kasatpel_ukm">KASATPEL UKM</option>
                                                <option value="ktu">KTU</option>
                                            </select>
                                        </div> -->


                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Keterangan</label>
                                            <input type="text" name="keterangan" class="form-control" value="<?php echo $ket;?>">
                                        </div>


                                        <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                        <button class="btn btn-light">Cancel</button>
                                    </form>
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