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
                                        <div class="col-12">


                                            <?php
                                            $id_puskesmas_selected = $this->session->userdata('id_puskesmas_selected');
                                            $id_validator = $this->session->userdata('id_user');
                                            $usergroup = $this->session->userdata('usergroup');
                                            $tahun     = $this->session->userdata('periode_tahun');
                                            $bulan     = $this->session->userdata('periode_bulan');

                                            $periode   = $tahun . '-' . $bulan;

                                            $periode = date('Y-m', strtotime($periode));

                                            $day = date('d');
                                            $month = $bulan;
                                            $year = $tahun;

                                            $bulanNow = date('m');
                                            $now = date('Y-m-d');


                                            $tgl_dari = $year . '-' . $month . '-01';

                                            if ($usergroup == 4) {
                                                $id_validator_session = $id_validator;
                                            }


                                            if ($month < $bulanNow) {
                                                $day = date('t', strtotime($tgl_dari));
                                                // $tgl_sampai = $year.'-'.$month.'-'.$day;
                                            }



                                            $tgl_sampai = $year . '-' . $month . '-' . $day;
                                            $arrayBulan = array_bulan();
                                            $msg_update = $this->session->flashdata('success');


                                            if ($msg_update <> '') {
                                                echo '
                                                <div class="alert alert-success">
                                                   <strong>Berhasil!!! </strong> ' . $msg_update . '
                                                </div>';
                                            }
                                            ?>




                                            <form method="post" class="form-inline" name="search" action="<?php echo EKIN; ?>admin/absensi/filter_data">


                                                <div class="form-group mb-2">
                                                    <label for="staticEmail2" class="sr-only">Bulan</label>
                                                    <select name="periode_bulan" class="form-control" style="width:180px;">
                                                        <?php
                                                        for ($b = 0; $b < 13; $b++) {
                                                            if ($bulan == $b) {
                                                                $slc = 'selected="selected"';
                                                            } else {
                                                                $slc = '';
                                                            }
                                                            echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group mx-sm-3 mb-2">
                                                    <label for="inputPassword2" class="sr-only">Tahun</label>

                                                    <select name="periode_tahun" class="form-control" style="width:120px;">
                                                        <?php
                                                        for ($c = 2019; $c < 2025; $c++) {
                                                            if ($tahun == $c) {
                                                                $sl = 'selected="selected"';
                                                            } else {
                                                                $sl = '';
                                                            }
                                                            echo ' <option value="' . $c . '" ' . $sl . '>' . $c . '</option>';
                                                        }
                                                        ?>
                                                    </select>

                                                </div>

                                                <div class="form-group mx-sm-3 mb-2">
                                                    <label for="inputPassword2" class="sr-only">Puskesmas</label>

                                                    <select name="id_puskesmas_selected" class="form-control" style="width:300px;">
                                                        <option value="0">Semua</option>
                                                        <?php
                                                        for ($i = 0; $i < count($puskesmas); $i++) {

                                                            $id_puskesmas = $puskesmas[$i]->id_puskesmas;
                                                            $nama_puskesmas = $puskesmas[$i]->nama;
                                                            if ($id_puskesmas == $id_puskesmas_selected) {
                                                                $sl_val = 'selected="selected"';
                                                            } else {
                                                                $sl_val = '';
                                                            }
                                                            echo ' <option value="' . $id_puskesmas . '" ' . $sl_val . '>' . $nama_puskesmas . '</option>';
                                                        }
                                                        ?>
                                                    </select>

                                                </div>
                                                <button type="submit" class="btn  btn-primary btn-sm mb-2">Submit</button>






                                            </form>



                                            <br>

                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>NAMA</th>
                                                        <th>TELAT</th>
                                                        <th>P. AWAL</th>
                                                        <th>IZIN</th>
                                                        <th>SAKIT</th>
                                                        <th>CUTI</th>
                                                        <th>ISOMAN</th>
                                                        <th>KET</th>

                                                    </tr>
                                                </thead>
                                                <tbody class="list">

                                                    <?php


                                                    for ($a = 0; $a < count($list_pegawai); $a++) {
                                                        $nama_pegawai = $list_pegawai[$a]->nama_pegawai;
                                                        $id_pegawai   = $list_pegawai[$a]->id_pegawai;

                                                        $nip  = $list_pegawai[$a]->nip;
                                                        $pin  =   substr($nip, 19, 4);

                                                        $dataRekap = $this->Absensi_model->getDataRekap($id_pegawai, $periode);

                                                        if (!empty($dataRekap)) {
                                                            $telat = $dataRekap[0]->telat;
                                                            $pulang_awal = $dataRekap[0]->pulang_awal;
                                                            $cuti = $dataRekap[0]->cuti;
                                                            $izin = $dataRekap[0]->izin;
                                                            $sakit = $dataRekap[0]->sakit;
                                                            $alpha = $dataRekap[0]->alpha;
                                                            $status_absen = $dataRekap[0]->status;
                                                            //  $jml_hari_kerja = $dataRekap[0]->jml_hari_kerja;
                                                            $isoman = $dataRekap[0]->isoman;
                                                            $date_update = $dataRekap[0]->date_update;
                                                            // $checked_absen = $dataRekap[0]->checked_absen;
                                                            // $cek_upload = $dataRekap[0]->cek_upload;


                                                            if ($status_absen == 1) {
                                                                $cekAbsen = '<span class="badge badge-success">Sudah ok</span>';
                                                            } else {
                                                                $cekAbsen = '<span class=" text-warning">Belum sesuai</span>';
                                                            }
                                                        } else {
                                                            $telat = '-';
                                                            $pulang_awal = '-';
                                                            $cuti = '-';
                                                            $izin = '-';
                                                            $sakit = '-';
                                                            $alpha = '-';
                                                            $isoman = '-';
                                                            $date_update = '-';
                                                            $status_absen = '-';
                                                            $cek_upload = 0;
                                                            $btn_upload = '';
                                                            $cekAbsen = '<span class=" text-danger">Belum direkap</span>';
                                                        }




                                                        echo '   <tr>

                                                    <td style="text-align:center">' . ($a + 1) . '</td>

                                                            <td style="text-align:left">
                                                        
                                                                <a href="' . ADMIN_EKIN . 'absensi/lihat_absensi/'.$pin.'/' . $id_pegawai . '" class="text-info"> ' . $nama_pegawai . ' </a> </td>
                                                                <td align="center">' . $telat . '</td>
                                                                <td align="center">' . $pulang_awal . '</td>
                                                                <td align="center">' . $izin . '</td>
                                                                <td align="center">' . $sakit . '</td>
                                                                <td align="center">' . $cuti . '</td>
                                                                <td align="center">' . $isoman . '</td>
                                                            
                                                                <td>
                                                                <span class="badge badge-light-success">Sudah sesuai</span>
                                                                </td>
                                                            
                                                        </tr>';
                                                    }
                                                    ?>

                                                </tbody>
                                            </table>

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
    <?php $this->load->view('admin/layout/footer_js'); ?>
</body>

</html>