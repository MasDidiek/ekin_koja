<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
    <style>
        .form-check{
            background:#FFF;
            width:50px;
            display:inline-block;
        }

        .bg-modal{
          background: rgba(0, 0, 0, 0.2);
          width: 100%;
          height: 100%;
          margin: 0;
          position: fixed;
          top: 0;
          left: 0;
          display: none;
        }

        .content-modal{
          background-color: #FFF;
          padding: 20px;
          height: 200px;
          width: 500px;
          margin: 5% auto;
          border-radius: 5px;
          box-shadow: 3px 8px 9px -1px rgba(138,138,138,0.75);
          -webkit-box-shadow: 3px 8px 9px -1px rgba(138,138,138,0.75);
          -moz-box-shadow: 3px 8px 9px -1px rgba(138,138,138,0.75);
          text-align: center;
          font-size: 20px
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

                                $datenow            = date('d');
                                $id_pegawai         = $this->uri->segment(4);
                                $id_pegawai_ekin    = $this->uri->segment(5);

                                $tgl_validasi       = $this->uri->segment(6);

                                $bulan = $this->session->userdata('periode_bulan');
                                $tahun = $this->session->userdata('periode_tahun');

                                if ($bulan == '') {
                                    $bulan   = date('m');
                                    $tahun   = date('Y');
                                }


                                $arrayBulan         = array_bulan();
                                $periode            = $tahun . '-' . $bulan;

                                $totalPoin          = $this->Ekin_model->getPoinPerilaku($id_pegawai_ekin, $bulan, $tahun);


                                $detailPegawai      = $this->Pegawai_model->getDetailDataPegawai ($id_pegawai);

                                $nama_pegawai       = $detailPegawai[0]->nama;
                                $nip                = $detailPegawai[0]->nip;
                                $jabatan            = $detailPegawai[0]->jabatan;
                     ?>

                    <div class="row  mt-3">
                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Penilaian Perilaku </h4>

                                    </div>

                                    <div class="row mt-2">

                                       <div class="col-12">
                                         <br>
                                        <table>
                                            <tr>
                                                <td width="150">Nama  </td>
                                                <th><?php echo $nama_pegawai;?></th>
                                            </tr>
                                            <tr height="40">
                                                <td>NIP </td>
                                                <th><?php echo $nip;?></th>
                                            </tr>
                                            <tr>
                                                <td>Jabatan </td>
                                                <th><?php echo $jabatan;?></th>
                                            </tr>
                                            <tr height="40">
                                                <td>Nilai Perilaku </td>
                                                <th><h3><span style="font-weight:bold; color:green"><?php echo   $totalPoin; ?> % </span></h3></th>
                                            </tr>

                                        </table>

                                        <br><br>
                                            <h4>
                                                Periode : <?php echo  getBulan($bulan).' '.$tahun;?>
                                             </h4>


                                        <?php

                                                if ($this->session->flashdata('info_error') <> '') {
                                                echo '<div class="alert alert-warning">'
                                                    . $this->session->flashdata('info_error') . '
                                                </div>';
                                                }


                                                if ($this->session->flashdata('info_success') <> '') {
                                                echo '<div class="alert alert-success">'
                                                    . $this->session->flashdata('info_success') . ' <br />
                                                <a href="' .PENILAIAN_KINERJA . 'index" class="btn btn-success">Kembali</a>
                                                </div>';
                                                }
                                        ?>



                                        <form method="post" action="<?php echo PENILAIAN_KINERJA; ?>simpan_penilaian/<?php echo $id_pegawai.'/'.$id_pegawai_ekin; ?>">


                                                <?php

                                                $check = '';

                                                for ($a = 0; $a < count($datalist); $a++) {

                                                $id_kat = $datalist[$a]->id;
                                                $daftar = $this->Ekin_model->select_in("daftar_pertanyaan", "*", "WHERE id_kategori = $id_kat");

                                                $namaKat = $datalist[$a]->nama;


                                                echo '

                                                <div class="border  mb-2">
                                                <div class="card-header">
                                                    <h4> <span style="font-weight:bold; color:orange">' . $namaKat . '</span></h4>
                                                </div>';


                                                for ($i = 0; $i < count($daftar); $i++) {

                                                    $pertanyaan = $daftar[$i]->pertanyaan;
                                                    $id         = $daftar[$i]->id;
                                                    $jns_item   = $daftar[$i]->jns_item;
                                                    $getJawaban  = $this->Ekin_model->getJawaban($id_pegawai_ekin, $id, $bulan, $tahun);

                                                    if ($jns_item == 1) {
                                                    $jns = '<span style="color:#217428">(+) </span>';
                                                    } else {
                                                    $jns = '<span style="color:#E34547">(-) </span>';
                                                    }

                                                    $b = $i + 1;


                                                    echo '<div class="p-2">
                                                        <ul>
                                                            <li style="list-style:none; margin-left:20px">
                                                            ' . $b . '.  ' . $pertanyaan . ' <Br> <div class="border pull-left mr-1 p-1">' . $jns . ' </div>  ';
                                                                    for ($g = 0; $g < 10; $g++) {
                                                                    $val = $g + 1;
                                                                    if ($val ==  $getJawaban) {
                                                                        $check = 'checked';
                                                                    }


                                                                    echo '<div class="form-check">
                                                                            <label class="form-check-label">
                                                                            <input type="radio" class="form-check-input" name="jawaban' . $id . '"  id="optionsRadios1" value="' . $val . '_' . $id . '" ' . $check . '>
                                                                            ' . $val . '
                                                                            <i class="input-helper"></i></label>
                                                                        </div>
                                                                        ';

                                                    $check = '';
                                                    }

                                                    echo '<div class="clearfix"></div></li>
                                                            </ul>
                                                        </div> ';
                                                }

                                                echo '</div>';
                                                }
                                                ?>




                                                <tr>

                                                <td colspan="2" height="100" style="text-align:center">

                                                    <button type="submit" class="btn btn-success save-btn"> Simpan</button>
                                                    <a href="<?php echo base_url(); ?>penilaian/index" class="btn btn-danger">Kembali</a>

                                                    <br />


                                                </td>
                                                </tr>

                                                </form>


                                        </div><!--col-4-->
                                    </div><!--row-->
                                </div>
                            </div>
                        </div>


                    </div>


                    <div class="bg-modal">
                        <div class="content-modal">
                            <img src="<?php echo base_url();?>assets/images/loading-orange.gif" width="100"> <br />
                            Sedang menyimpan...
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

  <script>
      $(".save-btn").click(function() {
          $(".bg-modal").show();
      });
  </script>

</body>

</html>
