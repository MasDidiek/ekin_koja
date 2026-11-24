<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>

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
                                        <h4 class="card-title mb-3">Absensi Pegawai</h4>
                                    </div>
                                    <div class="row">

                                        <?php
                                        $id_validator_session = $this->session->userdata('id_validator_session');
                                        $id_validator = $this->session->userdata('id_user');
                                        $usergroup = $this->session->userdata('usergroup');
                                        $tahun     = $this->session->userdata('periode_tahun');
                                        $bulan     = $this->session->userdata('periode_bulan');
                                        $periode = $tahun . '-' . $bulan;
                                        $periode = date('Y-m', strtotime($periode));



                                        ?>


                                        <div class="table table-absensi">

                                            <form method="post" name="update" action="<?php echo base_url(); ?>admin/data_pegawai/update_all">
                                                <button type="submit" class="btn  btn-primary float-right my-2">Update All</button>


                                                <table class="table table-bordered table-sm text-center" id="dataTable">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>TMT</th>
                                                            <th>NIK</th>
                                                            <th>Nama</th>
                                                            <th>Puskesmas</th>
                                                            <th>Gaji Pokok</th>
                                                            <th>Pengali</th>
                                                            <th> PPh21</th>
                                                            <th>BPJS </th>
                                                            <th>BPJS TK</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody class="list">
                                                        <?php

                                                        //print_array($data_pegawai);
                                                        for ($i = 0; $i < count($data_pegawai); $i++) {
                                                            # code...
                                                            $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                                                            $nama         = $data_pegawai[$i]->nama;
                                                            $nip       = $data_pegawai[$i]->nip;
                                                            $jabatan     = $data_pegawai[$i]->jabatan;
                                                            $puskesmas     = $data_pegawai[$i]->puskesmas;
                                                            $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;
                                                            $id_validator   = $data_pegawai[$i]->id_validator;
                                                            $img_pegawai  = $data_pegawai[$i]->photo;
                                                            $status_kerja     = $data_pegawai[$i]->status_kerja;
                                                            $validator = $this->Ekin_model->getNameValidator($id_validator);
                                                            $shift         = $data_pegawai[$i]->shift;
                                                            $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                                            $pengali   = $data_pegawai[$i]->pengali;
                                                            $pph21   = $data_pegawai[$i]->pph21;

                                                            $bpjs   = $data_pegawai[$i]->bpjs;
                                                            $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;



                                                            $tkd_pokok = $gaji_pokok * $pengali;


                                                            echo '
                                                            <tr>
                                                                <td style="text-align:center">' . ($i + 1) . '</td>
                                                                <td>' . format_semi($tgl_masuk) . '</td>
                                                                <td> ' . $nip . '</td>
                                                            
                                                                <td style="text-align:left">
                                                                <a href="' . base_url() . 'pegawai/profile_pegawai/' . $id_pegawai . '/' . url_title($nama) . '" target="_blank" class="text-info"> 
                                                                ' . $nama . '
                                                                </a>
                                                                

                                                                <input type="hidden" name="id_pegawai[]" value="' . $id_pegawai . '">
                                                                </td>
                                                                <td>' . $puskesmas . '</td>
                                                                <td><input type="text" name="gp[]" value="' . rupiah($gaji_pokok) . '"></td>
                                                                <td><input type="text" name="pengali[]" value="' . $pengali . '" style="width:100px"></td>
                                                         
                                                                <td><input type="text" name="pph21[]"' . rupiah($pph21) . '"></td>
                                                                <td>' . rupiah($bpjs) . '</td>
                                                                <td>' . rupiah($bpjs_tk) . '</td>
                                                             
                                                                </td>
                                                                        
                                                            </tr>

                                                            ';
                                                        }
                                                        ?>

                                                    </tbody>
                                                </table>
                                            </form>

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

</html>