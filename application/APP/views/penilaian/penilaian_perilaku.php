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

      $datenow = date('d');
      $id_pegawai   = $this->uri->segment(3);

      $tgl_validasi   = $this->uri->segment(6);
      //print_array($this->session->userdata);
      $bulan = $this->session->userdata('bulan_capaian');
      $tahun = $this->session->userdata('tahun_capaian');

      if ($bulan == '') {
        $bulan   = date('m');
        $tahun   = date('Y');
      }


      $arrayBulan         = array_bulan();
      $periode = $tahun . '-' . $bulan;

      $totalPoin = $this->Ekin_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);


      $detailPegawai = $this->master_model->detailPegawai($id_pegawai);

      $nama_pegawai = $detailPegawai[0]->nama;
      $nip = $detailPegawai[0]->nip;
      $jabatan = $detailPegawai[0]->jabatan;
      ?>


      <div class="page-body">
        <div class="container-xl">
          <div class="row row-deck row-cards">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title"><strong><?php echo $nama_pegawai; ?> </strong><br>
                    <?Php echo $nip; ?>
                  </h3>
                </div>

                <div class="row my-3">
                  <div class="col-md-8 m-3 col-sm-10">

                    <table class="table table-borderless table-sm" style="width:500px">
                      <tr>
                        <td width="150"> Nama </td>
                        <td> : </td>
                        <td> <strong><?php echo $nama_pegawai; ?></strong> </td>

                      </tr>

                      <tr>
                        <td> NIP </td>
                        <td> : </td>
                        <td> <?php echo $nip; ?> </td>

                      </tr>

                      <tr>
                        <td> Jabatan </td>
                        <td> : </td>
                        <td> <?php echo $jabatan; ?> </td>

                      </tr>


                      <tr>
                        <td> Nilai Perilaku</td>
                        <td> : </td>
                        <td>
                          <h3><span style="font-weight:bold; color:green"><?php echo   $totalPoin; ?> % </span></h3>
                        </td>

                      </tr>


                    </table>


                    <?php

                    if ($this->session->flashdata('info_error') <> '') {
                      echo '<div class="alert alert-warning">'
                        . $this->session->flashdata('info_error') . '
</div>';
                    }


                    if ($this->session->flashdata('info_success') <> '') {
                      echo '<div class="alert alert-success">'
                        . $this->session->flashdata('info_success') . ' <br />
<a href="' . base_url() . 'penilaian/index" class="btn btn-success">Kembali</a>
</div>';
                    }
                    ?>




                    <form method="post" action="<?php echo base_url(); ?>penilaian/simpan_penilaian/<?php echo $id_pegawai; ?>">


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
                          $getJawaban  = $this->Ekin_model->getJawaban($id_pegawai, $id, $bulan, $tahun);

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


                            echo ' <div class=" pull-left mr-1 p-1">
                                         
                                              <label class="form-check form-check-inline">
                                           
                                                <input class="form-check-input" type="radio" name="jawaban' . $id . '" value="' . $val . '_' . $id . '" ' . $check . '>
                                                <span class="form-check-label"><strong>' . $val . '</strong></span>
                                              </label>
                  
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

                          <div class="loading-update" style="display: none;">
                            <img src="<?php echo base_url(); ?>assets/images/loading_blue.gif" width="80"> Sedang menyimpan data...
                          </div>
                        </td>
                      </tr>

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
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>




</body>

</html>