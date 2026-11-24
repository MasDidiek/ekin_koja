<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>
</head>

<body class=" layout-fluid">
    <div class="page">


        <div class="page-wrapper">
            <div class="container-xl">

                <!-- Page title -->
                <div class="page-header d-print-none">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <!-- Page pre-title -->
                            <div class="page-pretitle">
                                Overview
                            </div>

                        </div>
                        <!-- Page title actions -->

                    </div>
                </div>
            </div>
            <?php
            $status_kerja      = $this->session->userdata('status_pegawai'); //aktif, non aktif, cuti melahirkan
            $jns_pegawai       = $this->session->userdata('jns_pegawai');  //pns, non pns
            ?>


            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Update Data Pajak</h3>
                                </div>


                                <div id="capaian" style="padding: 20px;">



                                    <table class="table">

                                        <form method="POST" action="<?php echo base_url(); ?>pegawai/process_update_pajak">
                                            <?php

                                            for ($i = 0; $i < 271; $i++) {
                                                $id_pegawai = $data_pegawai[$i]->id_pegawai;
                                                $nama = $data_pegawai[$i]->nama;
                                                $pph21 = $data_pegawai[$i]->pph21;

                                                echo  '<tr>
                                                    <td>' . ($i + 1) . ' <input type="text" name="id_pegawai[]" value="' . $id_pegawai . '"> </td>
                                                    <td>' . $nama . '</td>
                                                    <td>  <input type="text" name="pph21[]" value="' . $pph21 . '"></td>
                                                    </tr>';
                                            }

                                            ?>
                                    </table>




                                    <button type="submit" class="btn btn-info">Update</button>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <?php $this->load->view('master/footer'); ?>
    </div>
    </div>

    <!-- Libs JS -->
    <script src="<?php echo base_url(); ?>assets/tabler/dist/libs/list.js/dist/list.min.js" defer></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH; ?>js/tabler.min.js" defer></script>
    <script src="<?php echo DIST_PATH; ?>js/demo.min.js" defer></script>




</body>

</html>