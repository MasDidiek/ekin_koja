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
      $id_user = $this->session->userdata('id_user');

      ?>


      <div class="page-body">
        <div class="container-xl">
          <div class="row row-deck row-cards">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Tambah Aktifitas</h3>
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

                  </div>


                  <table class="table">

                    <thead>
                      <tr>
                        <th>No</th>
                        <th> <button class="table-sort" data-sort="sort-name"> Nama Aktifitas</button></th>
                        <th style="text-align:center">Waktu Efektif <br>(<small>menit</small>)</th>
                        <th style="text-align:center">Action</th>
                      </tr>
                    </thead>
                    <tbody class="list">
                      <?php
                      for ($a = 0; $a < count($list_kegiatan); $a++) {
                        $id = $list_kegiatan[$a]->id;
                        $nama_kegiatan = $list_kegiatan[$a]->nama_kegiatan;
                        $waktu = $list_kegiatan[$a]->waktu;

                        $cekKegiatan = $this->Ekin_model->cekKegiatan($id, $id_user);

                        if ($cekKegiatan == false) {
                          $chekc = '';
                        } else {
                          $chekc = 'disabled';
                        }

                        echo '
																  
																   <tr>
                                      <td style="text-align:center">' . ($a + 1) . '</td>
                                      <td class="sort-name"> ' . $nama_kegiatan . '</td>
                                      <td style="text-align:center"> ' . $waktu . '</td>
                                      <td style="text-align:center">
                                        <a href="' . MAIN_URL . 'pengaturan/add_aktifitas/' . $id . '" class="btn-choose btn-sm btn btn-info" ' . $chekc . '> <i class="fa fa-plus"></i> &nbsp; Tambahkan</a>
                                      </td>
																  </tr>';
                      }

                      ?>
                    </tbody>
                  </table>

                  <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">Showing <span>1</span> to <span>8</span> of <span>
                        <?php
                        echo count($list_kegiatan);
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
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>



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



    $(document).ready(function(e) {


      $(".btn-choose").click(function(e) {
        var id = $(this).val();

        //	alert('menambahkan kegiatan..');
        $("#pilihan" + id).html("sedang menyimpan...");

        $.ajax({
          type: "POST",
          dataType: "html",
          url: "<?php echo MAIN_URL; ?>pengaturan/add_aktifitas",
          data: "id_aktifitas=" + id,
          success: function(msg) {
            $("#pilihan" + id).html(msg);
            $("#pilihan" + id).removeClass("btn-info");
            $("#pilihan" + id).addClass("btn-success");
            //$(this).addClass("btn-inverse-success");
            //$(this).html(msg);

          }
        });

      });


    });
  </script>


</body>

</html>