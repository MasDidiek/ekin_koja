<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->

<head>
  <?php $this->load->view('master2/meta'); ?>

</head>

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
                <h1>Edit Data Pegawai</h1>
              </div>
            </div>
          </div>
          <div class="col-sm-8">
            <div class="page-header float-right">
              <div class="page-title">
                <ol class="breadcrumb text-right">
                  <li><a href="<?php echo EKIN; ?>dashboard/index">Dashboard</a></li>
                  <li><a href="<?php echo EKIN; ?>pegawai/index">Pegawai</a></li>
                  <li class="active">Edit New Pegawai</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="content">

      <?php


      $tahun     = $this->session->userdata('periode_tahun');
      $bulan     = $this->session->userdata('periode_bulan');
      $id_validator_session = $this->session->userdata('id_validator_session');
      $arrayBulan = array_bulan();

      $id_pegawai = $data_edit[0]->id_pegawai;
      $nama = $data_edit[0]->nama;
      $tgl_masuk = $data_edit[0]->tgl_masuk;
      $jabatan = $data_edit[0]->jabatan;
      $status = $data_edit[0]->status;
      $pendidikan = $data_edit[0]->id_pend;
      $NIP = $data_edit[0]->nip;
      $nrk = $data_edit[0]->nrk;
      $no_ktp = $data_edit[0]->no_ktp;
      $npwp = $data_edit[0]->npwp;
      $no_hp = $data_edit[0]->no_hp;
      $status = $data_edit[0]->status;
      $id_puskesmas = $data_edit[0]->id_puskesmas;
      $kota_lahir = $data_edit[0]->kota_lahir;
      $tgl_lahir = $data_edit[0]->tgl_lahir;
      $alamat = $data_edit[0]->alamat;
      $jns_kel = $data_edit[0]->jns_kel;
      $status_pernikahan = $sp = $data_edit[0]->status_pernikahan;
      $status_pegawai = $data_edit[0]->status_pegawai;
      $status_kerja = $data_edit[0]->status_kerja;
      $id_bagian = $data_edit[0]->id_bagian;
      $usergroup = $data_edit[0]->usergroup;
      $sel = 'selected="selected"';

      $id_validator = $data_edit[0]->id_validator;
      $no_rekening = $data_edit[0]->no_rekening;

      $chek = 'checked';

      ?>


      <div class="animated fadeIn">
        <form method="post" name="add_validator" action="<?php echo EKIN; ?>pegawai/update_data_pegawai/<?php echo $id_pegawai; ?>">
          <div class="row">

            <input type="hidden" name="from_page" value="admin">

            <div class="col-lg-6">
              <div class="card">
                <div class="card-header">
                  <strong class="card-title">DATA DIRI</strong>
                </div>
                <div class="card-body">


                  <div class="template-demo">
                    <table>
                      <tr>
                        <td width="200">Nama</td>
                        <td width="20">:</td>
                        <td> <input name="nama_pegawai" class="form-control" value="<?php echo $nama; ?>" type="text" id="input_nama"></td>
                      </tr>
                      <tr height="50">
                        <td>Jenis Kelamin</td>
                        <td>:</td>
                        <td>
                          <div class="demo-radio-button">
                            <input name="jns_kel" id="radio_1" <?php if ($jns_kel == 1) {
                                                                  echo 'checked="checked"';
                                                                } ?> type="radio" value="1">
                            Laki-laki &nbsp; &nbsp;
                            <input name="jns_kel" id="radio_2" <?php if ($jns_kel == 2) {
                                                                  echo 'checked="checked"';
                                                                } ?> type="radio" value="2">
                            Perempuan
                          </div>
                        </td>
                      </tr>
                      <tr height="50">
                        <td>TTL</td>
                        <td>:</td>
                        <td>
                          <input type="text" name="kota_lahir" class="form-control" value="<?php echo $kota_lahir; ?>" style="width:250px; float:left; margin-right:10px;" required>
                          <input type="text" name="tgl_lahir" class="form-control" value="<?php echo $tgl_lahir; ?>" style="width:150px; float:left" required>
                        </td>
                      </tr>
                      <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><textarea name="alamat" class="form-control" style="font-family:Arial; font-size:14px;" required><?php echo $alamat; ?></textarea></td>
                      </tr>
                      <tr height="50">
                        <td>Status</td>
                        <td>:</td>
                        <td>
                          <select name="status_pernikahan" class="form-control">
                            <option value="0">Status Perkawinan</option>
                            <option value="1" <?php if ($sp == 1) {
                                                echo $sel;
                                              } ?>>Lajang</option>
                            <option value="2" <?php if ($sp == 2) {
                                                echo $sel;
                                              } ?>>Menikah</option>
                            <option value="3" <?php if ($sp == 3) {
                                                echo $sel;
                                              } ?>>Duda/Janda</option>
                          </select>
                        </td>
                      </tr>

                      <tr height="50">
                        <td>Pendidikan</td>
                        <td>:</td>
                        <td>
                          <select name="pendidikan" class="form-control">
                            <option value="1" <?php if ($pendidikan == 1) {
                                                echo $sel;
                                              } ?>>SD</option>
                            <option value="2" <?php if ($pendidikan == 2) {
                                                echo $sel;
                                              } ?>>SMP</option>
                            <option value="3" <?php if ($pendidikan == 3) {
                                                echo $sel;
                                              } ?>>SLTA</option>
                            <option value="4" <?php if ($pendidikan == 4) {
                                                echo $sel;
                                              } ?>>D III/D IV</option>
                            <option value="5" <?php if ($pendidikan == 5) {
                                                echo $sel;
                                              } ?>>S1</option>
                            <option value="6" <?php if ($pendidikan == 6) {
                                                echo $sel;
                                              } ?>>S2/dr/drg/Apoteker/Ners</option>
                            <option value="7" <?php if ($pendidikan == 7) {
                                                echo $sel;
                                              } ?>>S3/dr.Spesialis</option>
                          </select>

                        </td>
                      </tr>
                      <tr>
                        <td> No telepon /HP</td>
                        <td>:</td>
                        <td><input type="text" name="hp" value="<?php echo $no_hp; ?>" class="form-control" required></td>
                      </tr>
                      <tr height="60">
                        <td>No KTP</td>
                        <td>:</td>
                        <td> <input type="text" name="ktp" value="<?php echo $no_ktp; ?>" class="form-control" required></td>
                      </tr>
                      <tr>
                        <td>NPWP</td>
                        <td>:</td>
                        <td><input type="text" name="npwp" value="<?php echo $npwp; ?>" class="form-control" required></td>
                      </tr>
                      <tr height="60">
                        <td>No Rekening</td>
                        <td>:</td>
                        <td> <input type="text" name="no_rekening" value="<?php echo $no_rekening; ?>" class="form-control" required></td>
                      </tr>


                    </table>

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
                        <td> <input type="text" name="nip" value="<?php echo $NIP; ?>" class="form-control"></td>
                      </tr>
                      <tr height="70">
                        <td>NRK</td>
                        <td>:</td>
                        <td>
                          <input type="text" name="nrk" class="form-control" value="<?php echo $nrk; ?>" style="width:200px;">
                        </td>
                      </tr>
                      <tr>
                        <td>Status Kepegawaian</td>
                        <td>:</td>
                        <td>
                          <input name="status_pegawai" id="radio_p" <?php if ($status_pegawai == 1) {
                                                                      echo 'checked="checked"';
                                                                    } ?> type="radio" value="1">
                          PNS &nbsp; &nbsp;
                          <input name="status_pegawai" id="radio_k" <?php if ($status_pegawai == 2) {
                                                                      echo 'checked="checked"';
                                                                    } ?> type="radio" value="2">
                          Kontrak
                        </td>
                      </tr>
                      <tr height="70">
                        <td>Lokasi Kerja</td>
                        <td>:</td>
                        <td>
                          <select name="id_puskesmas" class="form-control ">
                            <option value="0">--Lokasi Kerja--</option>
                            <?php
                            for ($c = 0; $c < count($mst_puskesmas); $c++) {
                              $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                              $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                              echo ' <option value="' . $idpuskes . '" ' . $selectd1 . '>' . $mst_puskesmas[$c]->nama . '</option>';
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
                              $selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true
                              echo ' <option value="' . $id_jab . '" ' . $selectd . '>' . $mst_jabatan[$a]->nama . '</option>';
                            }
                            ?>
                          </select>
                        </td>
                      </tr>
                      <tr height="70">
                        <td>Bagian</td>
                        <td>:</td>
                        <td>
                          <select name="id_bagian" class="form-control">

                            <?php
                            for ($a = 0; $a < count($mst_bagian); $a++) {
                              $id_bagian_kerja = $mst_bagian[$a]->id;
                              $selectd2 = ($id_bagian_kerja == $id_bagian ? 'selected="selected"' : ""); // returns true
                              echo ' <option value="' . $id_bagian_kerja . '" ' . $selectd2 . '>' . $mst_bagian[$a]->nama_bagian . '</option>';
                            }
                            ?>

                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td>TMT (tanggal masuk)</td>
                        <td>:</td>
                        <td>
                          <input type="text" name="tmt" value="<?php echo $tgl_masuk; ?>" class="form-control">

                        </td>
                      </tr>
                      <tr height="70">
                        <td>Validator/PJ</td>
                        <td>:</td>
                        <td>
                          <select name="id_pj" class="form-control" id="id_validator">
                            <?php
                            for ($a = 0; $a < count($listValidator); $a++) {
                              $id_validator_db = $listValidator[$a]->id_pegawai;
                              $nama_validator_db = $listValidator[$a]->nama;

                              $selectd3 = ($id_validator_db ==  $id_validator ? 'selected="selected"' : ""); // returns true

                              echo ' <option value="' . $id_validator_db . '" ' . $selectd3 . '>' . $nama_validator_db . '</option>';
                            }
                            ?>
                          </select>
                        </td>
                      </tr>

                      <tr height="40">
                        <td>Usergroup</td>
                        <td>:</td>
                        <td>
                          <select name="usergroup" class="form-control">
                            <?php
                            if ($usergroup == 0) {
                              echo '<option value="0" selected>Belum diatur</option>
                              <option value="7">User</option>';
                            } else {
                              echo '<option value="0" >Belum diatur</option>
                              <option value="7" selected>User</option>';
                            }
                            ?>

                          </select>
                        </td>
                      </tr>
                      <tr height="70">
                        <td>Status Kerja</td>
                        <td>:</td>
                        <td>
                          <input type="radio" name="status_kerja" class="btn" value="1" <?php if ($status_kerja == 1) {
                                                                                          echo 'checked="checked"';
                                                                                        } ?>> Active &nbsp; &nbsp; &nbsp;
                          <input type="radio" name="status_kerja" class="btn" value="2" <?php if ($status_kerja == 2) {
                                                                                          echo 'checked="checked"';
                                                                                        } ?>> Non Active &nbsp; &nbsp; &nbsp;
                          <input type="radio" name="status_kerja" class="btn" value="3" <?php if ($status_kerja == 3) {
                                                                                          echo 'checked="checked"';
                                                                                        } ?>> Cuti Melahirkan
                        </td>
                      </tr>



                    </table>

                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-12">
              <div class="card">
                <div class="card-header">
                  <strong class="card-title">DATA PENGGAJIAN</strong>
                </div>
                <div class="card-body">

                  <?php
                  $bpjs = $data_edit[0]->bpjs;
                  $bpjs_tk = $data_edit[0]->bpjs_tk;



                  ?>

                  <div class="template-demo">
                    <table class="table">
                      <tr>
                        <th>Gaji Pokok</th>
                        <th>Pengali</th>
                        <th>Pph21</th>
                        <th>BPJS Kesehatan</th>
                        <th>BPJS TK</th>
                      </tr>
                      <tr>
                        <td><input type="text" name="gaji_pokok" class="form-control" style="width: 200px;" value="<?php echo $data_edit[0]->gaji_pokok; ?>"></td>
                        <td><input type="text" name="pengali" class="form-control" style="width: 100px;" value="<?php echo $data_edit[0]->pengali; ?>"></td>
                        <td><input type="text" name="pph21" class="form-control" style="width: 200px;" value="<?php echo $data_edit[0]->pph21; ?>"></td>
                        <td><input type="text" name="bpjs" class="form-control" style="width: 200px;" value=" <?= $bpjs; ?>"> </td>
                        <td><input type="text" name="bpjs_tk" class="form-control" style="width: 200px;" value=" <?= $bpjs_tk; ?>"> </td>
                      </tr>
                    </table>



                  </div>

                  <br>
                  <center>
                    <button type="submit" name="submit" class="btn btn-success">Simpan</button>
                    <a href="<?php echo EKIN; ?>pegawai/index" class="btn btn-danger">Kembali</a>

                  </center>
                </div>
              </div>
            </div>




          </div>
        </form>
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
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


  <script>
    $(document).ready(function(e) {



      // Menu Trigger
      $('#menuToggle').on('click', function(event) {
        var windowWidth = $(window).width();
        if (windowWidth < 1010) {
          $('body').removeClass('open');
          if (windowWidth < 760) {
            $('#left-panel').slideToggle();
          } else {
            $('#left-panel').toggleClass('open-menu');
          }
        } else {
          $('body').toggleClass('open');
          $('#left-panel').removeClass('open-menu');
        }

      });


      $(".menu-item-has-children.dropdown").each(function() {
        $(this).on('click', function() {
          var $temp_text = $(this).children('.dropdown-toggle').html();
          $(this).children('.sub-menu').prepend('<li class="subtitle">' + $temp_text + '</li>');
        });
      });


      // Load Resize 
      $(window).on("load resize", function(event) {
        var windowWidth = $(window).width();
        if (windowWidth < 1010) {
          $('body').addClass('small-device');
        } else {
          $('body').removeClass('small-device');
        }

      });



    });
  </script>



</body>

</html>