<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>

<head>
</head>

<body>
  <!-- Left Panel -->
  <?php $this->load->view('master2/sidemenu'); ?>
  <!-- Left Panel -->
  <!-- Right Panel -->
  <div id="right-panel" class="right-panel">
    <?php $this->load->view('master2/topmenu'); ?>
    <!-- Header-->
    <?php

    $id_pegawai = $this->session->userdata('id_user');
    $usergroup = $this->session->userdata('usergroup');


    $bulan_capaian   = $this->session->userdata('bulan_capaian');
    $tahun_capaian   = $this->session->userdata('tahun_capaian');
    $id_validator_session = $this->session->userdata('id_validator_session');
    $list_bulan = array_bulan();

    $today = date('Y-m-d');


    ?>
    <div class="breadcrumbs">
      <div class="breadcrumbs-inner">
        <div class="row m-0">
          <div class="col-sm-4">
            <div class="page-header float-left">
              <div class="page-title">
                <h1> Dashboard</h1>
              </div>

            </div>
          </div>
          <div class="col-sm-8">
            <div class="page-header float-right">
              <div class="page-title">
                <ol class="breadcrumb text-right">
                  <li><a href="#">Dashboard</a></li>

                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="animated fadeIn">
        <div class="row">


          <div class="col-lg-12">

            <div class="card">
              <div class="card-body">


                <form method="post" action="<?php echo base_url(); ?>dashboard/filter_status_cuti" id="from_capaian_kinerja">
                  <select name="bulan" class="form-control" style="width: 200px; float:left">
                    <?php
                    for ($a = 0; $a < count($list_bulan); $a++) {

                      if ($bulan_capaian == $a) {
                        echo '<option value="' . $a . '" selected>' . $list_bulan[$a] . '</option>';
                      } else {
                        echo '<option value="' . $a . '">' . $list_bulan[$a] . '</option>';
                      }
                    }
                    ?>
                  </select>

                  <select name="tahun" class="form-control" style="width: 100px; float:left; margin:0 10px">
                    <?php
                    if ($tahun_capaian == 2020) {
                      echo '<option value="2020" selected>2020</option>
                                                                    <option value="2021">2021</option>';
                    } else {
                      echo '<option value="2020">2020</option>
                                                                    <option value="2021" selected>2021</option>';
                    }
                    ?>


                  </select>

                  <button type="submit" class="btn btn-info">Submit</button>
                </form>
              </div>

            </div>




          </div>



          <div class="col-lg-12 mt-1">

            <div class="card">
              <div class="card-body">
                <div class="header-box">
                  <strong style="color:#000">Pengajuan Cuti Pegawai</strong>
                </div>
                <br>

                <table class="table table-bordered table-sm" style="width:100%">
                  <thead>
                    <tr>
                      <th style="text-align:center">No</th>
                      <th style="text-align:center">Tanggal</th>
                      <th>Nama</th>

                      <th style="text-align:center">Tanggal Cuti</th>
                      <th>Alasan Cuti</th>
                      <th style="text-align:center">Status</th>
                      <th style="text-align:center" width="200">Action</th>
                    </tr>
                  </thead>
                  </thead>
                  <tbody>
                    <?php


                    for ($i = 0; $i < count($dataCuti); $i++) {

                      $id = $dataCuti[$i]->id;
                      $tgl = $dataCuti[$i]->tgl;
                      $id_pegawai = $dataCuti[$i]->id_pegawai;
                      $jns_cuti = $dataCuti[$i]->jns_cuti;
                      $alasan_cuti = $dataCuti[$i]->alasan_cuti;
                      $tgl_dari = $dataCuti[$i]->tgl_dari;
                      $tgl_sampai = $dataCuti[$i]->tgl_sampai;
                      $alamat_cuti = $dataCuti[$i]->alamat_cuti;
                      $no_tlp = $dataCuti[$i]->no_tlp;
                      $jmlh_hari = $dataCuti[$i]->hari_cuti;
                      $catatan = $dataCuti[$i]->catatan;
                      $check_kapus = $dataCuti[$i]->check_kapus;
                      $status = $dataCuti[$i]->status;
                      $id_pengganti = $dataCuti[$i]->id_pengganti;



                      $nama_pengaju     = $this->master_model->getNamaPegawai($id_pegawai);
                      $jenis_cuti     = $this->master_model->getNamaCuti($jns_cuti);
                      $nama_pengganti     = $this->master_model->getNamaPegawai($id_pengganti);

                      $bulan1 = date('m', strtotime($tgl_dari));
                      $bulan2 = date('m', strtotime($tgl_sampai));

                      if ($bulan1 == $bulan2) {
                        $tgl1 = date('d', strtotime($tgl_dari));
                        $tgl2 = date('d', strtotime($tgl_sampai));
                        $tahun = date('Y', strtotime($tgl_sampai));

                        $tanggal_cuti = '<strong>' . $tgl1 . '</strong> - <strong>' . $tgl2 . '</strong> ' . getBulan($bulan1);
                      } else {
                        $tanggal_cuti = '<strong>' . format_view($tgl_dari) . '</strong>&nbsp;  s/d &nbsp;  <strong>' . format_view($tgl_sampai) . '</strong>';
                      }

                      if ($jmlh_hari == 1) {
                        $tanggal_cuti = format_slash($tgl_dari);
                      }




                      if ($status == 0) {
                        //pending
                        $new_status = '<span class="badge badge-warning">Pending</span>';
                        $btn_action = '<a href="' . base_url() . 'cuti/setujui_cuti/' . $id . '/1" class="btn btn-success  btn-sm"  title="setujui cuti" onClick="return confirm(\'Apakah anda yakin menyetujui cuti pegawai ini?\');">
                        <i class="fa fa-check"></i> Setujui</a>
                                            <a href="' . base_url() . 'cuti/reject_cuti/' . $id . '/2" class="btn  btn-danger  btn-sm" onClick="return confirm(\'Apakah anda yakin menolak cuti pegawai ini?\');"><i class="fa fa-times"></i> Tolak</a>
                                           
                                            ';
                    } else if ($status == 1) {
                        //setujui
                        $new_status = '<span class="badge bg-info text-white">disetujui</span>';
                        $btn_action = ' <button class="btn btn-disabled btn-sm" disabled="disabled"><i class="fa fa-check"></i></button>
                                                <a href="' . base_url() . 'cuti/cancel_cuti/' . $id . '" class="btn  btn-danger  btn-sm"  title="batalkan cuti"> <i class="fa fa-times"></i></a>
                                                ';
                    } else if ($status == 2) {
                        //ditolak
                        $new_status = '<span class="badge badge-danger">ditolak</span>';
                        $btn_action = '<a href="' . base_url() . 'cuti/setujui_cuti/' . $id . '" class="btn btn-success btn-sm"  title="setujui cuti"><i class="fa fa-check"></i></a>
                                                <button class="btn btn-disabled btn-sm"  title="batalkan cuti" disabled="disabled"><i class="fa fa-times"></i></button>
                                                ';
                    } else {

                        $new_status = '<span class="badge bg-secondary text-white">dibatalkan</span>';
                        $btn_action = '
                                <button class="btn btn-disabled btn-sm" title="setujui cuti" disabled="disabled"><i class="fa fa-check"></i></button>
                                <button class="btn btn-disabled btn-sm"  title="batalkan cuti" disabled="disabled"><i class="fa fa-times" ></i></button>
                                ';
                    }

                      echo '
                                                <tr>
                                                    <td style="text-align:center">' . ($i + 1) . '</td>
                                                    <td style="text-align:center"><a href="' . base_url() . 'dashboard/edit_cuti/' . $id . '" class="text-info" alt="' . $id . '">' . format_slash($tgl) . '</a></td>
                                                  
                                                    <td style="text-align:left">
                                                    <a href="' . base_url() . 'dashboard/edit_cuti/' . $id . '" style="color:#069">' . strtoupper($nama_pengaju) . '</a></td>
                                                   
                                                    <td style="text-align:center">' . $tanggal_cuti . '  &nbsp; (' . $jmlh_hari . ' hari)</td>
                                                    <td>' . $alasan_cuti . '</td>
                                                
                                                    <td style="text-align:center" id="td_status' . $id . '">' . $new_status . '</td>
                                                    <td style="text-align:center">
                                                    ' . $btn_action . '
                                                    </td>
                                                    
                                                </tr>
                                                
                                                ';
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




  <script src="https://cdn.jsdelivr.net/npm/moment@2.22.2/moment.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>




</body>

</html>