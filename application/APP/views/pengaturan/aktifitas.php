<!doctype html>
<html lang="en">

<head>
  <?php $this->load->view('master/meta'); ?>
</head>

<body class=" layout-fluid">
  <div class="page">
    <?php $this->load->view('master/aside'); ?>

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
              <h2 class="page-title">
                <?php echo $title_page; ?>
              </h2>
            </div>
            <!-- Page title actions -->

          </div>
        </div>
      </div>
      <?php
      $id_validator_session = $this->session->userdata('id_validator_session');
      $id_validator = $this->session->userdata('id_user');
      $usergroup = $this->session->userdata('usergroup');
      $tahun     = $this->session->userdata('periode_tahun');
      $bulan     = $this->session->userdata('periode_bulan');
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


      <div class="page-body">
        <div class="container-xl">
          <div class="row row-deck row-cards">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Pengaturan Aktifitas</h3>
                </div>

                <div id="capaian" style="padding: 20px;">

                  <div class="border-bottom py-2">
                    <div class="d-flex">
                      <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                          <input type="text" class="form-control form-control-sm search" aria-label="Search invoice">
                        </div>
                      </div>
                    </div>
                    <a href="<?php echo base_url(); ?>pengaturan/tambah_aktifitas_saya" class="btn btn-info">
                      <i class="fa fa-plus"></i> &nbsp; Tambah Aktifitas Utama</a>
                  </div>


                  <table class="table">

                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Nama Aktifitas</th>
                        <th>Waktu Efektif <br>(<small>menit</small>)</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody class="list">
                      <?php

                      for ($a = 0; $a < count($list_kegiatan_pegawai); $a++) {
                        $id_kegiatan_pegawai = $list_kegiatan_pegawai[$a]->id; //id_aktifitas
                        $id_aktifitas = $list_kegiatan_pegawai[$a]->id_aktifitas;


                        echo '
                                     <tr id="' . $id_aktifitas . '">
                                       <td style="text-align:center">
                                         ' . ($a + 1) . '
                                       </td>
                                        <td  class="sort-name">' . $list_kegiatan_pegawai[$a]->nama_kegiatan . '</td>
                                        <td style="text-align:center" >' . $list_kegiatan_pegawai[$a]->waktu . ' </td>
                                    
                                       <td style="text-align:center" width="200">
                                         <a href="' . base_url() . 'pengaturan/hapus_aktifitas/' . $id_kegiatan_pegawai . '" class="btn btn-danger btn-sm">
                                           Hapus
                                        </a>
                                       </td>
                                    </tr>';
                      }


                      ?>
                    </tbody>
                  </table>

                  <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">Showing <span>1</span> to <span>8</span> of <span>
                        <?php
                        echo count($list_kegiatan_pegawai);
                        ?>
                      </span> entries</p>
                    <ul class="pagination m-0 ms-auto" style="height: 30px; ">

                    </ul>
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


  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var options = {
        valueNames: ['sort-name', 'sort-telat', 'sort-total'],
        sortClass: 'table-sort',
        page: 20,
        pagination: true
      };

      var userList = new List('capaian', options);

    })
  </script>


</body>

</html>