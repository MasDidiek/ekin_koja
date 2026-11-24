<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->

<head>
  <?php $this->load->view('master2/meta'); ?>

</head>

<body>
  <!-- Left Panel -->

  <!-- Left Panel -->
  <!-- Right Panel -->
  <div id="right-panel" class="right-panel">

    <!-- Header-->


    <div class="content">


      <div class="animated fadeIn">

        <form method="post" name="add_validator" action="<?php echo EKIN; ?>register/insert_process">
          <div class="row">

            <input type="hidden" name="from_page" value="admin">

            <div class="col-lg-6">
              <div class="card">
                <div class="card-header">

                  <strong class="card-title"> Register akun ekinerja</strong>
                </div>
                <div class="card-body">


                  <div class="template-demo">
                    Nama Lengkap <br>
                    <input name="nama_pegawai" class="form-control" type="text" id="input_nama">
                    <br>
                    Jenis Kelamin
                    <Br>
                    <div class="demo-radio-button">
                      <input name="jns_kel" id="radio_1" checked type="radio" value="1">
                      Laki-laki &nbsp; &nbsp;
                      <input name="jns_kel" id="radio_2" type="radio" value="2">
                      Perempuan
                    </div>
                    <Br>
                    Tempat / Kota Lahir<br>

                    <input type="text" name="kota_lahir" class="form-control" required>
                    <Br>

                    Tanggal Lahir <br>
                    <input type="date" name="tgl_lahir" class="form-control" style="width:150px; " required>
                    <br>
                    Alamat<br>
                    <textarea name="alamat" class="form-control" style="font-family:Arial; font-size:14px;" required></textarea>
                    <br> Status Perkawinan <br>

                    <select name="status_pernikahan" class="form-control">

                      <option value="1">Lajang</option>
                      <option value="2">Menikah</option>
                      <option value="3">Duda/Janda</option>
                    </select>
                    <br>

                    Pendidikan<br>
                    <select name="pendidikan" class="form-control">
                      <option value="1">SD</option>
                      <option value="2">SMP</option>
                      <option value="3">SLTA</option>
                      <option value="4">D III/D IV</option>
                      <option value="5">S1</option>
                      <option value="6">S2/dr/drg/Apoteker/Ners</option>
                      <option value="7">S3/dr.Spesialis</option>
                    </select>


                    <br> No Telepon <br>

                    <input type="text" name="hp" class="form-control" required>


                    <br> No KTP <br>

                    <input type="text" name="ktp" class="form-control" required>
                    <br> NPWP <br>

                    <input type="text" name="npwp" class="form-control" required>
                    <br> No Rekening DKI <br>

                    <input type="text" name="no_rekening" class="form-control" required>


                    <br> NIP <br>
                    <input type="text" name="nip" class="form-control">

                    <br> Jabatan <br>

                    <select name="jabatan" class="form-control" id="list_jabatan">
                      <?php
                      for ($a = 0; $a < count($mst_jabatan); $a++) {
                        $id_jab = $mst_jabatan[$a]->id;

                        echo ' <option value="' . $id_jab . '">' . $mst_jabatan[$a]->nama . '</option>';
                      }
                      ?>
                    </select>

                    <br> Bagian <br>
                    <select name="id_bagian" class="form-control">

                      <option value="1">Admin</option>
                      <option value="2">Ruang Bersalin (RB)</option>
                      <option value="3">KIA-KB</option>
                      <option value="4">GIGI</option>
                      <option value="5">UGD</option>
                      <option value="6">BP UMUM</option>
                      <option value="7">Farmasi</option>
                      <option value="8">Lansia</option>
                      <option value="9">Loket</option>
                      <option value="10">Gizi</option>
                      <option value="11">UKM</option>
                      <option value="12">KPLDH</option>
                      <option value="13">Laboratoirum</option>
                      <option value="14">Kesling</option>
                      <option value="15">Driver</option>
                      <option value="16">Security</option>



                    </select>
                    <br>TMT (tanggal masuk)<br>
                    <input type="date" name="tmt" class="form-control">

                    <input type="hidden" name="nrk" value="0">
                    <input type="hidden" name="status_pegawai" value="2">
                    <input type="hidden" name="id_puskesmas" value="1">
                    <input type="hidden" name="id_pj" value="394">



                    <p>&nbsp;</p>
                    <center>
                      <button type="submit" name="submit" class="btn btn-success">Submit</button>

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