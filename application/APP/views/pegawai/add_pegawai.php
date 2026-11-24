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
                <h1>Pegawai</h1>
              </div>
            </div>
          </div>
          <div class="col-sm-8">
            <div class="page-header float-right">
              <div class="page-title">
                <ol class="breadcrumb text-right">
                  <li><a href="<?php echo EKIN; ?>dashboard/index">Dashboard</a></li>
                  <li><a href="<?php echo EKIN; ?>pegawai/index">Pegawai</a></li>
                  <li class="active">Add New Pegawai</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="content">

      <?php

      $id_pegawai = $this->session->userdata('id_user');
      $usergroup = $this->session->userdata('usergroup');


      ?>


      <div class="animated fadeIn">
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
                    <table>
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