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
                  <h3 class="card-title">Laporan TKD Pegawai</h3>
                </div>

                <div class="row">
                  <div class="col-md-12 m-3">
                    <form method="post" name="search" action="<?php echo EKIN; ?>capaian_kinerja_pegawai/change_date">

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

                      <button type="submit" class="btn btn-info">
                        Submit
                      </button>



                    </form>

                  </div>
                </div>


                <div id="tkd" style="padding: 20px;">

                  <div class="border-bottom py-2">
                    <div class="d-flex">
                      <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                          <input type="text" class="form-control form-control-sm search" aria-label="Search invoice">
                        </div>
                      </div>
                    </div>

                    <a href="<?php echo base_url(); ?>laporan/creata_listing_tkd" class="btn btn-secondary" target="_blank">
                      <i class="fa fa-pencil"></i> &nbsp; Listing TKD</a>

                  </div>



                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th><button class="table-sort" style="text-align:center" data-sort="sort-no">NO</button></th>
                        <th><button class="table-sort" data-sort="sort-name">NAME</button></th>
                        <th><button class="table-sort" style="text-align:right" data-sort="sort-city">TKD POKOK</button></th>
                        <th><button class="table-sort" style="text-align:center" data-sort="sort-type">CAPAIAN</button></th>
                        <th><button class="table-sort" style="text-align:right" data-sort="sort-score">TKD BRUTO</button></th>
                        <th><button class="table-sort" style="text-align:right" data-sort="sort-date">PPH21</button></th>
                        <th><button class="table-sort" style="text-align:right" data-sort="sort-quantity">BPJS </button></th>
                        <th><button class="table-sort" style="text-align:right" data-sort="sort-progress">BPJS TK</button></th>
                        <th><button class="table-sort" style="text-align:right" data-sort="sort-thp">TOTAL</button></th>
                      </tr>
                    </thead>
                    <tbody class="table-tbody">
                      <?php

                      $totalBruto = 0;
                      $totalpph = 0;
                      $totalthp = 0;

                      for ($a = 0; $a < count($data_pegawai); $a++) {

                        $id_pegawai = $data_pegawai[$a]->id_pegawai;
                        $nama = $data_pegawai[$a]->nama;
                        $npwp       = $data_pegawai[$a]->npwp;
                        $no_rekening   = $data_pegawai[$a]->no_rekening;
                        $jabatan = $data_pegawai[$a]->jabatan;
                        $gaji_pokok   = $data_pegawai[$a]->gaji_pokok;
                        $pengali = $data_pegawai[$a]->pengali;
                        $tgl_masuk = $data_pegawai[$a]->tgl_masuk;

                        $tkd_pokok = $gaji_pokok * $pengali;

                        $pph21    = $data_pegawai[$a]->pph21;
                        $bpjs     = $data_pegawai[$a]->bpjs;
                        $bpjs_tk  = $data_pegawai[$a]->bpjs_tk;

                        $totalCapaian = $this->Laporan_model->getTotalCapaian($id_pegawai, $bulan, $tahun);
                        $tkd_bruto    = ($tkd_pokok * $totalCapaian) / 100;

                        if (strtotime($tgl_masuk) < strtotime('-90 days')) {
                          $isPegawaiBaru = '';
                        } else {
                          // kurang dari 3 bulan / pegawi baru
                          $isPegawaiBaru = ' Kurang dari 3 bulan ' . $tgl_masuk;
                          $tkd_bruto = $tkd_bruto * 0.75;
                        }

                        if (strtotime($tgl_masuk) > strtotime('-30 days')) {
                          $isPegawaiBaru = ' Kurang dari 1 bulan ' . $tgl_masuk;
                        }

                        $color = "color: green";
                        if ($totalCapaian < 95) {
                          $color = "color: orange";
                        }

                        if ($totalCapaian < 90) {
                          $color = "color: red";
                        }


                        $potongan     = $pph21 + $bpjs + $bpjs_tk;
                        $thp          = $tkd_bruto - $potongan;


                        $totalBruto = $totalBruto + $tkd_bruto;
                        $totalpph = $totalpph + $pph21;
                        $totalthp = $totalthp + $thp;
                      ?>
                        <tr>
                          <td class="sort-no" style="text-align:center"><?php echo ($a + 1); ?></td>
                          <td class="sort-name">
                            <a href="#" data-toggle="modal" data-target="#exampleModalLive"><?php echo ucwords(strtolower($nama)); ?></a>
                          </td>
                          <td class="sort-city" style="text-align:right !important"><?php echo rupiah($tkd_pokok); ?></td>
                          <td class="sort-type" style="text-align:center;  <?php echo  $color; ?>"><?php echo  $totalCapaian; ?> %</td>
                          <td class="sort-score" style="text-align:right !important"><?php echo rupiah($tkd_bruto); ?></td>
                          <td class="sort-date" style="text-align:right !important"><?php echo rupiah($pph21); ?></td>
                          <td class="sort-quantity" style="text-align:right !important"><?php echo rupiah($bpjs); ?></td>
                          <td class="sort-progress" style="text-align:right !important"> <?php echo rupiah($bpjs_tk); ?> </td>
                          <td class="sort-thp strong" style="text-align:right !important"> <?php echo rupiah($thp); ?> </td>
                        </tr>

                      <?php } ?>

                    </tbody>

                    <tr>
                      <th colspan="4"> Total</th>

                      <th style="text-align:right !important"> <?php echo rupiah($totalBruto); ?></th>
                      <th style="text-align:right !important"><?php echo rupiah($totalpph); ?></th>
                      <th> </th>
                      <th> </th>
                      <th style="text-align:right !important"> <?php echo rupiah($totalthp); ?></th>
                    </tr>
                  </table>

                  <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">Showing <span>1</span> to <span>8</span> of <span>
                        <?php
                        echo count($data_pegawai);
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
      const list = new List('tkd', {
        sortClass: 'table-sort',
        listClass: 'table-tbody',
        valueNames: ['sort-name', 'sort-type', 'sort-city', 'sort-score', 'sort-no', 'sort-thp',

          {
            attr: 'data-date',
            name: 'sort-date'
          },
          {
            attr: 'data-progress',
            name: 'sort-progress'
          },

          'sort-quantity'
        ]
      });


    })
  </script>


</body>

</html>