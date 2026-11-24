<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>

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
                <h1> Absensi Pegawai</h1>
              </div>
            </div>
          </div>
          <div class="col-sm-8">
            <div class="page-header float-right">
              <div class="page-title">
                <ol class="breadcrumb text-right">
                  <li><a href="#">Dashboard</a></li>
                  <li class="active"> Absensi Pegawai</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <?php
    $id_validator_session = $this->session->userdata('id_validator_session');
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

    ?>


    <div class="content">
      <div class="animated fadeIn">
        <div class="row">

          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <strong class="card-title"> Absensi Pegawai</strong>
              </div>
              <div class="card-body">
                <form method="post" name="search" action="<?php echo EKIN; ?>absensi/filter_data">

                  <select name="periode_bulan" class="form-control" style="width:180px; float:left; margin:0 10px 0 0">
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
                  <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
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
                  <?php
                  // print_array($validator);

                  if ($id_validator == 355) //272 id pegawai (bu Nur)
                  {
                  ?>
                    <select name="id_validator_session" class="form-control" style="width:300px; float:left;  margin-right:5px">
                      <option value="0">Semua</option>
                      <?php
                      for ($i = 0; $i < count($validator); $i++) {

                        $id_validator = $validator[$i]->id_pegawai;
                        $nama_validator = $validator[$i]->nama;
                        if ($id_validator == $id_validator_session) {
                          $sl_val = 'selected="selected"';
                        } else {
                          $sl_val = '';
                        }
                        echo ' <option value="' . $id_validator . '" ' . $sl_val . '>' . $nama_validator . '</option>';
                      }
                      ?>
                    </select>

                  <?php } ?>
                  <button type="submit" class="btn btn-info">
                    Submit
                  </button>

                </form>



                <?php
                echo $this->session->flashdata('info_status');
                //print_array($this->session->userdata);

                ?>
                <a href="<?php echo base_url(); ?>capaian_kinerja_pegawai/updateDataRekapTKDPegawai" class="btn btn-primary float-right btn-icon-text"><i class="fa fa-plus "></i> Update Data</a>
                <br><br>

                <table id="bootstrap-data-table-export" class="table table-sm table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>NIK</th>
                      <th>NAMA</th>
                      <th>TELAT</th>
                      <th>P. AWAL</th>
                      <th>IZIN</th>
                      <th>SAKIT</th>
                      <th>CUTI</th>
                      <th>ISOMAN</th>

                      <th>UPDATE ON</th>

                    </tr>
                  </thead>
                  <tbody>
                    <?php


                    // print_array($list_pegawai);

                    for ($a = 0; $a < count($list_pegawai); $a++) {
                      $id_pegawai   = $list_pegawai[$a]->id_pegawai;
                      $nama         = $list_pegawai[$a]->nama;
                      $nip          = trim($list_pegawai[$a]->nip);


                      $pin             = substr($nip, -4);
                      $detailPegawai   = $this->Absensi_model->detailPegawaiAbsen($pin);

                      // print_array($detailPegawai);
                      $id_pegawai      = $detailPegawai[0]->id_pegawai;

                      $dataRekap = $this->Absensi_model->getDataRekap($id_pegawai, $periode);
                      if (!empty($dataRekap)) {
                        $telat = $dataRekap[0]->telat;
                        $pulang_awal = $dataRekap[0]->pulang_awal;
                        $cuti = $dataRekap[0]->cuti;
                        $izin = $dataRekap[0]->izin;
                        $sakit = $dataRekap[0]->sakit;
                        $alpha = $dataRekap[0]->alpha;

                        $isoman = $dataRekap[0]->isoman;
                        $date_update = $dataRekap[0]->date_update;

                        $btn_upload = '<a href="' . base_url() . 'masteradmin/absensi/upload_absensi/' . $dataRekap[0]->id . '" class="btn-sm btn-warning">Upload</a>';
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
                      }


                      echo '
                            <tr>
                            <td style="text-align:center">' . ($a + 1) . '</td>
                            <td style="text-align:center"><a class="get_data_absen" id="' . $id_pegawai . '">' . $nip . '</a></td>
                            <td style="text-align:left !important">
                            <a href="' . EKIN . 'absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . url_title($nama) . '" class="ahref" target="_blank">
                            ' . strtoupper($nama) . '
                            </a>
                            <td align="center">' . $telat . '</td>

                            <td align="center">' . $pulang_awal . '</td>
                            <td align="center">' . $izin . '</td>
                            <td align="center">' . $sakit . '</td>
                            <td align="center">' . $cuti . '</td>
                            <td align="center">' . $isoman . '</td>
                            <td align="center">' . $date_update . '</td>

                            </tr> ';
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div><!-- .animated -->
    </div><!-- .content -->

    <div class="clearfix"></div>


    <?php $this->load->view('master2/footer'); ?>

  </div><!-- /#right-panel -->

  <!-- Right Panel -->

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>


  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/datatables.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/dataTables.bootstrap.min.js"></script>

  <script src="<?php echo base_url(); ?>new_assets/js/init/datatables-init.js"></script>




</body>

</html>