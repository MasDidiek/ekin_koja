<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>

    <style>
        .loading {
            width: 300px;
            background-color: #FFF;
            float: right;
            text-align: center;
            display: none;
        }

        .bg-weekend {
            background-color: #f9f5f5;
        }
    </style>


</head>

<body class="">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <!-- [ navigation menu ] start -->
    <?php $this->load->view('admin/layout/menu-list'); ?>
    <!-- [ navigation menu ] end -->
    <!-- [ Header ] start -->
    <?php $this->load->view('admin/layout/main'); ?>
    <!-- [ Header ] end -->



    <!-- [ Main Content ] start -->
    <div class="pcoded-main-container">
        <div class="pcoded-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Dashboard Analytics</h5>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="#!">Dashboard Analytics</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <!-- [ Main Content ] start -->
            <div class="row">


                <!-- Latest Customers start -->
                <div class="col-lg-8 col-md-12">
                    <div class="card table-card review-card">
                        <div class="card-header borderless ">
                            <h4><?php echo $detail_pegawai[0]->nama_pegawai; ?></h4>
                            <hr>
                            <div class="card-header-right">
                                <div class="btn-group card-option">
                                    <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="feather icon-more-horizontal"></i>
                                    </button>
                                    <ul class="list-unstyled card-option dropdown-menu dropdown-menu-right">
                                        <li class="dropdown-item full-card"><a href="#!"><span><i class="feather icon-maximize"></i> maximize</span><span style="display:none"><i class="feather icon-minimize"></i> Restore</span></a></li>
                                        <li class="dropdown-item minimize-card"><a href="#!"><span><i class="feather icon-minus"></i> collapse</span><span style="display:none"><i class="feather icon-plus"></i> expand</span></a></li>
                                        <li class="dropdown-item reload-card"><a href="#!"><i class="feather icon-refresh-cw"></i> reload</a></li>
                                        <li class="dropdown-item close-card"><a href="#!"><i class="feather icon-trash"></i> remove</a></li>
                                    </ul>
                                </div>
                            </div>


                            <a href="<?php echo base_url(); ?>absensi/lihat_absensi/<?php echo $pin . '/' . $id_pegawai; ?>" class="btn  btn-sm btn-light">
                                <i class="fa fa-reply"></i> Kembali</a>

                            <form method="post" name="update_shift" action="<?php echo base_url(); ?>absensi/update_shift" id="update_shift">
                                <button class="btn btn-primary simpan-shift m-2 float-right" type="submit">
                                    <span class="spinner-border spinner-border-sm" role="status" style="display: none;"></span>
                                    <span class="load-text" style="display: none;">Loading...</span>
                                    <span class="btn-text">Simpan</span>
                                </button>


                                <div class="table table-absensi">

                                    <br>



                                    <table class="table table-sm table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th width="50">Tanggal</th>
                                                <th width="100">Hari</th>
                                                <th width="100">Shift</th>
                                                <th width="100">Absen Masuk</th>
                                                <th width="100">Absen Pulang</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>

                                        <tbody>





                                        </tbody>

                                    </table>


                                    <p>&nbsp;</p>
                                </div>


                            </form>

                        </div>

                    </div>

                </div>




                <!-- Latest Customers end -->
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>


    <div id="exampleModalLive" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">


        </div>
    </div>
    </div>


    <!-- Warning Section Ends -->

    <!-- Required Js -->
    <script src="<?php echo base_url(); ?>assets/js/vendor-all.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/plugins/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/pcoded.js"></script>


    <script>
        $(".simpan-shift").click(function() {
            $(".spinner-border").show();
        });
    </script>

</body>

</html>