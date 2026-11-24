<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
     <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
     <style>
      .btn-table{
        padding: 5px 10px;
        border-radius: 3px;
        font-size: 12px
      }

      .badge{
        background: #EEE;
        padding: 5px 8px;
      }

      .badge-light-success{
        background-color: #cbfdd9;
        color: #399b43;
      }

      .badge-light-warning{
        background-color:   #faf2e5;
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
                                        <h4 class="card-title mb-3">Data Pegawai</h4>

                                    </div>
                                      <hr />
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

                                            <a href="<?php echo DATA_PEGAWAI;?>add_new_pegawai"class="btn btn-primary float-right my-2">
                                              <i class="fa fa-plus"></i>  Add New Pegawai</a>
                                            <div class="clearfix"></div>


                                            <table class="table table-bordered table-sm text-center" id="dataTable">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>TMT</th>
                                                        <th>NIK</th>
                                                        <th>Nama</th>

                                                        <th>Gaji Pokok</th>
                                                        <th>Pengali</th>
                                                        <th> TKD</th>
                                                        <th> PPh21</th>
                                                        <th>BPJS </th>
                                                        <th>BPJS TK</th>
                                                        <th>Status</th>
                                                        <th>Shift</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <?php

                                                    #print_array($data_pegawai);
                                                    for ($i = 0; $i < count($data_pegawai); $i++) {
                                                        # code...
                                                        $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                                                        $nama         = $data_pegawai[$i]->nama;
                                                        $nip       = $data_pegawai[$i]->NIP;
                                                        $jabatan     = $data_pegawai[$i]->jabatan;
                                                        $puskesmas     = '';
                                                        $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;


                                                        $status_kerja     = $data_pegawai[$i]->status_kerja;
                                                        $validator = $this->Ekin_model->getNameValidator($id_validator);
                                                        $shift         = '';
                                                        $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                                        $pengali   = $data_pegawai[$i]->pengkalian;
                                                        $pph21   = $data_pegawai[$i]->pph21;

                                                        $bpjs   = $data_pegawai[$i]->bpjs;
                                                        $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;



                                                        $tkd_pokok = $gaji_pokok * $pengali;
                                                        // if ($img_pegawai <> '') {
                                                        //     $photo_profile = '<img src="' . base_url() . 'uploads/photo/' . $img_pegawai . '" width="50">';
                                                        // } else {
                                                        //     $photo_profile = '<img src="' . base_url() . 'uploads/photo/dummy.jpg" width="50">';
                                                        // }


                                                        if ($status_kerja == 1) {
                                                            $status   = '<span class="badge badge-light-success">aktif</span>'; //total capaian
                                                            $btnChange = '<a href="' . base_url() . 'pegawai/change_status/3/' . $id_pegawai . '">Change Status</a>';
                                                        } else if ($status_kerja == 2) {
                                                            $status   = '<span class="badge badge-light-danger">non aktif</span>'; //pegawai yang tidak aktif/keluar
                                                            $btnChange = '';
                                                        } else {
                                                            $status   = '<span class="badge badge-light-warning">cuti hamil</span>'; //pegawai yang hamil dapet 50%
                                                            $btnChange = '<a href="' . base_url() . 'pegawai/change_status/1/' . $id_pegawai . '">Change Status</a>';
                                                        }

                                                        if ($shift == 0) {
                                                            $checkOn = '<i class="fa fa-times " style="font-size:14px; color:#CCC"></i';
                                                        } else {
                                                            $checkOn = '<i class="fa fa-check"  style="font-size:14px; color:#069"></i>';
                                                        }



                                                        echo '
                                                                                    <tr>
                                                                                        <td style="text-align:center">' . ($i + 1) . '</td>
                                                                                        <td>' . format_semi($tgl_masuk) . '</td>
                                                                                        <td> ' . $nip . '</td>

                                                                                        <td style="text-align:left">
                                                                                        <a href="' . base_url() . 'pegawai/profile_pegawai/' .  $id_pegawai .'" target="_blank" class="text-info">
                                                                                        ' . $nama . '
                                                                                        </a>

                                                                                        </td>

                                                                                        <td>' . rupiah($gaji_pokok) . '</td>
                                                                                        <td>' . $pengali . '</td>
                                                                                        <td>' . rupiah($tkd_pokok) . '</td>
                                                                                        <td>' . rupiah($pph21) . '</td>
                                                                                        <td>' . rupiah($bpjs) . '</td>
                                                                                        <td>' . rupiah($bpjs_tk) . '</td>
                                                                                        <td align="center">  ' . $status . '   </td>
                                                                                        <td align="center">

                                                                                        <a href="' . base_url() . 'pegawai/changeshift_pegawai/' . $id_pegawai . '/' . $shift . '" class="text-info">
                                                                                        ' . $checkOn . '
                                                                                        </a>


                                                                                        </td>
                                                                                        <td align="center">

                                                                                        <a href="' . ADMIN_EKIN . 'data_pegawai/edit_pegawai/' . $nip . '"  class="btn-table btn-info">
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

                    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title h4" id="myLargeModalLabel">Add New Pegawai</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <form method="post" name="add_validator" action="<?php echo EKIN; ?>pegawai/insert_process">
                                        <div class="row">

                                            <input type="hidden" name="from_page" value="admin">

                                            <div class="col-lg-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <strong class="card-title">DATA DIRI</strong>
                                                    </div>
                                                    <div class="card-body">


                                                        <div class="template-demo">

                                                            <tr>
                                                                <td width="200">Nama</td>
                                                                <td width="20">:</td>
                                                                <td> <input name="nama_pegawai" class="form-control" type="text" id="input_nama"></td>
                                                            </tr>
                                                            <tr height="50">
                                                                <td>Jenis Kelamin</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <div class="demo-radio-button">
                                                                        <input name="jns_kel" id="radio_1" checked type="radio" value="1">
                                                                        Laki-laki &nbsp; &nbsp;
                                                                        <input name="jns_kel" id="radio_2" type="radio" value="2">
                                                                        Perempuan
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr height="50">
                                                                <td>TTL</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <input type="text" name="kota_lahir" class="form-control" style="width:250px; float:left; margin-right:10px;" required>
                                                                    <input type="text" name="tgl_lahir" class="form-control" style="width:150px; float:left" required>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Alamat</td>
                                                                <td>:</td>
                                                                <td><textarea name="alamat" class="form-control" style="font-family:Arial; font-size:14px;" required></textarea></td>
                                                            </tr>
                                                            <tr height="50">
                                                                <td>Status</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <select name="status_pernikahan" class="form-control">
                                                                        <option value="0">Status Perkawinan</option>
                                                                        <option value="1">Lajang</option>
                                                                        <option value="2">Menikah</option>
                                                                        <option value="3">Duda/Janda</option>
                                                                    </select>
                                                                </td>
                                                            </tr>

                                                            <tr height="50">
                                                                <td>Pendidikan</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <select name="pendidikan" class="form-control">
                                                                        <option value="1">SD</option>
                                                                        <option value="2">SMP</option>
                                                                        <option value="3">SLTA</option>
                                                                        <option value="4">D III/D IV</option>
                                                                        <option value="5">S1</option>
                                                                        <option value="6">S2/dr/drg/Apoteker/Ners</option>
                                                                        <option value="7">S3/dr.Spesialis</option>
                                                                    </select>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td> No telepon /HP</td>
                                                                <td>:</td>
                                                                <td><input type="text" name="hp" class="form-control" required></td>
                                                            </tr>
                                                            <tr height="50">
                                                                <td>No KTP</td>
                                                                <td>:</td>
                                                                <td> <input type="text" name="ktp" class="form-control" required></td>
                                                            </tr>
                                                            <tr>
                                                                <td>NPWP</td>
                                                                <td>:</td>
                                                                <td><input type="text" name="npwp" class="form-control" required></td>
                                                            </tr>

                                                            <p>&nbsp;</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <strong class="card-title">DATA KEPEGAWAIAN</strong>
                                                    </div>
                                                    <div class="card-body">


                                                        <div class="template-demo">
                                                            <table>
                                                                <tr>
                                                                    <td width="200">NIP</td>
                                                                    <td width="20">:</td>
                                                                    <td> <input type="text" name="nip" class="form-control"></td>
                                                                </tr>
                                                                <tr height="50">
                                                                    <td>NRK</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <input type="text" name="nrk" class="form-control" style="width:200px;">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Status Kepegawaian</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <input name="status_pegawai" id="radio_p" type="radio" value="1">
                                                                        PNS &nbsp; &nbsp;
                                                                        <input name="status_pegawai" id="radio_k" type="radio" checked value="2">
                                                                        Kontrak
                                                                    </td>
                                                                </tr>
                                                                <tr height="50">
                                                                    <td>Lokasi Kerja</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <select name="id_puskesmas" class="form-control ">
                                                                            <option value="0">--Lokasi Kerja--</option>
                                                                            <?php
                                                                            for ($c = 0; $c < count($mst_puskesmas); $c++) {
                                                                                $idpuskes = $mst_puskesmas[$c]->id_puskesmas;

                                                                                echo ' <option value="' . $idpuskes . '">' . $mst_puskesmas[$c]->nama . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Jabatan</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <select name="jabatan" class="form-control" id="list_jabatan">
                                                                            <?php
                                                                            for ($a = 0; $a < count($mst_jabatan); $a++) {
                                                                                $id_jab = $mst_jabatan[$a]->id;

                                                                                echo ' <option value="' . $id_jab . '">' . $mst_jabatan[$a]->nama . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr height="50">
                                                                    <td>Bagian</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <select name="id_bagian" class="form-control">

                                                                            <?php
                                                                            for ($a = 0; $a < count($mst_bagian); $a++) {
                                                                                $id_bagian_kerja = $mst_bagian[$a]->id;

                                                                                echo ' <option value="' . $id_bagian_kerja . '">' . $mst_bagian[$a]->nama_bagian . '</option>';
                                                                            }
                                                                            ?>


                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>TMT (tanggal masuk)</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <input type="text" name="tmt" class="form-control">

                                                                    </td>
                                                                </tr>
                                                                <tr height="50">
                                                                    <td>Validator/PJ</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                        <select name="id_pj" class="form-control" id="id_validator">
                                                                            <?php
                                                                            for ($a = 0; $a < count($listValidator); $a++) {
                                                                                $id_validator_db = $listValidator[$a]->id_pegawai;
                                                                                $nama_validator_db = $listValidator[$a]->nama;



                                                                                echo ' <option value="' . $id_validator_db . '">' . $nama_validator_db . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </td>
                                                                </tr>


                                                                <tr height="50">
                                                                    <td>No Rekening</td>
                                                                    <td>:</td>
                                                                    <td> <input type="text" name="no_rekening" class="form-control" required></td>
                                                                </tr>

                                                            </table>

                                                            <p>&nbsp;</p>
                                                            <center>
                                                                <button type="submit" name="submit" class="btn btn-success">Simpan</button>

                                                            </center>


                                                        </div>
                                                    </div>
                                                </div>
                                            </div>





                                        </div>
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
